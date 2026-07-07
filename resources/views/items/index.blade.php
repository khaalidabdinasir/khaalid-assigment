@extends('layouts.app')

@section('title', 'Inventory')
@section('heading', 'Inventory')

@section('header-actions')
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ New Item</a>
@endsection

@section('content')
    <section class="panel">
        <form action="{{ route('items.index') }}" method="GET" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search items…">

            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-secondary">Filter</button>
            @if (request('search') || request('category'))
                <a href="{{ route('items.index') }}" class="link">Reset</a>
            @endif
        </form>

        @if ($items->isEmpty())
            <p class="empty-note">No items match your filters.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="mono">{{ $item->sku }}</td>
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
                            <td class="row-actions">
                                <a href="{{ route('items.edit', $item) }}" class="link">Edit</a>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link link-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $items->links() }}
            </div>
        @endif
    </section>
@endsection
