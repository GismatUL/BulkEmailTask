<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\UserProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->count(1200)
            ->sequence(fn ($seq) => [
                'email' => sprintf('user%04d@example.test', $seq->index + 1),
            ])
            ->create();
        Category::factory()->count(20)->create();
        Product::factory()->count(2500)->create();

        User::query()->lazy()->each(function($u){
            $productIds = Product::inRandomOrder()->limit(rand(5,40))->pluck('id');
            foreach ($productIds as $pid) {
                $rel = Arr::random(['purchased','wishlisted','subscribed']);
                UserProduct::firstOrCreate([
                    'user_id'=>$u->id,'product_id'=>$pid,'relation'=>$rel
                ]);
            }
        });

    }
}
