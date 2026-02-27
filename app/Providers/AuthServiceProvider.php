<?php

namespace App\Providers;

use App\Models\post;
use App\Policies\postPolicy;
use App\Models\comment;
use App\Policies\commentPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
protected $policies = [
    post::class => PostPolicy::class,
    comment::class => commentPolicy::class,
];
}
