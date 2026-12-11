@props([
    'search' => '',
    'perPage' => null,
    'sort' => null,
    'direction' => null,
    'placeholder' => 'Cari data...',
])

@php
    $perPage = $perPage ?: request('per_page', '10');
@endphp

<form method="GET" action="{{ url()->current() }}" class="table-toolbar">
    @if ($sort)
        <input type="hidden" name="sort" value="{{ $sort }}">
    @endif
    @if ($direction)
        <input type="hidden" name="direction" value="{{ $direction }}">
    @endif
    @if (request()->filled('status'))
        <input type="hidden" name="status" value="{{ request('status') }}">
    @endif

    <div class="toolbar-left">
        <label class="toolbar-label" for="perPageSelect">Tampilkan</label>
        <select name="per_page" id="perPageSelect" class="form-select form-select-sm toolbar-select" data-auto-submit>
            @foreach (['10' => '10', '25' => '25', '50' => '50', 'all' => 'Semua'] as $value => $label)
                <option value="{{ $value }}" @selected((string) $perPage === (string) $value)>{{ $label }}</option>
            @endforeach
        </select>
        <span class="toolbar-label">data</span>
    </div>

    <div class="toolbar-filters">
        {{ $slot }}
    </div>

    <div class="toolbar-search">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search"
                   name="q"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="{{ $placeholder }}"
                   aria-label="Cari data">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search d-sm-none"></i>
                <span class="d-none d-sm-inline">Cari</span>
            </button>
        </div>
        @if (request()->hasAny(['q', 'per_page', 'sort', 'direction', 'status', 'category', 'condition', 'role', 'action', 'filter']))
            <a href="{{ url()->current() }}" class="toolbar-reset" title="Atur ulang pencarian dan filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        @endif
    </div>
</form>
