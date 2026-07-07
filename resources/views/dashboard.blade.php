@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Overview')

@section('header-actions')
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ New Item</a>
@endsection

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Total Items</p>
            <p class="stat-value">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Active Items</p>
            <p class="stat-value">{{ $stats['active'] }}</p>
        </div>
        <div class="stat-card stat-card-warn">
            <p class="stat-label">Low Stock</p>
            <p class="stat-value">{{ $stats['low_stock'] }}</p>
        </div>
        <div class="stat-card stat-card-accent">
            <p class="stat-label">Inventory Value</p>
            <p class="stat-value">${{ number_format($stats['total_value'], 2) }}</p>
        </div>
    </div>

    <div class="two-col">
        <section class="panel">
            <div class="panel-head">
                <h2>Recently Added</h2>
                <a href="{{ route('items.index') }}" class="link">View all</a>
            </div>

            @if ($recentItems->isEmpty())
                <p class="empty-note">No items yet. Add your first item to the inventory.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentItems as $item)
                            <tr>
                                <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                                <td>{{ $item->category ?? '—' }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    @if ($item->isLowStock())
                                        <span class="badge badge-warn">Low stock</span>
                                    @elseif ($item->is_active)
                                        <span class="badge badge-ok">Active</span>
                                    @else
                                        <span class="badge badge-muted">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Top Categories</h2>
                <a href="{{ route('categories') }}" class="link">Manage</a>
            </div>

            @if ($topCategories->isEmpty())
                <p class="empty-note">No categories yet.</p>
            @else
                <ul class="category-list">
                    @foreach ($topCategories as $category)
                        <li>
                            <span>{{ $category->category }}</span>
                            <span class="category-count">{{ $category->total }} items</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
