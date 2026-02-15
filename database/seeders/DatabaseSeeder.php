<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\blog;
use Illuminate\Database\Seeder;
use App\Models\menu;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            'username' => 'admin',
            'password' => bcrypt('admin'),
            'role' => 'admin',
        ]);
        User::create([
            'username' => 'anton',
            'password' => bcrypt('anton123'),
            'role' => 'customer',
        ]);

        menu::create([
            'name' => 'Burger mini',
            'description' => 'Burger porsi mini yang lezat dengan daging kerbau premium.',
            'price' => 15000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
            
        ]);
        menu::create([
            'name' => 'Double Cheeze Burger',
            'description' => 'Burger Enak dengan dua keju tambahan lumer.',
            'price' => 30000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'Salad',
            'description' => 'Sayuran bergizi tinggi dan segar.',
            'price' => 10000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
            
        ]);
        menu::create([
            'name' => 'Fried Chicken',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
            
        ]);
        menu::create([
            'name' => 'Pizza',
            'description' => 'Roti empuk pinggiran crispi dan full topping.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);

        menu::create([
            'name' => 'Pizza',
            'description' => 'Roti empuk pinggiran crispi dan full topping.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'Pizza',
            'description' => 'Roti empuk pinggiran crispi dan full topping.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'Pizza',
            'description' => 'Roti empuk pinggiran crispi dan full topping.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'Pizza',
            'description' => 'Roti empuk pinggiran crispi dan full topping.',
            'price' => 20000,
            'category' => 'Makanan',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        //minuman
        menu::create([
            'name' => 'soda',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Minuman',
            'image' => 'uploads/menu-burger.jpg',
        ]);

        menu::create([
            'name' => 'soda',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Minuman',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'soda',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Minuman',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'soda',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Minuman',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        menu::create([
            'name' => 'soda',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'Minuman',
            'image' => 'uploads/menu-burger.jpg',
        ]);
        // snack
        menu::create([
            'name' => 'potato chips',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'snack',
            'image' => 'uploads/menu-burger.jpg',
        ]);

        menu::create([
            'name' => 'potato chips',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'snack',
            'image' => 'uploads/menu-burger.jpg',
        ]);

        menu::create([
            'name' => 'potato chips',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'snack',
            'image' => 'uploads/menu-burger.jpg',
        ]);

        menu::create([
            'name' => 'potato chips',
            'description' => 'Ayam Goreng dengan Tepung krispi dan Rempah.',
            'price' => 20000,
            'category' => 'snack',
            'image' => 'uploads/menu-burger.jpg',
        ]);


        blog::create([
            'title' => 'Burger',
            'slug' => 'burgers is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);
        blog::create([
            'title' => 'Burger',
            'slug' => 'burgers is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);blog::create([
            'title' => 'Burger',
            'slug' => 'burgers is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ])
        ;blog::create([
            'title' => 'Burger',
            'slug' => 'burgers is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);
        ;blog::create([
            'title' => 'Burger',
            'slug' => 'burgers is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);
        ;blog::create([
            'title' => 'pizza2',
            'slug' => 'pizza is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);
        ;blog::create([
            'title' => 'pizza1',
            'slug' => 'pizza is the best',
            'body' => 'Roti empuk pinggiran crispi dan full topping.',
            'image' => 'imgblog/blog-1.jpg',
        ]);
        

    }
}
