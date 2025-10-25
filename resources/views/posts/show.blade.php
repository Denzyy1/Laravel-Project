@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $post->title }}</h1>
    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid mb-3">
    @endif
    <div>{!! nl2br(e($post->content)) !!}</div>
    <p class="mt-3">
        @foreach($post->categories as $c)
            <span class="badge bg-secondary">{{ $c->name }}</span>
        @endforeach
    </p>
</div>
@endsection
