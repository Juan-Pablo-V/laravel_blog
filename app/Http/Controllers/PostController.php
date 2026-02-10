<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Tag;

class PostController extends Controller
{
    public function index(){
        $posts = Post::where("estatus",2)->latest('id')->paginate(8);

        return view("posts.index",compact("posts"));
    }

    public function show(Post $post){

        $this->authorize('yaPublicado',$post);

        $similares = Post::where("category_id", $post->category_id)->where("estatus",2)->latest('id')->take(4)->get();
        return view("posts.show",compact("post","similares"));
    }

    public function category(Category $category){
        $posts = Post::where("category_id",$category->id)->where("estatus",2)->latest("id")->paginate(6);
        return view("posts.category",compact('posts','category'));
    }

    public function tag(Tag $tag){
        
       $posts = $tag->posts()->where('estatus', 2)->latest('id')->paginate(4);
       return view("posts.tag",["posts" =>$posts, "tag"  => $tag]);
    }
}
