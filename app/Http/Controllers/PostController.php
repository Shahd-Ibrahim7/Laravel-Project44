<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){

    $allposts=[
        ['id' => 1,'title' => 'php','posted_by' => 'shahd','created_at' => '2026-27-4 05:59:0'] ,
        ['id' => 2,'title' => 'c++','posted_by' => 'ahmed','created_at' => '2026-27-4 06:00:0'] ,
        ['id' => 3,'title' => 'js','posted_by' => 'abdu','created_at' => '2026-27-4 06:15:0'] ,
        ['id' => 4,'title' => 'java','posted_by' => 'ali','created_at' => '2026-27-4 06:30:0']
    ];

    return view( 'posts.index',['posts'=> $allposts]);

    }

    public function show(){

        $singlepost=[
            'id' => 1,'title' => 'php', 'description'=> 'this is description','posted_by' => 'shahd','created_at' => '2026-27-4 05:59:0','email'=>'shahd@yahoo.com'
        ];
        return view('posts.show', ['post' =>$singlepost]);
    }

    public function create(){
        return view('posts.create') ;
    }
}
