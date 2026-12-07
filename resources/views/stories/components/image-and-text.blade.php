<div class="story-component story-image-and-text row align-items-center">
    <div class="col-md-6">
        @include('stories.partials.image', [
            'file' => $component['image_and_text_image'] ?? null,
            'caption' => $component['image_and_text_caption'] ?? null,
        ])
    </div>
    <div class="col-md-6">
        @if(!empty($component['image_and_text_heading']))
            <h2>{{ $component['image_and_text_heading'] }}</h2>
        @endif
        @if(!empty($component['image_and_text_content']))
            {!! $component['image_and_text_content'] !!}
        @endif
        @if(!empty($component['button_text']) && !empty($component['button_link']))
            <a class="button--block" href="{{ $component['button_link'] }}">{{ $component['button_text'] }}</a>
        @endif
    </div>
</div>
