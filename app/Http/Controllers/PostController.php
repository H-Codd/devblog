<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function getPosts() {

        $post_per_page = 2;

        $posts = Post::paginate($post_per_page);
        $returnData = [];
        $pagePosts = [];
        foreach($posts as $post) {
            $pagePosts[] = [
                'id' => $post->id,
                'title' => $post->title,
                'createdAt' => $post->created_at,
                'cover' => $post->cover,
                'authorName' => $post->author->name,
                'tags' => $post->tags->implode('name',','),
                'body' => $post->body,
                'slug' => $post->slug
            ];
        }
        return [
            'posts' => $pagePosts,
            'page' => $posts->currentPage()
        ];
    }
}
