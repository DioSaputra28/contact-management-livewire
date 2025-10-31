@extends('components.layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <livewire:contact-form :contact="$contact" />
@endsection
