@extends('layouts.app')

@section('title', 'Categories')
@section('heading', 'Categories')

@section('content')
    <section class="panel">
        @if ($categories->isEmpty())
            <p class="empty-note">No categories yet. Add items with a category to see them grouped here.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Items</th>
                        <th>Total Stock</th>
                        <th>Value</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->category }}</td>
                            <td>{{ $category->total }}</td>
                            <td>{{ $category->stock }}</td>
                            <td>${{ number_format($category->value, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
