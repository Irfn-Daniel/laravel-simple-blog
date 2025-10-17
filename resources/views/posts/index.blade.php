@extends('layouts.app')
 
@section('content')
<div class="container">
    <div class="titlebar">
        <a class="btn btn-secondary float-end mt-3" href="{{ route('posts.create') }}" role="button">Add Post</a>
        <h1>Mini post list</h1>
    </div>
 
    <hr>
 
    <!-- Success message if a post is created successfully -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif
 
    <!-- Display posts if they exist -->
    @if (count($posts) > 0)
        {{-- @foreach ($posts as $post)
            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-2">
                            <img class="img-fluid" style="max-width:50%;" src="{{ asset('images/'.$post->image)}}" alt="">
                        </div>
                        <div class="col-10">
                            <h4>
                                <a href="{{ route('posts.show', $post->id) }}" style="text-decoration: none; color: #333;">
                                    {{ $post->title }}
                                </a>
                            </h4>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this post?');">
                                    Delete
                                </button>
                            </form>
                        </div>
                        
                    </div>
                    <p>{{ $post->description }}</p>
                    <hr>
                </div>
            </div>
        @endforeach --}}
        @foreach ($posts as $post)
            <div class="card mb-3">
                <div class="row g-0 align-items-center">
                    <div class="col-md-3 text-center p-3">
                        <img src="{{ asset('images/'.$post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <h4 class="card-title">
                                <a href="{{ route('posts.show', $post->id) }}" class="text-dark text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </h4>
                            <p class="card-text">{{ Str::limit($post->description, 120) }}</p>

                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this post?');">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <p>No Posts found</p>
    @endif
</div>
@endsection