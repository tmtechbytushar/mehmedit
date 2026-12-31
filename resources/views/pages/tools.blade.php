<x-layout :title="__('site.seo.tools.title')" :description="__('site.seo.tools.description')" :trail="[lroute('tools') => __('site.tools.heading')]">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.tools.heading') }}</h1><p>{{ __('site.tools.intro') }}</p></header>
    <div class="wrap tools">
        @foreach (App\Models\Tool::CATEGORIES as $category)
            @continue(! $tools->has($category))
            <section class="tool-group">
                <h2>{{ __("site.tools.groups.$category") }}</h2>
                <ul>
                    @foreach ($tools[$category] as $tool)
                        <li>
                            <a class="tool-card" href="{{ $tool->url }}" target="_blank" rel="noopener">
                                <h3>{{ $tool->t('name') }}</h3>
                                <p>{{ $tool->t('tagline') }}</p>
                                <span translate="no">{{ $tool->host() }}<x-glyph name="out" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
    @include('partials.closing')
</x-layout>
