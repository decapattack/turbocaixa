<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TurboCaixa ERP') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="d-flex flex-column vh-100">
        <!-- Navbar -->
        @include('components.layouts.partials.navbar')

        <div class="d-flex flex-grow-1 overflow-hidden">
            <!-- Sidebar -->
            @include('components.layouts.partials.sidebar')

            <!-- Main Content -->
            <main class="flex-grow-1 overflow-auto p-4">
                @if (isset($header))
                    <header class="mb-4">
                        <div class="container-fluid">
                            {{ $header }}
                        </div>
                    </header>
                @endif
                
                <div class="container-fluid">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <!-- Footer -->
        @include('components.layouts.partials.footer')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
