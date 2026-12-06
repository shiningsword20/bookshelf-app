<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $bookIds = Book::pluck('id');

        foreach (User::all() as $user) {
            // 各ユーザーにランダムな3〜5冊をお気に入り登録
            $favoriteIds = $bookIds->random(rand(3, 5));

            $user->favoriteBooks()->syncWithoutDetaching($favoriteIds);
        }
    }
}
