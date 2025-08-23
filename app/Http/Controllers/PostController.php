<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Repository\PostRepositorys;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(PostRepositorys $posts)
    {
        return view('posts.index', [
            'posts' => $posts->index('web')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request, PostRepositorys $postRepositorys)
    {
        $postRepositorys->store([
            ...$request->validated(),
            'user_id' => 1,
        ]);

        return $this->apiResponse([], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post, PostRepositorys $postRepositorys)
    {
        $update = $postRepositorys->update(
            $post->id,
            $request->validated()
        );

        return $this->apiResponse([], $update ? 200 : 404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post, PostRepositorys $postRepositorys)
    {
        $delete = $postRepositorys->destroy($post->id);

        return $this->apiResponse([], $delete ? 200 : 404);
    }
}
