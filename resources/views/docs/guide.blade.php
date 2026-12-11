<x-docs-layout :title="$title" :section="'guide.'.$guide" :navigation="$navigation">
    <p class="eyebrow">User guide</p>
    <h1>{{ $title }}</h1>
    {!! $html !!}
</x-docs-layout>
