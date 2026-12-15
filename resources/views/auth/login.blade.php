<x-guest-layout>
    <div class="min-h-screen bg-[#F4F8FC] flex flex-col justify-center items-center px-4 py-10">
        <div class="w-full max-w-md">
            <!-- Header Brand -->
            <div class="text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-left">
                    <div class="w-11 h-11 rounded-xl bg-[#00336C] text-white flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-lg font-bold text-[#00336C] leading-tight">
                            RUANG RAPAT
                        </div>
                        <div class="text-xs text-slate-500">
                            Panel Administrator
                        </div>
                    </div>
                </a>
            </div>

            <!-- Kartu Form Login -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="mb-6">
                    <h1 class="text-xl font-semibold text-[#00336C]">
                        Login Administrator
                    </h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Masuk untuk mengelola ruangan, divisi, dan memantau pesan booking masuk
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-xs text-[#00336C] bg-[#EBF5FF] border border-[#0093DD]/30 rounded-lg px-3 py-2" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#00336C] mb-1.5">
                            Email
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="nama@perusahaan.com"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0093DD] focus:outline-none focus:ring-2 focus:ring-[#0093DD]/20 transition" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#00336C] mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-10 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#0093DD] focus:outline-none focus:ring-2 focus:ring-[#0093DD]/20 transition" />

                            <button type="button"
                                    id="toggle-password"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                    onclick="togglePasswordVisibility()"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-[#00336C] focus:outline-none cursor-pointer transition">
                                <!-- Ikon Mata Terbuka -->
                                <svg id="icon-eye-open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>

                                <!-- Ikon Mata Tertutup (Coret) -->
                                <svg id="icon-eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded border-slate-300 text-[#00336C] shadow-sm focus:ring-[#0093DD]">
                            <span class="text-xs text-slate-600">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs font-medium text-[#0093DD] hover:text-[#00336C] transition">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-2 space-y-2">
                        <button type="submit"
                                class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-lg bg-[#00336C] text-white text-sm font-semibold hover:bg-[#002652] focus:outline-none focus:ring-2 focus:ring-[#0093DD]/40 transition cursor-pointer">
                            Masuk sebagai Admin
                        </button>
                        <a href="{{ route('booking.form') }}"
                           class="w-full inline-flex justify-center items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-xs font-medium hover:bg-slate-50 transition">
                            ← Kembali ke Formulir Booking
                        </a>
                    </div>
                </form>
            </div>

            <!-- Footer Kecil -->
            <p class="text-center text-[11px] text-slate-400 mt-6">
                © {{ date('Y') }} Portal Pemesanan Ruang Rapat
            </p>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('icon-eye-open');
            const eyeClosed = document.getElementById('icon-eye-closed');

            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);

            toggleButton.setAttribute('aria-pressed', String(isHidden));
            toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        }
    </script>
</x-guest-layout>