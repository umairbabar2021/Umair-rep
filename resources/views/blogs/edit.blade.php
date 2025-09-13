@extends('layout')

@section('content')

<form action="{{route('blogs.update', $blog->id)}}" method="post">
@csrf
@method('put')
<label for="">Blogname</label>
<input type="text" name="blogname" value="{{old(key: 'blogname',default: $blog->blogname)}}">

<label for="">Content</label>
<input type="text" name="content" value="{{old(key: 'content',default: $blog->content)}}">

<button >add blog</button>
</form>
@endsection