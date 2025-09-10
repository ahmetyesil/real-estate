<?php

namespace App\Http\Controllers;

use App\Http\Responses\ApiResponse;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        try {
            $categories = Category::with('subcategories')->get();
            return ApiResponse::success($categories, 'Kategoriler listelendi');
        } catch (\Exception $e) {
            return ApiResponse::error('Kategoriler listelenemedi: ' . $e->getMessage(), 500);
        }
    }

    // Get subcategories by category
    public function subcategories($categoryId)
    {
        try {
            $subcategories = Subcategory::where('category_id', $categoryId)->get();
            return ApiResponse::success($subcategories, 'Alt kategoriler listelendi');
        } catch (\Exception $e) {
            return ApiResponse::error('Alt kategoriler listelenemedi: ' . $e->getMessage(), 500);
        }
    }

    // Show single category with subcategories
    public function show($id)
    {
        try {
            $category = Category::with('subcategories')->findOrFail($id);
            return ApiResponse::success($category, 'Kategori detayı');
        } catch (\Exception $e) {
            return ApiResponse::notFound('Kategori bulunamadı');
        }
    }
}
