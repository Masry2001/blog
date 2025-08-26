<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allPosts = Post::All(); // this is an object that hold an array of objects
        // view name is the same as action name
        return view("posts.index", ["allPosts" => $allPosts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();

        return view("posts.create", ["users" => $users]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // get the data from the form
        $data = $request->only(['title', 'description', 'post_creator']);

        // 1- title, 2- description, 3- post_creator
        $title = $data['title'];
        $description = $data['description'];
        $post_creator_id = $data['post_creator'];
        // store the data in database or array for simplicity
        // $post = new Post();
        // $post->title = $title;
        // $post->description = $description;

        // validate input before saving the post
        $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:5',
            'post_creator' => 'required|exists:users,id',
        ]);
        // $post->save(); // this insert into posts table

        Post::create([
            'title' => $title,
            'description' => $description,
            'user_id' => $post_creator_id,
        ]);

        // redirect to posts.index
        return to_route("posts.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view("posts.show", ["post" => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // $post is filled using route binding
        $users = User::all();

        return view("posts.edit", ["post" => $post, "users" => $users]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //get the data from the form using the request
        $data = $request->only(['title', 'description', 'post_creator']);
        // get the title, description and post_creator
        $title = $data['title'];
        $description = $data['description'];
        $post_creator_id = $data['post_creator'];

        // validate before update
        $request->validate([
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:5',
            'post_creator' => 'required|exists:users,id',
        ]);

        // update the post in the database
        Post::where('id', $id)->update([
            'title' => $title,
            'description' => $description,
            'user_id' => $post_creator_id,
        ]);


        // redirect to the updated post
        return to_route("posts.show", $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // we need to remove the post using the id.
        $post = Post::find($id);
        $post->delete();
        // where create a query builder and the delete is executed directly on the query builder
        // redirect to allposts
        return to_route("posts.index");

    }
}
