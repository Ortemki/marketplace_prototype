@extends('layouts.app')

@section('title', __('ui/manager.users.profile_title').' — n5deal')

@section('assets')
    @vite(['resources/css/app.css', 'resources/css/pages/marketplace.css', 'resources/js/marketplace.js'])
@endsection

@push('head')
    <script>
        window.__I18N__ = @json(\App\Support\UiTranslations::forFrontend());
        window.__MARKETPLACE__ = @json(array_merge(\App\Support\MarketplaceContext::forPage('manager-user', 'manager'), ['userId' => $user]));
    </script>
@endpush

@section('content')
    <div id="marketplace-app"></div>
@endsection
