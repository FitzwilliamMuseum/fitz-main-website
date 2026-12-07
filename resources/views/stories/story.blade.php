@extends('layouts.stories')
@section('title', $story['title'])
@if(!empty($story['hero_image']['data']['full_url']))
    @section('hero_image', $story['hero_image']['data']['full_url'])
    @section('hero_image_title', $story['hero_image']['description'] ?? '')
@else
    @section('hero_image', env('CONTENT_STORE') . 'img_20190105_153947.jpg')
    @section('hero_image_title', "The inside of our Founder's entrance")
@endif
@section('description', $story['title'])
@section('keywords', 'stories,museum,cambridge')
@section('content')
    <article class="story">
        @foreach($story['sections'] as $section)
            @include('stories.partials.section', ['section' => $section])
        @endforeach
    </article>
@endsection
