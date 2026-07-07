@extends('layouts.app')

@section('title', 'Settings')
@section('heading', 'Settings')

@section('content')
    <section class="panel">
        <div class="form-grid">
            <div class="form-field">
                <label>Application name</label>
                <input type="text" value="{{ config('app.name') }}" disabled>
            </div>
            <div class="form-field">
                <label>Environment</label>
                <input type="text" value="{{ config('app.env') }}" disabled>
            </div>
        </div>
        <p class="empty-note">This is a demo settings page for the student project. Wire it up to a real settings table if you need persisted preferences.</p>
    </section>
@endsection
