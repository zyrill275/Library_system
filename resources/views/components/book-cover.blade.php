@props(['book'])
{{-- Uploaded photo if there is one, otherwise one of four cover layouts --}}
<div {{ $attributes->class(['cover', 'c' . ($book->id % 7), 'p' . ($book->id % 4)]) }}>
    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
    @else
        <span class="art" aria-hidden="true"></span>
        <span class="ct">{{ \Illuminate\Support\Str::limit($book->title, 45) }}</span>
        <span class="ca">{{ $book->author }}</span>
    @endif
</div>
