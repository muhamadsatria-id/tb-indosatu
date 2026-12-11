<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Terjadi Gangguan') — TB INDOSATU</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-surface text-on-surface font-body antialiased flex items-center justify-center p-4 md:p-8">
    <main class="w-full max-w-[560px]">
        <section class="bg-surface-container-lowest border border-outline-variant rounded-md shadow-2xl overflow-hidden">
            <div class="h-1.5 bg-[#1b3b2b]"></div>
            <div class="px-6 py-8 md:px-10 md:py-10 text-center">
                <p class="font-label text-label-md uppercase tracking-widest text-[#1b3b2b]">Kode Error</p>
                <p class="font-headline text-[76px] leading-none font-semibold text-[#1b3b2b] tabular-nums">@yield('code', '500')</p>
                <h1 class="font-headline text-headline-lg text-on-surface mt-4">@yield('title', 'Terjadi Gangguan Sistem')</h1>
                <p class="font-body text-body-md text-on-surface-variant mt-3 max-w-[420px] mx-auto">@yield('description', 'Terjadi gangguan saat memuat halaman. Silakan coba lagi atau kembali ke dashboard.')</p>


                <div class="mt-6 flex flex-wrap items-center justify-center gap-2.5 pt-4 md:pt-6">

                    <button
                        type="button"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('dashboard') }}'; }"
                        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">
                        Kembali
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="inline-flex items-center justify-center rounded bg-[#1b3b2b] px-3.5 py-2 text-xs font-semibold text-on-primary shadow-sm hover:bg-[#162f22] active:scale-95 transition-all">
                        Ke Dashboard
                    </a>

                    <button
                        type="button"
                        onclick="window.location.reload()"
                        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low transition-colors">
                        Muat Ulang
                    </button>

                </div>

            </div>
            <p class="text-center font-body text-body-sm text-on-surface-variant mt-5 p-4">TB INDOSATU — Toko Bangunan 39</p>
        </section>
        
    </main>
</body>

</html>