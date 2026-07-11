<div
    x-data="{
        timerInterval: null,
        startTimer() {
            clearInterval(this.timerInterval);
            this.timerInterval = setInterval(() => {
                $wire.decrementTimer();
            }, 1000);
        }
    }"
    x-init="startTimer()"
    @otp-resent.window="startTimer()"
    class="min-h-[calc(100vh-68px)] flex flex-col items-center justify-center pt-36 pb-12 px-4 sm:px-6 lg:px-8 bg-gray-100"
>

    {{-- ════════════════════════════════════════════
         LOGO + HEADING (WIREFRAME, sama untuk step 1 & 2)
    ════════════════════════════════════════════ --}}
    @if ($step !== 3)
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" wire:navigate aria-label="SILABU" class="inline-block mb-5">
            <div class="h-9 w-28 bg-gray-300 rounded mx-auto flex items-center justify-center">
                <span class="text-[10px] text-gray-500 font-semibold">LOGO</span>
            </div>
        </a>
        <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded mx-auto mb-2"></div>
        <div class="h-3 w-72 bg-gray-200 rounded mx-auto"></div>
    </div>

    {{-- ── Stepper (WIREFRAME) ── --}}
    <div class="flex items-center gap-3 mb-8">
        <div class="flex items-center gap-2.5">
            @if ($step > 1)
                <span class="w-8 h-8 rounded-full bg-gray-400 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M3 8l3.5 3.5L13 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            @else
                <span class="w-8 h-8 rounded-full bg-gray-300 text-white text-sm font-bold flex items-center justify-center shrink-0">1</span>
            @endif
            <div class="h-3 w-20 bg-gray-200 rounded hidden sm:block"></div>
        </div>
        <div class="w-12 sm:w-16 h-px bg-gray-200"></div>
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-full {{ $step === 2 ? 'bg-gray-300 text-white' : 'bg-gray-100 text-gray-400' }} text-sm font-bold flex items-center justify-center shrink-0">2</span>
            <div class="h-3 w-20 bg-gray-200 rounded hidden sm:block"></div>
        </div>
    </div>
    @endif

    {{-- ════════════════════════════════════════════
        STEP 1 — VERIFIKASI NIK (+ Nama manual) — WIREFRAME
    ════════════════════════════════════════════ --}}
    @if ($step === 1)
    <div class="bg-white p-7 sm:p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="h-5 w-48 bg-gray-300 rounded mb-2"></div>
        <div class="h-3 w-full bg-gray-200 rounded mb-1.5"></div>
        <div class="h-3 w-2/3 bg-gray-200 rounded mb-6"></div>

        <form wire:submit="verifyNik" class="space-y-5">

            {{-- NIK --}}
            <div>
                <label for="nik" class="block text-sm font-medium text-gray-900 mb-2">
                    Nomor Induk Kependudukan (NIK) <span class="text-gray-400">*</span>
                </label>
                <input
                    type="text" id="nik" wire:model="nik"
                    placeholder="Masukkan 16 digit NIK"
                    inputmode="numeric" maxlength="16"
                    autofocus
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                        text-gray-900 placeholder-gray-400 tracking-wide
                        focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                        outline-none transition-all duration-150"
                >
                <p class="mt-1.5 text-xs text-gray-400">Satu NIK hanya dapat didaftarkan untuk satu akun aktif</p>
                @error('nik') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            {{-- Nama Lengkap — INPUT MANUAL --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-900 mb-2">
                    Nama Lengkap (sesuai KTP) <span class="text-gray-400">*</span>
                </label>
                <input
                    type="text" id="name" wire:model="name"
                    placeholder="Masukkan nama lengkap sesuai KTP"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                        text-gray-900 placeholder-gray-400
                        focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                        outline-none transition-all duration-150"
                >
                @error('name') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            {{-- Tanggal Lahir --}}
            <div>
                <label for="birth_date" class="block text-sm font-medium text-gray-900 mb-2">
                    Tanggal Lahir <span class="text-gray-400">*</span>
                </label>
                <input
                    type="date" id="birth_date" wire:model="birth_date"
                    max="{{ now()->subYears(17)->format('Y-m-d') }}"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                        text-gray-900
                        focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                        outline-none transition-all duration-150"
                >
                <p class="mt-1.5 text-xs text-gray-400">Harus sesuai dengan kode tanggal lahir pada NIK</p>
                @error('birth_date') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="verifyNik"
                class="w-full flex items-center justify-center gap-2 bg-gray-300 hover:bg-gray-400
                    disabled:opacity-60 text-white py-3 rounded-lg font-semibold text-sm
                    transition-all duration-150 active:scale-[.98] shadow-sm"
            >
                <span wire:loading.remove wire:target="verifyNik" class="flex items-center gap-2">
                    [ Lanjutkan ]
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M3.5 8h9M9 4.5L12.5 8 9 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span wire:loading wire:target="verifyNik" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Memvalidasi...
                </span>
            </button>
        </form>
    </div>

    <div class="mt-8 flex items-center justify-center gap-2">
        <div class="h-3 w-28 bg-gray-200 rounded"></div>
        <div class="h-3 w-20 bg-gray-300 rounded"></div>
    </div>
    @endif


    {{-- ════════════════════════════════════════════
        STEP 2 — DATA LENGKAP (+ Gender radio button) — WIREFRAME
    ════════════════════════════════════════════ --}}
    @if ($step === 2)
    <div class="bg-white p-7 sm:p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">
        <div class="h-5 w-44 bg-gray-300 rounded mb-2"></div>
        <div class="h-3 w-full bg-gray-200 rounded mb-1.5"></div>
        <div class="h-3 w-2/3 bg-gray-200 rounded mb-6"></div>

        <form wire:submit="completeRegistration" class="space-y-5" x-data="{ showPw: false, showPwConfirm: false }">

            {{-- Nama (read-only) --}}
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2">Nama Lengkap</label>
                <input
                    type="text" value="{{ $name }}" readonly
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-200
                        text-gray-500 cursor-not-allowed outline-none"
                >
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-900 mb-2">
                    Email <span class="text-gray-400">*</span>
                </label>
                <input
                    type="email" id="email" wire:model="email"
                    placeholder="nama@email.com"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                        text-gray-900 placeholder-gray-400
                        focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                        outline-none transition-all duration-150"
                >
                @error('email') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            {{-- Jenis Kelamin — RADIO BUTTON --}}
            <div>
                <label class="block text-sm font-medium text-gray-900 mb-2.5">
                    Jenis Kelamin <span class="text-gray-400">*</span>
                </label>

                @if ($genderHint)
                <div class="h-3 w-full bg-gray-200 rounded mb-2.5"></div>
                @endif

                <div class="grid grid-cols-2 gap-3">

                    {{-- Laki-laki --}}
                    <label
                        for="gender_male"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-lg border cursor-pointer
                            transition-all duration-150 border-gray-300 bg-gray-100 hover:border-gray-400"
                    >
                        <input
                            type="radio" id="gender_male" name="gender" value="male"
                            wire:model="gender"
                            class="w-4 h-4 text-gray-400 border-gray-300 focus:ring-gray-400 accent-gray-400"
                        >
                        <span class="text-sm font-medium text-gray-700">
                            Laki-laki
                        </span>
                    </label>

                    {{-- Perempuan --}}
                    <label
                        for="gender_female"
                        class="flex items-center gap-2.5 px-4 py-3 rounded-lg border cursor-pointer
                            transition-all duration-150 border-gray-300 bg-gray-100 hover:border-gray-400"
                    >
                        <input
                            type="radio" id="gender_female" name="gender" value="female"
                            wire:model="gender"
                            class="w-4 h-4 text-gray-400 border-gray-300 focus:ring-gray-400 accent-gray-400"
                        >
                        <span class="text-sm font-medium text-gray-700">
                            Perempuan
                        </span>
                    </label>

                </div>
                @error('gender') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            {{-- Nomor WhatsApp --}}
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-900 mb-2">
                    Nomor WhatsApp Aktif <span class="text-gray-400">*</span>
                </label>
                <input
                    type="tel" id="phone" wire:model="phone"
                    placeholder="08123456789"
                    inputmode="numeric"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-100
                        text-gray-900 placeholder-gray-400
                        focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                        outline-none transition-all duration-150"
                >
                <p class="mt-1.5 text-xs text-gray-400">Nomor ini akan digunakan untuk verifikasi OTP dan notifikasi laporan</p>
                @error('phone') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
            </div>

            {{-- Password + Konfirmasi --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-900 mb-2">
                        Password <span class="text-gray-400">*</span>
                    </label>
                    <div class="relative">
                        <input
                            :type="showPw ? 'text' : 'password'"
                            id="password" wire:model="password"
                            placeholder="Minimal 8 karakter"
                            class="w-full px-4 py-3 pr-11 rounded-lg border border-gray-300 bg-gray-100
                                text-gray-900 placeholder-gray-400
                                focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                                outline-none transition-all duration-150"
                        >
                        <button type="button" @click="showPw = !showPw"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password') <p class="mt-1.5 text-xs text-gray-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-900 mb-2">
                        Konfirmasi Password <span class="text-gray-400">*</span>
                    </label>
                    <div class="relative">
                        <input
                            :type="showPwConfirm ? 'text' : 'password'"
                            id="password_confirmation" wire:model="password_confirmation"
                            placeholder="Ulangi password"
                            class="w-full px-4 py-3 pr-11 rounded-lg border border-gray-300 bg-gray-100
                                text-gray-900 placeholder-gray-400
                                focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                                outline-none transition-all duration-150"
                        >
                        <button type="button" @click="showPwConfirm = !showPwConfirm"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

            {{-- Persetujuan (WIREFRAME) --}}
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input
                    type="checkbox" wire:model="agree"
                    class="mt-0.5 h-4 w-4 rounded border-gray-300 text-gray-400
                        focus:ring-gray-400 accent-gray-400 shrink-0"
                >
                <div class="flex flex-col gap-1 flex-1">
                    <div class="h-2.5 w-full bg-gray-200 rounded"></div>
                    <div class="h-2.5 w-2/3 bg-gray-200 rounded"></div>
                </div>
            </label>
            @error('agree') <p class="text-xs text-gray-400">{{ $message }}</p> @enderror

            <div class="flex gap-3">
                <button
                    type="button" wire:click="backToStep1"
                    class="px-5 py-3 rounded-lg border border-gray-300 bg-gray-50 text-gray-500 text-sm font-semibold
                        hover:bg-gray-100 transition-colors duration-150"
                >
                    [ Kembali ]
                </button>
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="completeRegistration"
                    class="flex-1 flex items-center justify-center gap-2 bg-gray-300 hover:bg-gray-400
                        disabled:opacity-60 text-white py-3 rounded-lg font-semibold text-sm
                        transition-all duration-150 active:scale-[.98] shadow-sm"
                >
                    <span wire:loading.remove wire:target="completeRegistration" class="flex items-center gap-2">
                        [ Daftar Sekarang ]
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 16 16" aria-hidden="true">
                            <path d="M3.5 8h9M9 4.5L12.5 8 9 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span wire:loading wire:target="completeRegistration" class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Mendaftarkan...
                    </span>
                </button>
            </div>
        </form>
    </div>

    <div class="mt-8 flex items-center justify-center gap-2">
        <div class="h-3 w-28 bg-gray-200 rounded"></div>
        <div class="h-3 w-20 bg-gray-300 rounded"></div>
    </div>
    @endif

    {{-- ════════════════════════════════════════════
         STEP 3 — VERIFIKASI OTP — WIREFRAME
    ════════════════════════════════════════════ --}}
    @if ($step === 3)

    <div class="text-center mb-8">
        <div class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center mx-auto mb-5">
            <svg class="w-9 h-9 text-gray-400" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"
                      stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="h-7 sm:h-8 w-56 bg-gray-300 rounded mx-auto mb-2"></div>
        <div class="h-3 w-64 bg-gray-200 rounded mx-auto mb-1"></div>
        <div class="h-3 w-32 bg-gray-300 rounded mx-auto"></div>

        @if ($whatsappWarning)
            <div class="mt-4 w-full max-w-md px-4 py-3 rounded-lg bg-gray-100 border border-gray-300 text-left">
                <div class="h-3 w-full bg-gray-200 rounded mb-1.5"></div>
                <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
            </div>
        @endif
    </div>

    <div class="bg-white p-7 sm:p-8 rounded-2xl shadow-sm border border-gray-200 w-full max-w-md">

        @error('otp')
        <div class="mb-5 px-4 py-3 rounded-lg bg-gray-100 border border-gray-300 text-sm text-gray-400 text-center">
            {{ $message }}
        </div>
        @enderror

        <label class="block text-sm font-medium text-gray-900 text-center mb-4">
            Masukkan Kode OTP (6 Digit)
        </label>

        {{-- 6-digit boxes — pakai Alpine untuk auto-focus, Livewire untuk submit --}}
        <div
            class="flex justify-center gap-2 sm:gap-2.5 mb-5"
            x-data="{
                focusNext(i) {
                    const el = this.$refs[`digit${i+1}`];
                    if (el) el.focus();
                },
                focusPrev(i, e) {
                    if (e.key === 'Backspace' && !e.target.value && i > 0) {
                        this.$refs[`digit${i-1}`].focus();
                    }
                },
                handlePaste(e) {
                    const paste = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                    paste.split('').forEach((d, idx) => {
                        $wire.set(`otpDigits.${idx}`, d, false);
                    });
                    $wire.$refresh();
                    if (paste.length === 6) this.$refs.digit5.focus();
                }
            }"
            @paste.prevent="handlePaste"
        >
            @for ($i = 0; $i < 6; $i++)
            <input
                type="text"
                x-ref="digit{{ $i }}"
                wire:model.live="otpDigits.{{ $i }}"
                @input="if ($event.target.value) focusNext({{ $i }})"
                @keydown="focusPrev({{ $i }}, $event)"
                maxlength="1"
                inputmode="numeric"
                autocomplete="one-time-code"
                class="w-11 h-12 sm:w-12 sm:h-14 text-center text-lg font-bold
                       rounded-lg border border-gray-300 bg-gray-100 text-gray-900
                       focus:bg-white focus:ring-2 focus:ring-gray-400 focus:border-gray-400
                       outline-none transition-all duration-150"
                @if($i === 0) autofocus @endif
            >
            @endfor
        </div>

        {{-- Timer --}}
        <div class="flex items-center justify-center gap-1.5 mb-5">
            <div class="h-3 w-40 bg-gray-200 rounded"></div>
            <div class="h-3 w-10 bg-gray-300 rounded"></div>
        </div>

        <button
            type="button"
            wire:click="verifyOtp"
            wire:loading.attr="disabled"
            wire:target="verifyOtp"
            class="w-full flex items-center justify-center gap-2 bg-gray-300 hover:bg-gray-400
                   disabled:opacity-60 text-white py-3 rounded-lg
                   font-semibold text-sm transition-all duration-150 active:scale-[.98] shadow-sm"
        >
            <span wire:loading.remove wire:target="verifyOtp" class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M5 13l4 4L19 7"/>
                </svg>
                [ Verifikasi ]
            </span>
            <span wire:loading wire:target="verifyOtp" class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Memverifikasi...
            </span>
        </button>

        <div class="text-center mt-5">
            <div class="h-3 w-40 bg-gray-200 rounded mx-auto mb-2"></div>
            @if ($otpExpiresInSeconds > 0)
                <div class="h-3 w-32 bg-gray-300 rounded mx-auto"></div>
            @else
                <button
                    type="button" wire:click="resendOtp"
                    class="text-sm font-semibold text-gray-500 hover:text-gray-700 hover:underline transition-colors"
                >
                    [ Kirim ulang kode ]
                </button>
            @endif
        </div>
    </div>

    <div class="mt-6 w-full max-w-md px-4 py-3.5 rounded-xl bg-gray-100 border border-gray-300">
        <div class="h-3 w-full bg-gray-200 rounded mb-1.5"></div>
        <div class="h-3 w-2/3 bg-gray-200 rounded"></div>
    </div>

    <button wire:click="backToStep2" class="mt-6 text-sm text-gray-400 hover:text-gray-600 transition-colors">
        [ Kembali ke pendaftaran ]
    </button>

    @endif

</div>

{{--
    JS polling untuk decrement timer setiap 1 detik.
    Pakai wire:poll agar tidak butuh Alpine setInterval manual untuk Livewire call.
--}}
@if ($step === 3 && $otpExpiresInSeconds > 0)
<div wire:poll.1000ms="decrementTimer" class="hidden"></div>
@endif