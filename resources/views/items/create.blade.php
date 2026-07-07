@extends('layouts.app')

@section('title', 'New Item')
@section('heading', 'Add a New Item')

@section('content')
    <section class="panel">
        <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
            @include('items._form')

            <div class="form-actions">
                <a href="{{ route('items.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Item</button>
            </div>
        </form>
    </section>
@endsection
