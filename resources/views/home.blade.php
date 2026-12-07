{{-- Homepage: elke sectie staat in een eigen partial in resources/views/sections. --}}
<x-layouts.app>
    @include('sections.hero')
    @include('sections.about')
    @include('sections.skills')
</x-layouts.app>
