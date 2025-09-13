@extends('layout')

@section('content')

@if (session(key:('success')))
<strong style="color :green">{{session(key: ('success'))}}</strong>
@endif


<a href="{{route('blogs.create')}}">add</a>
@foreach($blogs as $blog)

<strong>{{$blog->blogname}}</strong>
<strong>{{$blog->content}}</strong>
@endforeach
@endsection()