@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="font-family: 'Merienda'; color: white;"> <strong>Edit Post</strong></h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label style="color: white;">Title:</label>
            <input type="text" name="title" class="form-control" value="{{ $post->title }}">
        </div>

        <div class="mb-3">
            <label style="color: white;">Description:</label>
            <textarea name="description" class="form-control" rows="10" >{{ $post->description }}</textarea>
        </div>

       <div class="row mb-3">
            <div class="col-md-3 text-center">
                <label style="color: white;">Current Image:</label><br>
                <img src="{{ asset('images/'.$post->image) }}" width="250" class="rounded shadow">
            </div>

            <div class="col-md-9">
                <label style="color: white;">New Image (optional):</label>
                <input type="file" name="image" class="form-control mt-1">
            </div>
        </div>

        <div class="mb-3">
            <label style="color: white;">Image Description:</label>
            <input type="text" name="image_description" class="form-control mt-1" value="{{ $post->image_description }}">
        </div>

        <button type="submit" class="btn btn-success"><i class="bi bi-pencil-square" style="font-size: 1rem;"></i> Update Post</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary"> <i class="bi bi-arrow-left-circle" style="font-size: 1rem;"></i> Back</a>
    </form>
</div>
@endsection
