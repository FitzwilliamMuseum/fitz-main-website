@if(!empty($component['button_text']) && !empty($component['button_link']))
    <div class="story-component story-button col-max-800 mx-auto">
        <a class="button--block" href="{{ $component['button_link'] }}">{{ $component['button_text'] }}</a>
    </div>
@endif
