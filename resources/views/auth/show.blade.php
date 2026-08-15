<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mode === 'login' ? __('ui/auth.login.title') : __('ui/auth.register.title') }} — n5deal</title>
    @php
        $i18n = \App\Support\UiTranslations::forFrontend();
    @endphp
    <script>
        window.__I18N__ = @json($i18n);
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/auth.js'])
</head>
<body class="min-h-screen bg-white antialiased">
    <div id="auth-app" data-mode="{{ $mode }}"></div>
</body>
</html>
