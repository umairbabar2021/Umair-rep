@extends('layout')

@section('content')

<form action="{{route('blogs.store')}}" method="post">
@csrf
<label for="">Blogname</label>
<input type="text" name="blogname" value="{{old(key: 'blogname')}}">

<label for="">Content</label>
<input type="text" name="content" value="{{old(key: 'content')}}">

<button >add blog</button>
</form>
@endsection