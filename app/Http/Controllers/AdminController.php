<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getPosts(Request $request) {
        $user = $request->user();

        $post_per_page = 2;

        $posts = Post::where('authorId', $user->id)->paginate($post_per_page);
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
                'slug' => $post->slug,
                'status' => $post->status
            ];
        }
        return [
            'posts' => $pagePosts,
            'page' => $posts->currentPage()
        ];
    }
    public function getPost(Request $request, string $slug) {
        $user = $request->user();
        $post = Post::where(['slug' => $slug, 'authorId' => $user->id])->first();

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
                'status' => $post->status
            ]
        ];
    }
    public function deletePost(string $slug, Request $request) {
        $user = $request->user();
        $post = Post::where(['slug' => $slug, 'authorId' => $user->id])->first();
        if(!$post) {
            return response()->json(['error'=> '404 Not found'], 404);
        }
        $post->delete();
        return response()->json(['message' => 'Post deleted successfuly'], 200);

    }
    public function setPost(Request $request) {
        $user = $request->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'in:PUBLISHED,DRAFT',
            'tags' => 'string|max:255'
        ]);

        
        $post = new Post();
        $post->title = $request->input('title');
        $post->body = $request->input('body');
        $post->authorId = $user->id;
        // if(!$request->has('status')) {
        //     $post->status = 'DRAFT';
        // }

        $slug = Str::slug($request->input('title')).'-'.time();
        $count = Post::where('slug', 'LIKE', "{$slug}%")->count();
        
        $slug = $count ? $slug . '-'. $count : $slug;

        $post->slug = $slug;


        if($request->hasFile('cover')) {
            $file = $request->file('cover');

            if(!in_array($file->getClientOriginalExtension(),['jpg','png', 'gif'])){
                return response()->json(['error' => 'Invalid file type'], 422);
            }
            $filename = time(). '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);

            $post->cover = env('APP_URL').'/uploads' . $filename;
        }
        $post->save();
            if($request->has('tags')) {
                $tags = explode(',', $request->input('tags'));
                foreach($tags as $tag) {
                    $tag = trim($tag);
                    $tagModel = Tag::firstOrCreate(['name' => $tag]);
                    $post->tags()->attach($tagModel->id);
                }
            }
            return response()->json([
                'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'createdAt' => $post->created_at,
                'cover' => $post->cover,
                'authorName' => $post->author->name,
                'tags' => $post->tags->implode('name', ', '),
                'body' => $post->body,
                'slug' => $post->slug,
                'status' => $post->status
                ]
            ], 201);
    }
}
