@extends('layouts.app')
 
@section('content')
<div class="container">
    <div class="titlebar">
        <a class="btn btn-success float-end mt-3" href="{{ route('posts.create') }}" role="button"> <i class="bi bi-plus-circle" style="font-size: 1rem;"></i> Add Post</a>
        <h1 style="font-family: 'Merienda'; color: white;"><strong>What do I think today?</strong></h1>
    </div>
 
    <hr style="border: 2px solid white;">
 
    <!-- Success message if a post is created successfully -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
            <p>{{ $message }}</p>
        </div>
    @endif
 
    <!-- Display posts if they exist -->
    @if (count($posts) > 0)
        @foreach ($posts as $post)
            <div class="card mb-3 card-glass">
                <div class="row g-0 align-items-center">
                    <div class="col-md-3 text-center p-3">
                        <img src="{{ asset('images/'.$post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <h4 class="card-title">
                                <a href="{{ route('posts.show', $post->id) }}" class="text-white text-decoration-none" style="font-family: 'Merienda';">
                                    <strong>{{ $post->title }}</strong>
                                </a>
                            </h4>
                            <p class="card-text">Written at: {{ $post->created_at->format('d/m/Y') }}</p>
                            <p class="card-text">{{ Str::limit($post->description, 600) }}</p>

                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning"> <i class="bi bi-pencil-square" style="font-size: 1rem;"></i> Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this post?');">
                                    <i class="bi bi-trash" style="font-size: 1rem;"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
    <div class="text-center">
        <p style="font-family: 'Merienda'; color: white;">No Posts found! Write one now!</p>
    </div>
    @endif
</div>
@endsection

<script>
        // Auto close alert after 3 seconds (3000ms)
        setTimeout(function() {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500); // remove after fade animation
            }
        }, 3000);
</script>