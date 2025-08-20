<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repository\PostRepositorys;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(PostRepositorys $posts)
    {
        return view('posts.index', [
            'posts' => $posts->index('web')
        ]);
    }


    public function update(PostRequest $request, Post $post, PostRepositorys $postRepositorys)
    {
        $postRepositorys->update(
            $post->id,
            $request->validated()
        );

        $imageUrl = $postRepositorys->show($post->id)->imageUrl();

        return response()
            ->json(['image_url' => $imageUrl]);
    }
}
