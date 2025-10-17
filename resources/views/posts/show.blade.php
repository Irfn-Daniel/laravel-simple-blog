@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $post->title }}</h1>

    <div class="mb-3">
        <img src="{{ asset('images/'.$post->image) }}" alt="{{ $post->title }}" class="img-fluid" style="max-width: 50%;">
    </div>

    <p>{{ $post->description }}</p>

    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger"
            onclick="return confirm('Are you sure you want to delete this post?');">
            Delete
        </button>
    </form>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
