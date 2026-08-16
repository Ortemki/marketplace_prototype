@extends('layouts.app')

@section('title', __('ui/auth.suspended.title').' — n5deal')

@section('assets')
    @vite(['resources/css/app.css', 'resources/css/pages/auth.css', 'resources/js/suspended.js'])
@endsection

@push('head')
    <script>
        window.__I18N__ = @json(\App\Support\UiTranslations::forFrontend());
    </script>
@endpush

@section('content')
    <div id="suspended-app"></div>
@endsection
