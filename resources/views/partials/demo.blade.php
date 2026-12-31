{{-- Text-only demonstrations. The full text is in the page; JavaScript only plays it back. --}}
@switch($slug)
    @case('website')
        <div class="builder" data-demo="builder">
            <p>{{ __('site.demo.website.before') }} <span class="builder-kinds">@foreach (__('site.demo.website.kinds') as [$kind, $tool])<b @class(['on' => $loop->first])>{{ $kind }}</b>@endforeach</span> {{ __('site.demo.website.after') }}</p>
            <ul translate="no">@foreach (__('site.demo.website.kinds') as [$kind, $tool])<li @class(['on' => $loop->first])>{{ $tool }}</li>@endforeach</ul>
        </div>
        @break
    @case('bulk-sms')
        <div class="sms" data-demo="sms">
            <p class="sms-text" data-type>{{ __('site.demo.sms.text') }}</p>
            <p class="sms-count"><b data-count="500">{{ App\Support\Digits::localize('500') }}</b> {{ __('site.demo.sms.sent') }}</p>
        </div>
        @break
    @case('auto-payment')
        <dl class="checks" data-demo="checks" data-checking="{{ __('site.demo.domain.checking') }}">
            @foreach (__('site.demo.payment') as [$item, $state])<div><dt>{{ $item }}</dt><dd>{{ $state }}</dd></div>@endforeach
        </dl>
        @break
    @case('domain-hosting')
        <dl class="checks" data-demo="checks" data-checking="{{ __('site.demo.domain.checking') }}">
            @foreach (__('site.demo.domain.rows') as [$item, $state])<div><dt>{{ $item }}</dt><dd>{{ $state }}</dd></div>@endforeach
        </dl>
        @break
    @case('support')
        <ol class="chat" data-demo="chat">
            @foreach (__('site.demo.support') as [$side, $text])
                <li class="{{ $side }}"><span>{{ $text }}</span></li>
            @endforeach
        </ol>
        @break
    @case('auto-reply')
        <ol class="chat" data-demo="chat">
            @foreach (__('site.demo.chat') as [$side, $text])
                <li class="{{ $side }}"><span>{{ $text }}</span></li>
            @endforeach
        </ol>
        @break
    @case('auto-post')
        <div class="writer" data-demo="writer" data-draft="{{ __('site.demo.post.draft') }}" data-published="{{ __('site.demo.post.published') }}">
            <p class="writer-title" data-type>{{ __('site.demo.post.title') }}</p>
            <p data-type>{{ __('site.demo.post.body') }}</p>
            <p class="writer-status"><span>Blogger</span><span>WordPress</span><b data-state>{{ __('site.demo.post.published') }}</b></p>
        </div>
        @break
    @case('seo')
        <div class="snippet" data-demo="snippet">
            <div class="switch" role="group" aria-label="{{ __('site.demo.sample') }}">
                <button type="button" data-show="before" aria-pressed="false">{{ __('site.demo.seo.before') }}</button>
                <button type="button" data-show="after" aria-pressed="true">{{ __('site.demo.seo.after') }}</button>
            </div>
            @foreach (['before', 'after'] as $state)
                <div class="snippet-text" data-state-of="{{ $state }}">
                    <p class="snippet-title">{{ __("site.demo.seo.{$state}_title") }}</p>
                    <p>{{ __("site.demo.seo.{$state}_text") }}</p>
                </div>
            @endforeach
        </div>
        @break
    @case('facebook-ads')
        <p class="narrow" data-demo="narrow">{{ __('site.demo.facebook.start') }} @foreach (__('site.demo.facebook.parts') as $part)<mark>{{ $part }}</mark> @endforeach</p>
        @break
    @case('youtube-ads')
        <div class="hook" data-demo="hook">
            <p data-words>{{ __('site.demo.youtube.hook') }}</p>
            <p class="hook-skip"><span>{{ __('site.demo.youtube.skip') }}</span> <b data-count>{{ App\Support\Digits::localize('5') }}</b></p>
        </div>
        @break
@endswitch
