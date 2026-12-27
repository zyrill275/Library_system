@props(['name'])
@php($paths = [
    'home' => 'M3 11l9-8 9 8M5 10v10h14V10',
    'books' => 'M4 4h4v16H4zM10 4h4v16h-4zM16 5l4-1 3 15-4 1z',
    'plus' => 'M12 5v14M5 12h14',
    'check' => 'M4 12l5 5L20 6',
    'out' => 'M7 17L17 7M8 7h9v9',
    'clock' => 'M12 7v5l3 2M12 3a9 9 0 100 18 9 9 0 000-18z',
])
<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}"/></svg>
