@props(['column', 'label', 'currentSort', 'currentDirection'])

@php
    $isCurrent = $currentSort === $column;
    $nextDirection = ($isCurrent && $currentDirection === 'asc') ? 'desc' : 'asc';
    $query = array_merge(request()->query(), ['sort' => $column, 'direction' => $nextDirection]);
@endphp

<a href="{{ request()->url().'?'.http_build_query($query) }}"
   class="inline-flex items-center gap-1 hover:text-sky-700 {{ $isCurrent ? 'text-sky-700' : '' }}">
    <span>{{ $label }}</span>
    <span class="text-[10px]">
        @if ($isCurrent)
            {{ $currentDirection === 'asc' ? '▲' : '▼' }}
        @else
            ⇅
        @endif
    </span>
</a>
