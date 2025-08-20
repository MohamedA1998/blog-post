<?php

namespace App\Repository;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostRepositorys
{
    public function __construct(
        private Post $post,
    ) {}

    public function index()
    {
        $posts = $this->post->query()
            ->latest('id')
            ->paginate(15);

        return $posts;
    }

    public function store(array $data)
    {
        if($data['image']){
            $data['image'] =  Storage::putFile('posts', $data['image']);
        }

        return $this->post->create($data);
    }

    public function show($id)
    {
        return $this->post?->find($id) ?? null;
    }

    public function update($id, array $data)
    {
        $post = $this->post?->find($id);

        if(isset($data['image'])){
            Storage::delete($post->image);
            
            $data['image'] =  Storage::putFile('posts', $data['image']);
        }

        return $post?->update($data);
    }

    public function destroy($id)
    {
        return $this->post->find($id)?->delete() ?? null;
    }
}
