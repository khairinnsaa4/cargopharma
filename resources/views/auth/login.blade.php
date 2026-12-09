<!DOCTYPE html>
<html lang="id" class="h-full bg-[#F8FAFC] text-stone-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | CargoPharma Global Logistics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#F0F9FF',
                            100: '#E0F2FE',
                            200: '#BAE6FD',
                            300: '#7DD3FC',
                            400: '#38BDF8',
                            500: '#0EA5E9',
                            600: '#0284C7',
                            700: '#0369A1',
                            800: '#075985',
                            900: '#0C4A6E',
                            950: '#082F49',
                        },
                        stone: {
                            50: '#FAFAF9',
                            100: '#F5F5F4',
                            200: '#E7E5E4',
                            300: '#D6D3D1',
                            400: '#A8A29E',
                            500: '#78716C',
                            600: '#57534E',
                            700: '#44403C',
                            800: '#292524',
                            900: '#1C1917',
                            950: '#0C0A09',
                        },
                        rose: {
                            50: '#FFF1F2',
                            100: '#FFE4E6',
                            200: '#FECDD3',
                            300: '#FDA4AF',
                            400: '#FB7185',
                            500: '#F43F5E',
                            600: '#E11D48',
                            700: '#BE123C',
                            800: '#9F1239',
                            900: '#881337',
                            950: '#4C0519',
                        },
                    },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .slide-img {
            transition: opacity 1.2s ease-in-out, transform 8s ease-out;
            filter: grayscale(0.12) saturate(0.82) brightness(0.96);
        }
        .slide-active {
            opacity: 1;
            transform: scale(1.06);
        }
        .slide-inactive {
            opacity: 0;
            transform: scale(1);
        }
        @keyframes ambientDrift {
            from { transform: translate3d(-1.5%, 0, 0) scale(1); }
            to { transform: translate3d(1.5%, -2%, 0) scale(1.08); }
        }
        .login-ambient-glow {
            position: fixed;
            inset: -8%;
            z-index: 1;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 18% 28%, rgba(56, 189, 248, 0.13), transparent 38%),
                radial-gradient(ellipse at 78% 72%, rgba(147, 197, 253, 0.14), transparent 42%);
            animation: ambientDrift 28s ease-in-out infinite alternate;
        }
        @media (prefers-reduced-motion: reduce) {
            .login-ambient-glow {
                animation: none;
            }
        }
    </style>
