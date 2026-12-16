<!DOCTYPE html>
<html lang="vi">
    <head>
        <x-head-meta :title="'Tài khoản — ' . config('brand.name')" />

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="min-h-screen bg-zad-bg text-zad-ink font-sans antialiased">
        <x-banner />

        <div class="min-h-screen bg-zad-bg">
            @livewire('navigation-menu')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white border-b border-black/[0.06]">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
