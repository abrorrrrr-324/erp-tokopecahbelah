<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Pecah Belah</title>
    <link rel="icon" type="image/png" href="{{ asset('store-logo-icon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        .login-grid {
            background:
                radial-gradient(circle at 12% 12%, rgba(251, 173, 24, 0.12), transparent 24rem),
                radial-gradient(circle at 88% 88%, rgba(120, 113, 108, 0.10), transparent 22rem),
                #f5f5f4;
        }
        .brand-panel {
            background:
                linear-gradient(145deg, rgba(251, 173, 24, 0.08), transparent 48%),
                #1c1917;
        }
        .brand-dots {
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        @media (max-width: 1023px) {
            .login-card { min-height: 100vh; border: 0; border-radius: 0; }
        }
        @media print {
            .login-grid { background: white; }
        }
    </style>
</head>
<body class="login-grid text-stone-800 antialiased">
    <main class="flex min-h-screen items-center justify-center p-0 lg:p-6">
        <section class="login-card mx-auto grid w-full max-w-4xl overflow-hidden bg-white shadow-[0_18px_50px_rgba(15,23,42,.13)] lg:grid-cols-[1fr_.95fr] lg:rounded-[26px]">
            <div class="brand-panel brand-dots relative hidden min-h-[520px] overflow-hidden p-8 text-white lg:flex lg:flex-col">
                <div class="absolute -bottom-24 -right-24 h-60 w-60 rounded-full border border-amber-400/20"></div>
                <div class="absolute -bottom-14 -right-14 h-40 w-40 rounded-full border border-stone-400/20"></div>

                <div class="relative z-10 flex items-center">
                    <img src="{{ asset('store-logo-full.png') }}" alt="Toko Pecah Belah"
                        class="h-24 w-full max-w-[420px] object-contain object-left">
                </div>

                <div class="relative z-10 my-auto max-w-sm py-8">
                    <span class="inline-flex rounded-full border border-amber-300/30 bg-amber-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-amber-300">
                        ERP (Enterprise Resource Planning
                    </span>
                    <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-white">
                        Kelola penjualan dan persediaan dengan mudah.
                    </h1>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-stone-300">
                        Masuk untuk mengakses transaksi, pembelian, stok, laporan, dan pengelolaan toko sesuai hak akses.
                    </p>
                </div>

                <div class="relative z-10 flex items-center gap-3 border-t border-white/10 pt-4 text-xs text-stone-400">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,.8)]"></span>
                    Sistem siap digunakan
                </div>
            </div>

            <div class="flex min-h-[520px] items-center justify-center bg-white px-5 py-8 sm:px-9 lg:px-10">
                <div class="w-full max-w-[340px]">
                    <div class="mb-6 flex justify-center rounded-xl bg-stone-900 px-3 py-2.5 lg:hidden">
                        <img src="{{ asset('store-logo-full.png') }}" alt="Toko Pecah Belah"
                            class="h-20 w-full max-w-[300px] object-contain">
                    </div>

                    <div class="mb-6">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-600">Area Login</p>
                        <h2 class="mt-1.5 text-2xl font-extrabold tracking-tight text-stone-900">Selamat datang</h2>
                        <p class="mt-1.5 text-xs leading-5 text-stone-500">
                            Masuk menggunakan akun yang telah didaftarkan.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-xs text-red-700" role="alert">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                                <path d="M12 7V13M12 17V17.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-1.5 block text-xs font-semibold text-stone-700">Email</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M4 7L12 13L20 7" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    class="w-full rounded-lg border border-stone-200 bg-stone-50 py-2.5 pl-10 pr-3.5 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-100"
                                    placeholder="nama@email.com" autocomplete="email" required>
                            </div>
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-xs font-semibold text-stone-700">Password</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M8 10V7C8 4.8 9.8 3 12 3C14.2 3 16 4.8 16 7V10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                                <input id="password" type="password" name="password"
                                    class="w-full rounded-lg border border-stone-200 bg-stone-50 py-2.5 pl-10 pr-11 text-sm text-stone-900 outline-none transition placeholder:text-stone-400 focus:border-amber-400 focus:bg-white focus:ring-4 focus:ring-amber-100"
                                    placeholder="Masukkan password" autocomplete="current-password" required>
                                <button id="toggle-password" type="button"
                                    class="absolute right-2.5 top-1/2 inline-flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg text-stone-400 transition hover:bg-stone-100 hover:text-stone-700"
                                    aria-label="Tampilkan password">
                                    <svg id="eye-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M2.5 12C4.5 8.4 7.8 6 12 6C16.2 6 19.5 8.4 21.5 12C19.5 15.6 16.2 18 12 18C7.8 18 4.5 15.6 2.5 12Z" stroke="currentColor" stroke-width="1.8"/>
                                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                    <svg id="eye-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M3 3L21 21M10.6 6.1C11.1 6 11.5 6 12 6C16.2 6 19.5 8.4 21.5 12C20.8 13.2 19.9 14.3 18.9 15.2M6.2 8.1C3.9 9.6 2.5 12 2.5 12C4.5 15.6 7.8 18 12 18C13.2 18 14.3 17.8 15.3 17.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-amber-500 px-4 py-3 text-sm font-bold text-stone-900 shadow-lg shadow-amber-900/10 transition hover:bg-amber-400 focus:outline-none focus:ring-4 focus:ring-amber-200 active:translate-y-px">
                            Masuk ke Sistem
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12H19M14 7L19 12L14 17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </form>

                    <p class="mt-6 text-center text-[11px] text-stone-400">
                        © {{ date('Y') }} Toko Pecah Belah
                    </p>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('toggle-password');
            const password = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClose = document.getElementById('eye-close');

            toggle?.addEventListener('click', function () {
                const showing = password.type === 'text';
                password.type = showing ? 'password' : 'text';
                eyeOpen.classList.toggle('hidden', !showing);
                eyeClose.classList.toggle('hidden', showing);
                toggle.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
            });
        });
    </script>
</body>
</html>
