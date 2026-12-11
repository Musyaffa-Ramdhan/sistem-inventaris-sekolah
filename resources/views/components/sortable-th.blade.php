@props(['column', 'label', 'sort' => null, 'direction' => 'asc', 'align' => 'start'])

@php
    $isActive = $sort === $column;
    $nextDirection = $isActive && $direction === 'asc' ? 'desc' : 'asc';
@endphp

<th scope="col" class="sortable-th text-{{ $align }}">
    <a href="{{ request()->fullUrlWithQuery(['sort' => $column, 'direction' => $nextDirection, 'page' => 1]) }}"
       class="sort-link {{ $isActive ? 'is-active' : '' }}">
        <span>{{ $label }}</span>
        @if ($isActive)
            <i class="bi bi-arrow-{{ $direction === 'asc' ? 'up' : 'down' }}"></i>
        @else
            <i class="bi bi-arrow-down-up"></i>
        @endif
    </a>
</th>
