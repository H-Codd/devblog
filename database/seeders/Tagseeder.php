<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Tagseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tag1 = Tag::create(['name' => 'PHP']);
        $tag2 =Tag::create(['name' => 'JS']);
        Tag::create(['name' => 'HTML']);

        $post = Post::first();
        $post->tags()->attach([$tag1->id, $tag2->id]);
    }
}
