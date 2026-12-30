<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 users
        $users = User::factory(10)->create();

        // Create 5 categories
        $categories = Category::factory(5)->create();

        // Create 30 posts using existing users and categories
        $posts = Post::factory(30)
            ->recycle($users)
            ->recycle($categories)
            ->create();

        // Create 80 comments using existing users and posts
        Comment::factory(80)
            ->recycle($users)
            ->recycle($posts)
            ->create();
    }
}