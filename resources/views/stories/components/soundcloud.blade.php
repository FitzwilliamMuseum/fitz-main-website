@if(!empty($component['soundcloud']))
    <div class="story-component soundcloud-embed-component col-max-800 mx-auto">
        {!! SiteHelper::hideEmbed($component['soundcloud']) !!}
    </div>
@endif
