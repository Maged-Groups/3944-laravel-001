<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class InitController extends Controller
{

    private static $models = [
        'PostStatus',
        'ReactionType',
        'User',
        'Post',
        'Comment',
        'Reply',
        'Reaction',
    ];


    function all()
    {
        foreach (self::$models as $model) {
            echo $model . '<br>';
            Artisan::call('make:model',[
                'name' => $model,
                '-a' => true,
                '--api' => true,
            ]); // php artisan make:model Post -a --api
        }
    }
}
