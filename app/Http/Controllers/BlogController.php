<?php

namespace App\Http\Controllers;

use App\Models\blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $blogs = blog::all();
    return view(view:'blogs.index',data:compact(var_name:"blogs"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
     return view(view:"blogs.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $request->validate(
        rules: [
    "blogname" => "required|string|max:1024",
    "content" => "required|string"
]

        );
       blog::create(attributes: [
               "blogname" => $request->blogname,
               "content" => $request->input(key:'content'),

       ]);
       return redirect()->route( 'blogs.index')->with(key: 'success',value: "blog created successfully");
  }

    /**
     * Display the specified resource.
     */
    public function show(blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(blog $blog)
    {
        $blogs= blog::findorfail(id:$blog->id);
        return view(view:'blog.index',data:compact(var_name:'blogs'));                                                                                                                                    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, blog $blog)
    {
        $request->validate(
        rules: [
    "blogname" => "required|string|max:1024",
    "content" => "required|string"
                ]);
        $blog = blog::findorfail(id: $blog->id);
        $blog->blogname = $request->blogname;
        $blog->blogname = $request->input(key:'content');

        $blog->save();

       return redirect()->route( 'blogs.index')->with(key: 'success',value: "blog created successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(blog $blog)
    {
        //
    }
}