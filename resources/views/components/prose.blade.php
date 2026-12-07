{{-- Zet platte tekst om in alinea's: een lege regel in de tekst = nieuwe alinea. --}}
@props(['text'])

<div {{ $attributes->merge(['class' => 'prose']) }}>
    @foreach (preg_split('/\R{2,}/', trim($text)) as $paragraph)
        <p>{!! nl2br(e($paragraph)) !!}</p>
    @endforeach
</div>
