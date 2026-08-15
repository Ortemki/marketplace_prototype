@extends('layouts.app')

@section('title', ($mode === 'login' ? __('ui/auth.login.title') : __('ui/auth.register.title')).' — n5deal')

@section('assets')
    @vite(['resources/css/app.css', 'resources/css/pages/auth.css', 'resources/js/auth.js'])
@endsection

@push('head')
    <script>
        window.__I18N__ = @json(\App\Support\UiTranslations::forFrontend());
    </script>
@endpush

@section('content')
    <div id="auth-app" data-mode="{{ $mode }}"></div>
@endsection
