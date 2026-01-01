<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // User
        User::create([
            'name' => 'Alex Morgan',
            'email' => 'alex@swiftpos.com',
            'password' => Hash::make('password'),
        ]);

        // Categories
        $categories = ['Kopi', 'Kue', 'Sandwich', 'Minuman Dingin', 'Merchandise'];
        foreach ($categories as $catName) {
            $cat = Category::create(['name' => $catName]);

            // Products for each category
            if ($catName === 'Kopi') {
                Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Cappuccino',
                    'price' => 45000,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCR3PY1EmXG0WfAWHpaZUtF128TReHj6OFJ76vsz6y8xmsop_TkAD2y5Zb15cATyOLGkL8wG0sn7sUL0TOwRDjZiJc286x0uWQ41VNhpnFZSy6i7krl2fL8ZbKb_hdLHsJ6zpR6_NeKrGGSudSZpsMyu6gedBeMFY7yHPpAS4IRvheNIlbKqTEY-ooAZcvJ-0Z04_AfC5DeHLh5Z7ZVPam39mXskJ3je6kACJSm1EBexQ2O_qAECEuQK-0AMh5SkM_xJcsQIkIoVU1P',
                    'stock' => 100
                ]);
                Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Es Latte',
                    'price' => 50000,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuArKa1cyunvSrVZPsnNJGSKa_pFxSa_bhES7BTPYAiZ2jTzRt6tta4MAyb9w573eZujKh9AVfUWUvobD8VPLm_7isLD7PsXuQ9IiWPxtCe1mWO28hPhNlU2uzYvTh55HoSJSCQmcXRrMub0Lw_pWxoM8Wg3g8z618MKbWVHGfnYKXNGj-Fs3h5HPAtIT5dhR-PtskQt4MwyFWeZCVj1iVFX21Du1g2I5fc8INgf6gY48-2sBGj0pLLGFPFsVoPLaqxPk4NLh0KPuYFG',
                    'stock' => 100
                ]);
            } elseif ($catName === 'Kue') {
                Product::create([
                    'category_id' => $cat->id,
                    'name' => 'Croissant Mentega',
                    'price' => 35000,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBB4R_dlqYIJq6YYTyrk_N138N_ym6mao3HJR3RbjKL68I1PonMf2ILY0mJ8BFf_APGEnq8YsTgntub-e197gskMUzorQEssLe-UTp9Izt6D0aAZYVxo59LyvSlVzrvGg7bc3BxbDiwTB6GZep60jbVM3SplAVXvtK4dPcGXKRVxNluskx2P-DY917f2dwaSmRE3t0W6GIB8VXDJQdwMmTnhZosKFT6bW96zPz-5zRaLNND6V-MnJfxl4YOn9WTux2gj24mXfQ4G2Eo',
                    'stock' => 50
                ]);
            }
            // Add more if needed...
        }
    }
}
