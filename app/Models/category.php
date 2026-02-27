<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable=[
        'title',
        'image'
    ];
    public function posts()
    {
        return $this->hasMany(post::class);
    }
}
