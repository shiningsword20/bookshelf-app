<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewLikeSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::pluck('id');

        foreach (Review::all() as $review) {
            // 投稿者本人を除いたユーザーから0〜3人を選ぶ
            $likerIds = $userIds->diff([$review->user_id])->random(rand(0, 3));

            $review->likedBy()->syncWithoutDetaching($likerIds);
        }
    }
}
