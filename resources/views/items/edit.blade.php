@extends('layouts.app')

@section('title', 'Edit Item')
@section('heading', 'Edit ' . $item->name)

@section('content')
    <section class="panel">
        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('items._form')

            <div class="form-actions">
                <a href="{{ route('items.show', $item) }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Item</button>
            </div>
        </form>
    </section>
@endsection
