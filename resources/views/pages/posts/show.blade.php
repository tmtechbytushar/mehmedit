<x-layout :title="$post->t('title')" :description="$post->t('excerpt')" :image="$post->imageUrl()" :schema="App\Support\Seo::articleSchema($post)" :article="true"
    :trail="[lroute('posts.index') => __('site.nav.blog'), lroute('posts.show', $post->slug) => $post->t('title')]">
    <article class="wrap article">
        <header class="page-head"><h1 data-reveal>{{ $post->t('title') }}</h1><p>{{ $post->t('excerpt') }}</p><time class="muted" datetime="{{ $post->published_at->toDateString() }}">{{ App\Support\Digits::date($post->published_at) }}</time></header>
        @if ($post->imageUrl())<img src="{{ $post->imageUrl() }}" alt="{{ $post->t('title') }}" width="1200" height="630" fetchpriority="high">@endif
        <div class="prose">{!! str($post->t('body'))->sanitizeHtml() !!}</div>
    </article>
    @if ($related->isNotEmpty())
        <section class="wrap related">
            <h2 data-reveal>{{ __('site.blog.related') }}</h2>
            @include('partials.posts', ['posts' => $related, 'lead' => false, 'heading' => 'h3'])
        </section>
    @endif
    @include('partials.closing')
</x-layout>
