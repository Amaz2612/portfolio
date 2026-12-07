{{-- Homepage: elke sectie staat in een eigen partial in resources/views/sections. --}}
<x-layouts.app>
    @include('sections.hero')
    @include('sections.about')
    @include('sections.skills')
    @include('sections.projects')
    @include('sections.github')
    @include('sections.contact')
</x-layouts.app>
