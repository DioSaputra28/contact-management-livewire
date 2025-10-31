@extends('components.layouts.app')

@section('title', 'Edit Address')

@section('content')
    <div class="p-8">
        <livewire:address-form :address="$address" />
    </div>
@endsection
