<?php

namespace App\Policies;

use App\Models\User;
use App\Models\post;
use Illuminate\Auth\Access\Response;

class postPolicy
{
    public function update(User $user, post $post)
    {
     return $user->id === $post->user_id;
    }
    public function delete(User $user, post $post)
    {
        return $user->id === $post->user_id;
    }
}
