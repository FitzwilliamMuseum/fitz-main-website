{{-- Expects $file (expanded Directus file), optional $caption and $alt --}}
@if(!empty($file['data']['full_url']))
    <figure class="story-image">
        <img src="{{ $file['data']['full_url'] }}"
             alt="{{ $alt ?? ($file['description'] ?? '') }}"
             @if(!empty($file['width'])) width="{{ $file['width'] }}" height="{{ $file['height'] }}" @endif
             loading="lazy">
        @if(!empty($caption))
            <figcaption>{{ $caption }}</figcaption>
        @endif
    </figure>
@endif
