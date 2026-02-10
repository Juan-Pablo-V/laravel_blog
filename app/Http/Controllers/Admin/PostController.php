<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Tag;
use App\Http\Requests\StorePostRequest;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view("admin.posts.index", ["posts" => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::pluck("name", "id");
        $tags = Tag::all("name", "id");
        return view("admin.posts.create", compact("categories", "tags"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $datos = $request->all();
        $datos['user_id'] = auth()->user()->id;
        $nuevoPost = Post::create($datos);

        if(empty($request->file("file"))){
            $urlImagen = Storage::put("public/posts",$request->file("file"));
            $nuevoPost->image()->create(["url" => $urlImagen]);
        }

        if (isset($request->tags)) {
            $nuevoPost->tags()->attach($request->tags);
        }
        return $this->edit($nuevoPost);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("admin.posts.show", ["post" => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // verificamos que sea el propietario del post
        $this->authorize('esAutor',$post);

        $categories = Category::pluck("name", "id");
        $tags = Tag::all("name", "id");
        return view("admin.posts.edit", ["post" => $post, "tags" => $tags, "categories" => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StorePostRequest $request, Post $post)
    {
        $post->update($request->all());

        if(!empty($request->file("file"))){
            $urlImagen = Storage::put("public/posts",$request->file("file"));

            if(!empty($post->image)){
                Storage::delete($post->image->url);
                $post->image->update(["url" => $urlImagen]);
            }else{
                $post->image()->create(["url" => $urlImagen]);
            }
            
        }

        if(!empty($request->tags)){
            $post->tags()->sync($request->tags);
        }

        return redirect()->route("admin.posts.edit", $post)->with("info", "Post actualizado");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('esAutor',$post);
        $post->delete();
        return redirect()->route("admin.posts.index")->with("info", "Post eliminado");
    }
}
