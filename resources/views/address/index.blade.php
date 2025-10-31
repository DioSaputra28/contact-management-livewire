@extends('components.layouts.app')

@section('title', 'Address')

@section('content')
    <div class="p-8 space-y-8">
        <!-- Address Form Component -->
        <livewire:address-form />

        <!-- Address Table Component -->
        <livewire:address-table />
    </div>
@endsection
