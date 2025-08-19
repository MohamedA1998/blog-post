<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getImageAttribute()
    {
        if(Str::isUrl($this->attributes['image']) || empty($this->attributes['image'])){
            return $this->attributes['image'];
        }

        return asset('storage/'.$this->attributes['image']);
    }
}
