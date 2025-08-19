{{-- resources/views/admin/blogs/edit.blade.php --}}
@extends('admin.layout')

@section('content')
    <h1>Edit Post: {{ $blog->title }}</h1>
    @include('admin.blogs._form')
@endsection
