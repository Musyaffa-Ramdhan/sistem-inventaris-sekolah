@props(['items' => []])

@if (count($items))
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb app-breadcrumb">
            @foreach ($items as $item)
                @php
                    $label = $item['label'] ?? '';
                    $url = $item['url'] ?? null;
                @endphp
                @if ($url && ! $loop->last)
                    <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif
