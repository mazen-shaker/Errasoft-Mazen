<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;



class PostController extends Controller
{

    public function index(){
        $categories = Category::all();
        $posts = Post::all();
        return view('home', compact('posts','categories'));
    }


    public function show($id){

        $post = Post::find($id);
        $tags = Tag::all();
        return view('show', compact(['post','tags']));
    }



    public function search(Request $request){


    $categories = Category::all();
    $posts = Post::whereLike('title', "%{$request->data}%")
        ->orWhereLike('content', "%{$request->data}%")
        ->get();
        return view('home', compact('posts','categories'));
    }

    public function filter(Request $request){

    $categories = Category::all();
    $posts = Post::whereHas('category', function (Builder $query) use ($request) {
        $query->whereLike('name', "%{$request->category}%");
    })->get();

        return view('home', compact('posts','categories'));
    }


    public function addTag(Request $request){


     $post = Post::find($request->id);

    if($post->tag()->where('tags.id',$request->tag)->exists()){
     return redirect()->back();
    };
    $post->tag()->attach($request->tag);

     return redirect()->back();
    }


    public function removeTag($id,$tag){
     $post = Post::find($id);
     $post->tag()->detach($tag);
     return redirect()->back();
    }

}
