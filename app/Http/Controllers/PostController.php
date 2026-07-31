<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function getPosts() {

        $post_per_page = 2;

        $posts = Post::where('status', 'PUBLISHED')->paginate($post_per_page);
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
    public function getPost(string $slug) {
        $post = Post::where(['slug' => $slug, 'status' => 'PUBLISHED'])->first();

        if(!$post) {
            return response()->json(['error'=> '404 Not found'], 404);
        }
        return [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'createdAt' => $post->created_at,
                'cover' => $post->cover,
                'authorName' => $post->author->name,
                'tags' => $post->tags->implode('name', ', '),
                'body' => $post->body,
                'slug' => $post->slug,
            ]
        ];
    }
    
    public function getRelatedPosts(string $slug){
        $post = Post::where(['slug' => $slug, 'status' => 'PUBLISHED'])->first();

        if(!$post){
            return response()->json(['error' => '404 Not found'], 404);
        }

        $tagsList = $post->tags->pluck('id');

        $relatedPosts = Post::where('id', '!=', $post->id)->whereHas('tags', function ($query) use ($tagsList){
            $query->whereIn('tags.id', $tagsList)->where('posts.status' , 'PUBLISHED');
        })->limit(5)->get();

        $returnPostData = [];

        foreach($relatedPosts as $post) {
            $returnPostData[] = [
                'id' => $post->id,
                    'title' => $post->title,
                    'createdAt' => $post->createdAt,
                    'authorName' => $post->author->name,
                    'tags' => $post->tags->implode('name', ', '),
                    'body' => $post->body,
                    'slug' => $post->slug,
                ];
        }

        return response()->json([
            'posts' => $returnPostData
        ]);
        }
}
