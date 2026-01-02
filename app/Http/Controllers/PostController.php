<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::inRandomOrder()->limit(3)->get();
        $cats = Category::all();
        return view('home',compact('posts','cats'));
    }


    public function about()
    {

        return view('about');
    }
    public function  finance()
    {

        return view('finance');
    }
// public function layout(){
//     $cats = Category::all();
//         return view('home',compact('posts','cats'));
// }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.view',compact('post'));
    }

    // public function byCategory(Category $category)
    // {
    //     // $posts = Post::query()->
    //     // $category = Category::with('posts')->get();
    //     $posts = Category::findOrFail($category)->posts()->get();
    //     return view('post.by-category',compact('category'))->with($posts,'posts');
    // }

    public function byCategory($category_slug){
        $cat =  Category::where('slug',$category_slug)->first();
        if($cat){
$posts = Post::where('category_id',$cat->id)->paginate(6);
return view('post.by-category',compact('cat','posts'));
        }else{
            return redirect('/');
        }
    }
}
