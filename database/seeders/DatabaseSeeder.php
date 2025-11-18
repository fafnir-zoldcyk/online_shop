<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('123'),
            'level' => 'Admin'
        ]);
        User::factory()->create([
            'name' => 'Fauzan',
            'email' => 'fauzan@example.com',
            'password' => bcrypt('123'),
            'level' => 'Admin'
        ]);
         User::create([
            'name'=>'Member',
            'email'=>'member@gmail.com',
            'password'=> bcrypt('123'),
            'level'=>'Member',
        ]);
         User::create([
            'name'=>'Rizki',
            'email'=>'riz@gmail.com',
            'password'=> bcrypt('123'),
            'level'=>'Member',
        ]);
        Member::create([
            'name' => 'Member',
            'address' => 'Bandung',
            'number_phone' => '0845676543',
            'users_id' => 3,
            'image' => ''
        ]);
        Member::create([
            'name' => 'Rizki',
            'address' => 'Bandung',
            'number_phone' => '0845676543',
            'users_id' => 4,
            'image' => ''
        ]);
        Category::create([
            'name' => 'Pulpen',
            'image' => '13.jpg'
        ]);
        Category::create([
            'name' => 'Pensil',
            'image' => '12.jpg'
        ]);
        Category::create([
            'name' => 'Penggaris',
            'image' => '15.jpg'
        ]);
        Category::create([
            'name' => 'Tip-ex',
            'image' => '14.jpg'
        ]);
        Category::create([
            'name' => 'Buku',
            'image' => '16.jpg'
        ]);
        Category::create([
            'name' => 'Penghapus',
            'image' => 'hapus.jpg'
        ]);
        Category::create([
            'name' => 'Serutan',
            'image' => 'ser.jpg'
        ]);
        Product::create([
            'name' => 'Pulpen B-LIVE 0.3 Pulpen Standar',
            'price' => 35000,
            'description' => 'Pulpen',
            'image' => '1fc86c244b1c1cab2d2fc98462717072.jpg',
            'categories_id' =>1,
        ]);
        Product::create([
            'name' => 'Pensil FaberCastel',
            'price' => 35000,
            'description' => 'Pen',
            'image' => 'download.jpg',
            'categories_id' =>2,
        ]);
        Product::create([
            'name' => 'Penggaris',
            'price' => 35000,
            'description' => 'Cut',
            'image' => 'pen.jpg',
            'categories_id' =>3,
        ]);
        Product::create([
            'name' => 'tip-ex',
            'price' => 35000,
            'description' => 'Cut',
            'image' => 'tip.jpg',
            'categories_id' =>4,
        ]);
        Product::create([
            'name' => 'Buku Big Boss Campuss',
            'price' => 35000,
            'description' => 'Cut',
            'image' => 'buk.jpg',
            'categories_id' =>5,
        ]);
        Product::create([
            'name' => 'Penghapus Joyko B40BL 1 ',
            'price' => 35000,
            'description' => 'penghapus',
            'image' => 'peng.jpg',
            'categories_id' =>6,
        ]);
        Product::create([
            'name' => 'Rautan Pensil Joyko ',
            'price' => 35000,
            'description' => 'Cut',
            'image' => 'serutan.jpg',
            'categories_id' =>7,
        ]);
    }
}
