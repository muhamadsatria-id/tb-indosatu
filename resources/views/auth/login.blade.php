<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login | Toko Bangunan 39</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])    
    <!-- <style>
        .glass-overlay {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        input:focus {
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        }
    </style> -->
</head>
<body class="bg-surface-dim min-h-screen flex flex-col justify-between p-margin-mobile md:p-margin-desktop relative overflow-y-auto overflow-x-hidden">

    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary-container rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary-container rounded-full blur-[120px]"></div>
    </div>

    <div class="flex-1 flex items-center justify-center w-full z-10">
        <main class="w-full max-w-[400px]">
            <div class="bg-surface-container-lowest border border-outline-variant shadow-lg rounded-md overflow-hidden animate-in fade-in zoom-in duration-500">
                
                <div class="p-lg text-center border-b border-outline-variant/30">
                    <img src="{{ asset('logo.png') }}" alt="Logo Toko Bangunan 39" class="mx-auto w-16 h-16"/>
                    <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">TB INDOSATU</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-xs">Building Materials Sales Portal</p>
                </div>
                
                <form class="p-lg space-y-md" method="POST" action="/login">
                    @csrf

                    @if ($errors->any())
                        <div id="error-alert" data-alert data-alert-timeout="5000" class="relative bg-error/10 border border-error text-error rounded-md p-md pr-lg flex items-start gap-sm transition-all duration-300">
                            <span class="material-symbols-outlined text-[22px] leading-none mt-[1px] shrink-0">warning</span>
                            <div class="text-left pr-2">
                                <p class="font-label-md text-label-md uppercase tracking-wide font-semibold">Login gagal</p>
                                <p class="font-body-md text-body-md mt-xs">{{ $errors->first() }}</p>
                            </div>
                            <button id="btn-close-alert" data-alert-close class="absolute top-2 right-2 text-error/60 hover:text-error transition-colors focus:outline-none" type="button" aria-label="Dismiss alert">
                                <span class="material-symbols-outlined text-[18px]">close</span>
                            </button>
                        </div>
                    @endif

                    <div class="space-y-xs">
                        <label class="font-label-md text-label-md text-on-surface-variant block" for="username">USERNAME</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">person</span>
                            <input class="w-full pl-xl pr-md py-md bg-surface-container-lowest border border-outline-variant rounded font-body-md text-body-md focus:outline-none focus:border-primary-container transition-all" id="username" name="username" value="{{ old('username') }}" placeholder="Enter your credentials" required type="text" autocomplete="username" autofocus/>
                        </div>
                    </div>

                    <div class="space-y-xs">
                        <div class="flex justify-between items-center">
                            <label class="font-label-md text-label-md text-on-surface-variant block" for="password">PASSWORD</label>
                            <a class="font-label-md text-label-md text-secondary hover:text-secondary-container transition-colors" href="#" onclick="return false;">FORGOT PASSWORD?</a>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                            <input class="w-full pl-xl pr-[48px] py-md bg-surface-container-lowest border border-outline-variant rounded font-body-md text-body-md focus:outline-none focus:border-primary-container transition-all" id="password" name="password" placeholder="••••••••" required type="password" autocomplete="current-password"/>
                            <button class="absolute right-md top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface transition-colors" type="button">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center space-x-sm pt-xs">
                        <input class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary-container" id="remember" name="remember" type="checkbox"/>
                        <label class="font-body-md text-body-md text-on-surface-variant cursor-pointer select-none" for="remember">Stay signed in for 30 days</label>
                    </div>

                    <button class="w-full py-md bg-primary hover:bg-on-primary-fixed-variant text-on-primary font-headline-md text-headline-md rounded shadow-sm active:scale-[0.98] transition-all flex items-center justify-center space-x-sm mt-sm" type="submit">
                        <span>Login to Dashboard</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>

                <div class="bg-surface-container-low p-md border-t border-outline-variant/30 text-center">
                    <p class="font-label-md text-label-md text-on-surface-variant">Authorized Personnel Only. <br class="md:hidden"/> Access is logged and monitored.</p>
                </div>
            </div>
        </main>
    </div>

    <footer class="w-full text-center space-y-sm z-10 mt-12 pb-2 shrink-0">
        <div class="flex justify-center space-x-lg text-outline">
            <a class="font-label-md text-label-md hover:text-on-surface transition-colors" href="#" onclick="return false;">Security Policy</a>
            <a class="font-label-md text-label-md hover:text-on-surface transition-colors" href="#" onclick="return false;">System Status</a>
            <a class="font-label-md text-label-md hover:text-on-surface transition-colors" href="#" onclick="return false;">Contact Support</a>
        </div>
        <p class="font-label-sm text-label-sm text-outline uppercase tracking-widest">© 2026 Toko Bangunan Indosatu Systems. All Rights Reserved. Designed by <a href="https://muhamadsatria.my.id" target="_blank" rel="noopener noreferrer">SARDEVSTUDIO</a>.</p>
    </footer>

    <div class="fixed bottom-0 left-0 p-margin-desktop opacity-30 select-none pointer-events-none hidden lg:block">
        <div class="flex items-center space-x-sm border-l-4 border-primary pl-md py-sm">
            <span class="font-headline-xl text-headline-xl text-on-surface-variant/20 font-black">SARDEVSTUDIO.</span>
        </div>
    </div>

    <script>
        const toggleBtn = document.querySelector('form button[type="button"]');
        const passInput = document.querySelector('#password');
        const icon = toggleBtn.querySelector('.material-symbols-outlined');
        
        // Password Visibility Toggle
        toggleBtn.addEventListener('click', () => {
            const isPass = passInput.type === 'password';
            passInput.type = isPass ? 'text' : 'password';
            icon.textContent = isPass ? 'visibility_off' : 'visibility';
        });

        // Close Alert Functionality
        const btnCloseAlert = document.querySelector('#btn-close-alert');
        const errorAlert = document.querySelector('#error-alert');
        if (btnCloseAlert && errorAlert) {
            btnCloseAlert.addEventListener('click', () => {
                errorAlert.style.display = 'none';
            });
        }

        // Dynamic Icon Color on Input Focus (Spesifik hanya untuk input teks & password)
        const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                const iconEl = input.parentElement.querySelector('.material-symbols-outlined');
                if(iconEl) iconEl.style.color = '#6b7686';
            });
            input.addEventListener('blur', () => {
                const iconEl = input.parentElement.querySelector('.material-symbols-outlined');
                if(iconEl) iconEl.style.color = '';
            });
        });
    </script>
</body>
</html>