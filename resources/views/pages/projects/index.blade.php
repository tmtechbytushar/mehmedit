<x-layout :title="__('site.seo.work.title')" :description="__('site.seo.work.description')" :trail="[lroute('projects.index') => __('site.nav.work')]" :index="$projects->isNotEmpty()">
    <header class="wrap page-head"><h1 data-reveal>{{ __('site.work.heading') }}</h1></header>
    <div class="wrap listing">
        @if ($projects->isEmpty())<p class="muted">{{ __('site.work.empty') }}</p>@else @include('partials.rows', ['items' => $projects, 'route' => 'projects.show', 'text' => 'summary', 'heading' => 'h2']) @endif
        {{ $projects->links('partials.pagination') }}
    </div>
    @include('partials.closing')
</x-layout>
