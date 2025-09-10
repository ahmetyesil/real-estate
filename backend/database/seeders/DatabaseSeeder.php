<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@emlak.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create regular user
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@emlak.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Create categories and subcategories
        $categories = [
            'Konut' => [
                'Daire',
                'Villa',
                'Müstakil Ev',
                'Townhouse',
                'Stüdyo'
            ],
            'İş Yeri' => [
                'Ofis',
                'Mağaza',
                'Depo',
                'Fabrika',
                'Atölye'
            ],
            'Arsa' => [
                'Konut Arsası',
                'Ticari Arsa',
                'Sanayi Arsası',
                'Tarım Arsası'
            ]
        ];

        foreach ($categories as $categoryName => $subcategories) {
            $category = Category::create([
                'name' => $categoryName,
                'description' => $categoryName . ' kategorisi'
            ]);

            foreach ($subcategories as $subcategoryName) {
                Subcategory::create([
                    'name' => $subcategoryName,
                    'description' => $subcategoryName . ' alt kategorisi',
                    'category_id' => $category->id
                ]);
            }
        }

        // Create sample properties
        $konutCategory = Category::where('name', 'Konut')->first();
        $daireSubcategory = Subcategory::where('name', 'Daire')->first();
        $villaSubcategory = Subcategory::where('name', 'Villa')->first();

        $isYeriCategory = Category::where('name', 'İş Yeri')->first();
        $ofisSubcategory = Subcategory::where('name', 'Ofis')->first();

        $properties = [
            [
                'name' => 'Merkez\'de Lüks 3+1 Daire',
                'category_id' => $konutCategory->id,
                'subcategory_id' => $daireSubcategory->id,
                'description' => 'Şehir merkezinde, modern donanımlı, geniş balkonlu 3+1 daire. Metro ve AVM\'ye yürüme mesafesinde.',
                'city' => 'İstanbul',
                'district' => 'Şişli',
                'is_approved' => true,
                'user_id' => $user->id
            ],
            [
                'name' => 'Deniz Manzaralı Villa',
                'category_id' => $konutCategory->id,
                'subcategory_id' => $villaSubcategory->id,
                'description' => 'Özel havuzlu, bahçeli, deniz manzaralı müstakil villa. 5+2, kapalı garajlı.',
                'city' => 'Antalya',
                'district' => 'Konyaaltı',
                'is_approved' => true,
                'user_id' => $user->id
            ],
            [
                'name' => 'Plaza\'da Prestijli Ofis',
                'category_id' => $isYeriCategory->id,
                'subcategory_id' => $ofisSubcategory->id,
                'description' => 'A+ plaza\'da 150 m² ofis alanı. Merkezi konum, otopark dahil.',
                'city' => 'Ankara',
                'district' => 'Çankaya',
                'is_approved' => false,
                'user_id' => $user->id
            ],
            [
                'name' => 'Yeni Yapım 2+1 Daire',
                'category_id' => $konutCategory->id,
                'subcategory_id' => $daireSubcategory->id,
                'description' => 'Sıfır binada lüks 2+1 daire. Güvenlikli site, sosyal tesisler.',
                'city' => 'İzmir',
                'district' => 'Bornova',
                'is_approved' => true,
                'user_id' => $admin->id
            ]
        ];

        foreach ($properties as $propertyData) {
            Property::create($propertyData);
        }

        echo "✅ Database seeded successfully!\n";
        echo "👤 Admin: admin@emlak.com / password123\n";
        echo "👤 User: user@emlak.com / password123\n";
    }
}
