<?php

namespace App\Http\Requests;

// use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends BasicRequest
{
    public function rules(): array
    {
        return $this->method() == 'POST' ? $this->store() : $this->update();
    }

    public function store()
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:255',
            'image' => 'required|file|mimes:png,jpg,jpeg',
        ];
    }

    public function update()
    {
        return [
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string|max:255',
            'image' => 'sometimes|file|mimes:png,jpg,jpeg',
        ];
    }

}
