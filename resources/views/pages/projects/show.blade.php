<x-layout :title="$project->t('title')" :description="$project->t('summary')" :image="$project->imageUrl()" :schema="App\Support\Seo::articleSchema($project)" :article="true"
    :trail="[lroute('projects.index') => __('site.nav.work'), lroute('projects.show', $project->slug) => $project->t('title')]">
    <article class="wrap article">
        <header class="page-head"><h1 data-reveal>{{ $project->t('title') }}</h1><p>{{ $project->t('summary') }}</p><time class="muted" datetime="{{ $project->published_at->toDateString() }}">{{ App\Support\Digits::date($project->published_at) }}</time></header>
        @if ($project->imageUrl())<img src="{{ $project->imageUrl() }}" alt="{{ $project->t('title') }}">@endif
        <div class="prose">{!! str($project->t('body'))->sanitizeHtml() !!}</div>
        @if ($project->url)<a class="button" href="{{ $project->url }}" target="_blank" rel="noopener">{{ __('site.work.visit') }}</a>@endif
    </article>
    @include('partials.closing')
</x-layout>
