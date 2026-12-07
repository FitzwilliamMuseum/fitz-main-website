<section class="story-section story-section--{{ $section['background_colour'] ?? 'white' }}">
    @foreach($section['components'] as $component)
        @includeIf($component['partial'], ['component' => $component])
    @endforeach
</section>
