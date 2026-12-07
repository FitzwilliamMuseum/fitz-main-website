{{-- No image field for image groups in Directus yet: reads image_carousel_items until one exists --}}
@if(!empty($component['image_carousel_items']))
    <div class="story-component story-image-group row">
        @foreach($component['image_carousel_items'] as $item)
            <div class="col-sm-6 col-md-4">
                @include('stories.partials.image', [
                    'file' => $item['image'] ?? null,
                    'caption' => $item['caption'] ?? null,
                    'alt' => $item['alt_text'] ?? null,
                ])
            </div>
        @endforeach
    </div>
@endif