</head>
<body class="h-full min-h-screen bg-[#F8FAFC] relative overflow-x-hidden flex flex-col justify-between selection:bg-brand-200 selection:text-brand-900">

    <!-- FULL-SCREEN BACKGROUND SLIDESHOW -->
    <div id="login-slideshow" class="fixed inset-0 z-0 overflow-hidden bg-[#F8FAFC]">
        @php
            $slides = [
                [
                    'src' => 'https://images.unsplash.com/photo-1570710891163-6d3b5c47248b?auto=format&fit=crop&w=1920&q=80',
                    'fallback' => asset('images/cargopharma-login.jpg'),
                    'label' => 'Pengiriman Kargo Udara (Air Freight)'
                ],
                [
                    'src' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1920&q=80',
                    'fallback' => asset('images/cargopharma-banner.jpg'),
                    'label' => 'Pengiriman Kargo Darat (Land Trucking)'
                ],
                [
                    'src' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1920&q=80',
                    'fallback' => asset('images/cargopharma-login.jpg'),
                    'label' => 'Armada Pesawat Kargo Ekspres'
                ],
                [
                    'src' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1920&q=80',
                    'fallback' => asset('images/cargopharma-banner.jpg'),
                    'label' => 'Distribusi Darat & Gudang Logistik'
                ],
            ];
        @endphp

        @foreach($slides as $idx => $slide)
            <img
                src="{{ $slide['src'] }}"
                onerror="this.onerror=null;this.src='{{ $slide['fallback'] }}';"
                alt="{{ $slide['label'] }}"
                data-slide="{{ $idx }}"
                class="slide-img absolute inset-0 w-full h-full object-cover object-center {{ $idx === 0 ? 'slide-active' : 'slide-inactive' }}"
            >
        @endforeach

        <div class="absolute inset-0 bg-[#38BDF8]/10"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-white/25 via-white/55 to-white/75"></div>
    </div>
    <div class="login-ambient-glow" aria-hidden="true"></div>

    <!-- TOP BAR -->
    <header class="relative z-10 w-full max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/cargopharma-route-mark.png') }}" alt="" class="w-14 h-10 object-contain shrink-0">
            <div>
                <span class="font-extrabold italic text-[#0D4F4A] text-lg tracking-tight">CargoPharma</span>
                <span class="block text-[10px] text-[#0D4F4A] font-mono font-semibold uppercase tracking-wider">Logistik Farmasi Multimoda</span>
            </div>
        </div>

        <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/90 border border-brand-200 text-xs text-stone-700">
            <span class="w-2 h-2 rounded-full bg-brand-600 animate-pulse"></span>
            <span id="slide-caption" class="font-medium">{{ $slides[0]['label'] }}</span>
        </div>
    </header>

    <!-- CENTERED LOGIN CARD -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl shadow-slate-900/10 border border-brand-200 p-7 sm:p-9 text-stone-900">
            <div class="text-center mb-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-50 text-brand-700 border border-brand-200 text-[11px] font-bold uppercase tracking-wider mb-3">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i> Portal Logistik Udara &amp; Darat
                </span>
                <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight">Masuk ke Akun Anda</h1>
                <p class="text-xs text-stone-600 mt-1">Kelola pengiriman dan pantau suhu barang medis.</p>
            </div>

            @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-300 text-xs flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-400"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-stone-700 mb-1.5">Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-brand-600 absolute left-3.5 top-3"></i>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@cargopharma.com" required autofocus
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-xs placeholder-stone-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-brand-600 absolute left-3.5 top-3"></i>
                        <input type="password" id="password-field" name="password" placeholder="••••••••" required
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-xs placeholder-stone-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3.5 top-3 text-stone-500 hover:text-brand-700 focus:outline-none" title="Lihat/Sembunyikan">
                            <i id="eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs text-stone-700 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-stone-300 bg-white text-brand-600 focus:ring-brand-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-lg shadow-sky-900/15 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk ke Dashboard</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            @if(app()->environment('local'))
            <div class="mt-5 pt-4 border-t border-stone-200 text-center space-y-2.5">
                <span class="text-[10px] text-stone-500 block font-bold uppercase tracking-wider font-mono">Akses Cepat (Demo):</span>
                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('login.quick', 'admin') }}" class="px-2.5 py-2 rounded-lg bg-white hover:bg-brand-50 text-stone-700 hover:text-brand-800 font-semibold text-xs transition-colors border border-stone-200 hover:border-brand-300 flex items-center justify-center gap-1.5">
                        <i data-lucide="shield" class="w-3.5 h-3.5 text-brand-600"></i>
                        <span>Admin</span>
                    </a>
                    <a href="{{ route('login.quick', 'operator') }}" class="px-2.5 py-2 rounded-lg bg-white hover:bg-brand-50 text-stone-700 hover:text-brand-800 font-semibold text-xs transition-colors border border-stone-200 hover:border-brand-300 flex items-center justify-center gap-1.5">
                        <i data-lucide="activity" class="w-3.5 h-3.5 text-brand-600"></i>
                        <span>Operator</span>
                    </a>
                    <a href="{{ route('login.quick', 'customer') }}" class="px-2.5 py-2 rounded-lg bg-white hover:bg-brand-50 text-stone-700 hover:text-brand-800 font-semibold text-xs transition-colors border border-stone-200 hover:border-brand-300 flex items-center justify-center gap-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-brand-600"></i>
                        <span>Customer</span>
                    </a>
                </div>
            </div>
            @endif
        </div>
    </main>

    <!-- BOTTOM BAR & SLIDESHOW DOTS -->
    <footer class="relative z-10 w-full max-w-7xl mx-auto px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-600">
        <p>&copy; {{ date('Y') }} CargoPharma.</p>

        <div class="flex items-center gap-2" id="slide-dots">
            @foreach($slides as $idx => $slide)
                <button type="button" onclick="goToSlide({{ $idx }})" aria-label="Slide {{ $idx + 1 }}"
                        class="h-2 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-brand-500' : 'w-2 bg-white/40 hover:bg-white/70' }}">
                </button>
            @endforeach
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function togglePasswordVisibility() {
            const field = document.getElementById('password-field');
            const icon = document.getElementById('eye-icon');
            if (field.type === 'password') {
                field.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                field.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        const slides = document.querySelectorAll('#login-slideshow img[data-slide]');
        const dots = document.querySelectorAll('#slide-dots button');
        const captionEl = document.getElementById('slide-caption');
        const captions = @json(array_column($slides, 'label'));
        let currentSlide = 0;
        let slideTimer;

        function goToSlide(index) {
            slides[currentSlide].classList.remove('slide-active');
            slides[currentSlide].classList.add('slide-inactive');
            dots[currentSlide].classList.remove('w-6', 'bg-brand-500');
            dots[currentSlide].classList.add('w-2', 'bg-white/40');

            currentSlide = (index + slides.length) % slides.length;

            slides[currentSlide].classList.remove('slide-inactive');
            slides[currentSlide].classList.add('slide-active');
            dots[currentSlide].classList.remove('w-2', 'bg-white/40');
            dots[currentSlide].classList.add('w-6', 'bg-brand-500');

            if (captionEl && captions[currentSlide]) {
                captionEl.textContent = captions[currentSlide];
            }

            resetTimer();
        }

        function resetTimer() {
            clearInterval(slideTimer);
            slideTimer = setInterval(() => goToSlide(currentSlide + 1), 4500);
        }

        resetTimer();
    </script>
</body>
</html>
