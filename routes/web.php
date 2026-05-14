<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts',[PostController::class, 'index'])->name('posts.index');

Route::get('/posts/create',[PostController::class, 'create'])->name('posts.create');

Route::get('/posts/{posts}',[PostController::class, 'show'])->name('posts.show');

















//Route::get('/test',[TestController::class , 'firstAction'] );
    // public function firstAction(){
    //     $localName = 'ahmed';
    // $newBooks = ['php', 'css', 'js'];
    // return view('test',['name'=> $localName, 'books'=>$newBooks]);
    // }

//function () {}  -> this is call back function

// function hello($name){
//     echo 'hello ' . $name;
// }

// hello('samir');


