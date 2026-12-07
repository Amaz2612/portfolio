{{-- Homepage: elke sectie staat in een eigen partial in resources/views/sections. --}}
<x-layouts.app>
    @include('sections.hero')
    @include('sections.about')
    @include('sections.skills')
    @include('sections.projects')
    @include('sections.github')
</x-layouts.app>
