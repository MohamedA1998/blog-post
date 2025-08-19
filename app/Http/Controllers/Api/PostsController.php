<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Repository\PostRepositorys;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class PostsController extends Controller
{

    public function index(PostRepositorys $postRepositorys)
    {
        $resource =  PostResource::collection($postRepositorys->index());

        return $this->apiResponse([
            'current_page' => $resource->currentPage(),
            'items' => $resource->collect($resource->items()),
            'first_page_url' => $resource->url(1),
            'from' => $resource->firstItem(),
            'last_page' => $resource->lastPage(),
            'last_page_url' => $resource->url($resource->lastPage()),
            'next_page_url' => $resource->nextPageUrl(),
            'path' => $resource->path(),
            'per_page' => $resource->perPage(),
            'prev_page_url' => $resource->previousPageUrl(),
            'to' => $resource->lastItem(),
            'total' => $resource->total(),
        ]);
    }


    public function show(Post $post)
    {
        return $this->apiResponse(
            new PostResource($post)
        );
    }


    public function store(PostRequest $request, PostRepositorys $postRepositorys)
    {
        $postRepositorys->store([
            ...$request->validated(),
            'user_id' => auth('api')->id(),
        ]);

        return $this->apiResponse([], 201);
    }


    public function update(PostRequest $request, Post $post, PostRepositorys $postRepositorys)
    {
        $postRepositorys->update(
            $post->id,
            $request->validated()
        );
        
        return $this->apiResponse([]);
    }


    public function destroy($post, PostRepositorys $postRepositorys)
    {
        $postRepositorys->destroy($post);

        return $this->apiResponse([]);
    }
}
