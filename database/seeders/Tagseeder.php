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
        $tag1 = Tag::create(['name' => 'PHP (tag1)']);
        $tag2 = Tag::create(['name' => 'JS (tag2)']);
        $tag3 = Tag::create(['name' => 'HTML(tag3)']);
        $tag4 = Tag::create(['name' => 'React (tag4)']);
    }
}
