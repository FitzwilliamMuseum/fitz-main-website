<div class="story-component story-image-banner">
    @include('stories.partials.image', [
        'file' => $component['image_banner_image'] ?? null,
        'caption' => $component['image_banner_caption'] ?? null,
    ])
</div>
