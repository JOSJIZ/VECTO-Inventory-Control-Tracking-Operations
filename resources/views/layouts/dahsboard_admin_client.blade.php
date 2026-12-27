<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/jquery-4.1.0.min.js'])


    @livewireStyles
</head>

{{-- Latar abu-abu lembut supaya kartu putih terlihat menonjol --}}
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        @include('_components.SidebarMenuClient')

        <div class="min-w-0 flex-1">
            @include('_components.NavbarMenuClient')

            <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
    <script>
        window.addEventListener('load', function() {
            const $ = window.jQuery;
            $('#clientSidebarToggle').on('click', function() {
                $('#clientSidebar').toggleClass('-translate-x-full');
                $('#clientSidebarBackdrop').toggleClass('hidden');
            });

            $('#clientSidebarBackdrop').on('click', function() {
                $('#clientSidebar').addClass('-translate-x-full');
                $(this).addClass('hidden');
            });
        });
    </script>
</body>

</html>