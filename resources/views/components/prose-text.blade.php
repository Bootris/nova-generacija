@props(['text'])

{{-- Plain text from settings: a blank line starts a new paragraph. --}}
@foreach (preg_split("/\R{2,}/", trim((string) $text)) as $paragraph)
    @if (filled($paragraph))
        <p>{!! nl2br(e($paragraph)) !!}</p>
    @endif
@endforeach
