@php
    $links = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'patterns' => ['dashboard']],
        ['route' => 'items.index', 'label' => 'Inventory', 'patterns' => ['items.index', 'items.show', 'items.edit']],
        ['route' => 'items.create', 'label' => 'New Item', 'patterns' => ['items.create']],
        ['route' => 'categories', 'label' => 'Categories', 'patterns' => ['categories']],
        ['route' => 'reports', 'label' => 'Reports', 'patterns' => ['reports']],
        ['route' => 'settings', 'label' => 'Settings', 'patterns' => ['settings']],
    ];
@endphp

<header class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">K</span>
            <span class="brand-text">{{ config('app.name') }}</span>
        </a>

        <nav class="nav-links">
            @foreach ($links as $link)
                @php $active = collect($link['patterns'])->contains(fn ($p) => request()->routeIs($p)); @endphp
                <a href="{{ route($link['route']) }}" class="nav-link {{ $active ? 'is-active' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
