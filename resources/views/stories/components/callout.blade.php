<aside class="story-component story-callout col-max-800 mx-auto">
    @if(!empty($component['callout_heading']))
        <h2>{{ $component['callout_heading'] }}</h2>
    @endif
    @if(!empty($component['callout_content']))
        <p>{!! nl2br(e($component['callout_content'])) !!}</p>
    @endif
    @if(!empty($component['button_text']) && !empty($component['button_link']))
        <a class="button--block" href="{{ $component['button_link'] }}">{{ $component['button_text'] }}</a>
    @endif
</aside>
