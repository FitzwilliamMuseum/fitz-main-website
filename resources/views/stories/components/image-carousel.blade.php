{{-- Reuses the markup and splide script from support.components.image-gallery --}}
@if(!empty($component['image_carousel_items']))
    <div class="story-component image-gallery">
        <div class="image-gallery__wrap">
            <section class="collection-carousel splide p-0">
                <div class="splide__arrows splide__arrows--ltr">
                    <button class="splide__arrow splide__arrow--prev carousel-control-prev" type="button" aria-label="Previous slide">
                        <svg height="48" viewBox="0 0 48 48" width="64" xmlns="http://www.w3.org/2000/svg">
                            <path fill="black" d="M0 0h48v48h-48z"></path>
                            <path fill="white" d="M14.83 30.83l9.17-9.17 9.17 9.17 2.83-2.83-12-12-12 12z"></path>
                        </svg>
                    </button>
                    <button class="splide__arrow splide__arrow--next carousel-control-next" type="button" aria-label="Next slide">
                        <svg height="48" viewBox="0 0 48 48" width="64" xmlns="http://www.w3.org/2000/svg">
                            <path fill="black" d="M0 0h48v48h-48z"></path>
                            <path fill="white" d="M14.83 30.83l9.17-9.17 9.17 9.17 2.83-2.83-12-12-12 12z"></path>
                        </svg>
                    </button>
                </div>
                <div class="splide__track">
                    <ul class="splide__list">
                        @foreach($component['image_carousel_items'] as $item)
                            <li class="splide__slide">
                                @include('stories.partials.image', [
                                    'file' => $item['image'] ?? null,
                                    'caption' => $item['caption'] ?? null,
                                    'alt' => $item['alt_text'] ?? null,
                                ])
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
    </div>

    @pushOnce('fitzwilliamScripts')
        <script defer type="text/javascript" src="{{ asset('/js/image-gallery.js') }}"></script>
    @endPushOnce
@endif
