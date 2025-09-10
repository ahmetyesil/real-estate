<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Http\Responses\ApiResponse;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    // Public listing - only approved properties
    public function index(Request $request)
    {
        try {
            $query = Property::with(['user', 'category', 'subcategory'])
                ->where('is_approved', true);

            // Filter by category if provided
            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Filter by subcategory if provided
            if ($request->has('subcategory_id')) {
                $query->where('subcategory_id', $request->subcategory_id);
            }

            // Filter by city if provided (search both city and district)
            if ($request->has('city')) {
                $query->where(function($q) use ($request) {
                    $q->where('city', 'like', '%' . $request->city . '%')
                      ->orWhere('district', 'like', '%' . $request->city . '%');
                });
            }

            $properties = $query->latest()->paginate(12);

            return ApiResponse::success($properties, 'İlanlar listelendi');
        } catch (\Exception $e) {
            return ApiResponse::error('İlanlar listelenemedi: ' . $e->getMessage(), 500);
        }
    }

    // Create new property
    public function store(PropertyRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = auth()->id();
            $data['is_approved'] = false; // Admin approval required

            // Handle image upload
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('properties', 'public');
                $data['image'] = $path;
            }

            $property = Property::create($data);

            return ApiResponse::success($property->load(['category', 'subcategory']), 'İlan oluşturuldu', 201);
        } catch (\Exception $e) {
            return ApiResponse::error('İlan oluşturulamadı: ' . $e->getMessage(), 500);
        }
    }

    // Show single property
    public function show($id)
    {
        try {
            $property = Property::with(['user', 'category', 'subcategory'])->findOrFail($id);

            // Only show approved properties to public, all to authenticated users
            if (!$property->is_approved && (!auth('sanctum')->check() || (auth('sanctum')->user()->id !== $property->user_id && !auth('sanctum')->user()->isAdmin()))) {
                return ApiResponse::notFound('İlan bulunamadı');
            }

            return ApiResponse::success($property, 'İlan detayı');
        } catch (\Exception $e) {
            return ApiResponse::notFound('İlan bulunamadı');
        }
    }

    // Update property
    public function update(PropertyRequest $request, $id)
    {
        try {
            $property = Property::findOrFail($id);

            // Only owner or admin can update
            if (auth()->id() !== $property->user_id && !auth()->user()->isAdmin()) {
                return ApiResponse::forbidden('Bu işlem için yetkiniz yok');
            }

            $data = $request->validated();

            // Handle image removal
            if ($request->has('remove_image') && $request->remove_image == '1') {
                // Delete old image
                if ($property->image) {
                    Storage::disk('public')->delete($property->image);
                }
                $data['image'] = null;
            }
            // Handle image upload
            elseif ($request->hasFile('image')) {
                // Delete old image
                if ($property->image) {
                    Storage::disk('public')->delete($property->image);
                }
                $path = $request->file('image')->store('properties', 'public');
                $data['image'] = $path;
            }

            // Reset approval if content changed (except for admin)
            if (!auth()->user()->isAdmin()) {
                $data['is_approved'] = false;
            }

            $property->update($data);

            return ApiResponse::success($property->load(['category', 'subcategory']), 'İlan güncellendi');
        } catch (\Exception $e) {
            return ApiResponse::error('İlan güncellenemedi: ' . $e->getMessage(), 500);
        }
    }

    // Delete property (soft delete)
    public function destroy($id)
    {
        try {
            $property = Property::findOrFail($id);

            // Only owner or admin can delete
            if (auth()->id() !== $property->user_id && !auth()->user()->isAdmin()) {
                return ApiResponse::forbidden('Bu işlem için yetkiniz yok');
            }

            $property->delete();

            return ApiResponse::success(null, 'İlan silindi');
        } catch (\Exception $e) {
            return ApiResponse::error('İlan silinemedi: ' . $e->getMessage(), 500);
        }
    }

    // Admin: List all properties
    public function adminIndex(Request $request)
    {
        try {
            if (!auth()->user()->isAdmin()) {
                return ApiResponse::forbidden('Admin yetkisi gerekli');
            }

            $query = Property::with(['user', 'category', 'subcategory']);

            // Filter by approval status
            if ($request->has('is_approved')) {
                $query->where('is_approved', $request->boolean('is_approved'));
            }

            $properties = $query->latest()->paginate(20);

            return ApiResponse::success($properties, 'Tüm ilanlar listelendi');
        } catch (\Exception $e) {
            return ApiResponse::error('İlanlar listelenemedi: ' . $e->getMessage(), 500);
        }
    }

    // User: List own properties
    public function myProperties(Request $request)
    {
        try {
            $properties = Property::with(['category', 'subcategory'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(12);

            return ApiResponse::success($properties, 'İlanlarınız listelendi');
        } catch (\Exception $e) {
            return ApiResponse::error('İlanlar listelenemedi: ' . $e->getMessage(), 500);
        }
    }

    // Admin: Approve/reject property
    public function updateApproval(Request $request, $id)
    {
        try {
            if (!auth()->user()->isAdmin()) {
                return ApiResponse::forbidden('Admin yetkisi gerekli');
            }

            $request->validate([
                'is_approved' => 'required|boolean'
            ]);

            $property = Property::findOrFail($id);
            $property->update(['is_approved' => $request->is_approved]);

            $message = $request->is_approved ? 'İlan onaylandı' : 'İlan reddedildi';
            return ApiResponse::success($property, $message);
        } catch (\Exception $e) {
            return ApiResponse::error('İlan durumu güncellenemedi: ' . $e->getMessage(), 500);
        }
    }
}
