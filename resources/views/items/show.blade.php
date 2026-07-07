@extends('layouts.app')

@section('title', $item->name)
@section('heading', $item->name)

@section('header-actions')
    <a href="{{ route('items.edit', $item) }}" class="btn btn-secondary">Edit</a>
    <a href="{{ route('items.index') }}" class="btn btn-ghost">Back</a>
@endsection

@section('content')
    <section class="panel detail-panel">
        @if ($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="detail-image">
        @endif

        <div class="detail-grid">
            <div>
                <p class="stat-label">SKU</p>
                <p class="mono">{{ $item->sku }}</p>
            </div>
            <div>
                <p class="stat-label">Category</p>
                <p>{{ $item->category ?? '—' }}</p>
            </div>
            <div>
                <p class="stat-label">Price</p>
                <p>${{ number_format($item->price, 2) }}</p>
            </div>
            <div>
                <p class="stat-label">Quantity</p>
                <p>{{ $item->quantity }} in stock (reorder at {{ $item->reorder_level }})</p>
            </div>
            <div>
                <p class="stat-label">Status</p>
                <p>
                    @if ($item->isLowStock())
                        <span class="badge badge-warn">Low stock</span>
                    @elseif ($item->is_active)
                        <span class="badge badge-ok">Active</span>
                    @else
                        <span class="badge badge-muted">Inactive</span>
                    @endif
                </p>
            </div>
        </div>

        @if ($item->description)
            <div class="detail-description">
                <p class="stat-label">Description</p>
                <p>{{ $item->description }}</p>
            </div>
        @endif
    </section>
@endsection
