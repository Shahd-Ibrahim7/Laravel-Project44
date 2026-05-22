<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(){


    $postsFromDB = Post::all();
    
    return view( 'posts.index',['posts'=> $postsFromDB] );

    }

    public function show(Post $post){ // type hinting the Post model to automatically resolve the post by its ID

    
       // $singlepostFromDB = Post::findorfail($postId);

        return view('posts.show', ['post' => $post]);
    }

    public function create(){
        return view('posts.create') ;
    }   

    public function store(){
        // get the user data 
   
        $data = request()->all(); 
        $title = request()->title;  
        $description = request()->description;
        $postCreater = request()->postCreater;



        // dd($data);

        // store the user data in database
        // redirect the user data to posts.index page

        return to_route('posts.index');
    }


    public function edit(){
        return view('posts.edit') ;
    }

    public function update(){
        // get the user data 
   

        $title = request()->title;  
        $description = request()->description;
        $postCreater = request()->postCreater;
  
       // dd($data);

        // update the user data in database
        // redirect the user data to posts.show page

        return to_route('posts.show', 1);
    }

    public function destroy(){
        // delete the user data from database
        // redirect the user data to posts.index page

        return to_route('posts.index');
    }
}
