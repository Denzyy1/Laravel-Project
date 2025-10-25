@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Blog Posts</h1>
    @foreach($posts as $post)
        <div class="card mb-3">
            <div class="card-body">
                <h4><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h4>
                @if($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid mb-2" style="max-height:200px;">
                @endif
                <p>{{ \Illuminate\Support\Str::limit($post->content, 200) }}</p>
                <p class="mb-0">
                    @foreach($post->categories as $c)
                        <span class="badge bg-secondary">{{ $c->name }}</span>
                    @endforeach
                </p>
            </div>
        </div>
    @endforeach

    {{ $posts->links() }}
</div>
@endsection
