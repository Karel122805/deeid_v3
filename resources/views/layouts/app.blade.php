<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DEEI V3') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Estilos base DEEI para paneles internos -->
        <style>
            [x-cloak] {
                display: none !important;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                min-height: 100vh;
                background:
                    radial-gradient(circle at top left, rgba(139, 92, 246, 0.20), transparent 32rem),
                    radial-gradient(circle at top right, rgba(192, 132, 252, 0.18), transparent 30rem),
                    linear-gradient(135deg, #f8f5ff 0%, #f3efff 45%, #fafafa 100%);
            }

            .deei-page-shell {
                position: relative;
                min-height: 100vh;
                overflow-x: hidden;
            }

            .deei-page-shell::before {
                content: "";
                position: fixed;
                inset: 0;
                pointer-events: none;
                background-image:
                    linear-gradient(rgba(109, 40, 217, 0.04) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(109, 40, 217, 0.04) 1px, transparent 1px);
                background-size: 42px 42px;
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.75), transparent 85%);
                z-index: 0;
            }

            .deei-main-wrapper {
                position: relative;
                z-index: 1;
                min-height: 100vh;
            }

            .deei-header {
                border-bottom: 1px solid rgba(124, 58, 237, 0.12);
                background: rgba(255, 255, 255, 0.78);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                box-shadow: 0 16px 50px rgba(76, 29, 149, 0.08);
            }

            .deei-header-inner {
                max-width: 80rem;
                margin-left: auto;
                margin-right: auto;
                padding: 1.5rem 1rem;
            }

            @media (min-width: 640px) {
                .deei-header-inner {
                    padding-left: 1.5rem;
                    padding-right: 1.5rem;
                }
            }

            @media (min-width: 1024px) {
                .deei-header-inner {
                    padding-left: 2rem;
                    padding-right: 2rem;
                }
            }

            .deei-content {
                max-width: 80rem;
                margin-left: auto;
                margin-right: auto;
                padding: 2rem 1rem 3rem;
            }

            @media (min-width: 640px) {
                .deei-content {
                    padding-left: 1.5rem;
                    padding-right: 1.5rem;
                }
            }

            @media (min-width: 1024px) {
                .deei-content {
                    padding-left: 2rem;
                    padding-right: 2rem;
                }
            }

            .deei-card {
                background: rgba(255, 255, 255, 0.88);
                border: 1px solid rgba(124, 58, 237, 0.12);
                border-radius: 1.25rem;
                box-shadow: 0 18px 45px rgba(76, 29, 149, 0.08);
            }

            .deei-soft-card {
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.94), rgba(250, 245, 255, 0.90));
                border: 1px solid rgba(124, 58, 237, 0.12);
                border-radius: 1.25rem;
                box-shadow: 0 18px 45px rgba(76, 29, 149, 0.08);
            }

            .deei-title {
                color: #2e1065;
                font-weight: 800;
                letter-spacing: -0.03em;
            }

            .deei-subtitle {
                color: #6b21a8;
                font-weight: 600;
            }

            .deei-muted {
                color: #6b7280;
            }

            .deei-button-primary {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                border-radius: 0.875rem;
                background: linear-gradient(135deg, #6d28d9, #9333ea);
                padding: 0.65rem 1rem;
                color: #ffffff;
                font-size: 0.875rem;
                font-weight: 700;
                box-shadow: 0 12px 26px rgba(109, 40, 217, 0.24);
                transition: all 180ms ease;
            }

            .deei-button-primary:hover {
                transform: translateY(-1px);
                background: linear-gradient(135deg, #5b21b6, #7e22ce);
                box-shadow: 0 16px 32px rgba(109, 40, 217, 0.30);
            }

            .deei-button-secondary {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
                border-radius: 0.875rem;
                border: 1px solid rgba(124, 58, 237, 0.20);
                background: rgba(255, 255, 255, 0.82);
                padding: 0.65rem 1rem;
                color: #5b21b6;
                font-size: 0.875rem;
                font-weight: 700;
                transition: all 180ms ease;
            }

            .deei-button-secondary:hover {
                transform: translateY(-1px);
                background: #f5f3ff;
                border-color: rgba(124, 58, 237, 0.35);
            }

            .deei-table {
                width: 100%;
                overflow: hidden;
                border-radius: 1rem;
                border: 1px solid rgba(124, 58, 237, 0.12);
                background: rgba(255, 255, 255, 0.90);
            }

            .deei-input,
            .deei-select,
            .deei-textarea {
                border-radius: 0.875rem !important;
                border-color: rgba(124, 58, 237, 0.22) !important;
                background-color: rgba(255, 255, 255, 0.90) !important;
            }

            .deei-input:focus,
            .deei-select:focus,
            .deei-textarea:focus {
                border-color: #8b5cf6 !important;
                box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.18) !important;
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased text-slate-800">
        <div class="deei-page-shell">
            <div class="deei-main-wrapper">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="deei-header">
                        <div class="deei-header-inner">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="deei-content">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            function formatLocalDates() {
                const dateElements = document.querySelectorAll('[data-local-datetime]');

                dateElements.forEach(function (element) {
                    const rawDate = element.getAttribute('data-local-datetime');

                    if (!rawDate) {
                        return;
                    }

                    const date = new Date(rawDate);

                    if (isNaN(date.getTime())) {
                        return;
                    }

                    const formattedDate = new Intl.DateTimeFormat('es-MX', {
                        year: 'numeric',
                        month: '2-digit',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    }).format(date);

                    element.textContent = formattedDate;
                });
            }

            document.addEventListener('DOMContentLoaded', formatLocalDates);
            window.addEventListener('pageshow', formatLocalDates);
        </script>
    </body>
</html>