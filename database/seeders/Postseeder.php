<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Postseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $post1 = Post::create([
            'title' => 'Post 1',
            'slug' => 'slugADs-teste 1',
            'body' => 'Post 1 body',
            'cover' => 'https://blblblblbblalbla/',
            'status' => 'PUBLISHED',
            'authorId' => 1
        ]);
        $post1->tags()->attach([1, 2]);
        $post2 = Post::create([
            'title' => 'Post 2',
            'slug' => 'slugADs-teste 2',
            'body' => 'Post 2 body',
            'cover' => 'https://blblblblbblalbla/',
            'status' => 'PUBLISHED',
            'authorId' => 1
        ]);
        $post2->tags()->attach([1, 2, 3 ]);
        $post3 = Post::create([
            'title' => 'Post 3',
            'slug' => 'slugADs-teste 3',
            'body' => 'Post 3 body',
            'cover' => 'https://blblblblbblalbla/',
            'status' => 'PUBLISHED',
            'authorId' => 1
        ]);
        $post3->tags()->attach([2, 3]);
        $post4 = Post::create([
            'title' => 'Post 4',
            'slug' => 'slugADs-teste 4',
            'body' => 'Post 4 body',
            'cover' => 'https://blblblblbblalbla/',
            'status' => 'DRAFT',
            'authorId' => 1
        ]);
        $post4->tags()->attach([1, 2, 3, 4]);
    }
}
