<div class="story-component story-image-component col-max-800 mx-auto">
    @include('stories.partials.image', [
        'file' => $component['image_image'] ?? null,
        'caption' => $component['image_caption'] ?? null,
    ])
</div>
