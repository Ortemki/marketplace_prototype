@extends('layouts.app')

@section('title', __('ui/marketplace.buyer_home_title').' — n5deal')

@section('assets')
    @vite(['resources/css/app.css', 'resources/css/pages/marketplace.css', 'resources/js/marketplace.js'])
@endsection

@push('head')
    <script>
        window.__I18N__ = @json(\App\Support\UiTranslations::forFrontend());
        window.__MARKETPLACE__ = @json(\App\Support\MarketplaceContext::forPage('buyer-home', $role ?? 'buyer'));
    </script>
@endpush

@section('content')
    <div id="marketplace-app"></div>
@endsection
