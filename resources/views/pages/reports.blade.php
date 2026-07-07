@extends('layouts.app')

@section('title', 'Reports')
@section('heading', 'Reports')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Total Items</p>
            <p class="stat-value">{{ $stats['total_items'] }}</p>
        </div>
        <div class="stat-card stat-card-accent">
            <p class="stat-label">Inventory Value</p>
            <p class="stat-value">${{ number_format($stats['total_value'], 2) }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Average Price</p>
            <p class="stat-value">${{ number_format($stats['avg_price'], 2) }}</p>
        </div>
    </div>

    <div class="two-col">
        <section class="panel">
            <div class="panel-head">
                <h2>Value by Category</h2>
            </div>
            @if ($byCategory->isEmpty())
                <p class="empty-note">No data yet.</p>
            @else
                <table class="table">
                    <thead>
                        <tr><th>Category</th><th>Items</th><th>Value</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($byCategory as $row)
                            <tr>
                                <td>{{ $row->category }}</td>
                                <td>{{ $row->total }}</td>
                                <td>${{ number_format($row->value, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Needs Restocking</h2>
            </div>
            @if ($lowStock->isEmpty())
                <p class="empty-note">Everything is well stocked.</p>
            @else
                <table class="table">
                    <thead>
                        <tr><th>Item</th><th>Qty</th><th>Reorder at</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStock as $item)
                            <tr>
                                <td><a href="{{ route('items.show', $item) }}">{{ $item->name }}</a></td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->reorder_level }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
@endsection
