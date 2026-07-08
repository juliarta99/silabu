@extends('layouts.app')

@section('title', 'Masuk ke SILABU')

@section('content')
<div class="min-h-[calc(100vh-68px)] flex flex-col items-center justify-center py-36 px-4 sm:px-6 lg:px-8 bg-gray-10">

    {{-- ── Logo + Heading ── --}}
    <div class="text-center mb-8">
        <a href="{{ route('home') }}" aria-label="SILABU" class="inline-block mb-5">
            <svg class="h-9 w-auto mx-auto" viewBox="0 0 159 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M110.789 5.058C114.762 5.04224 119.042 4.84278 122.958 5.36171C130.426 6.3511 132.911 15.3971 126.403 19.6547C130.617 21.7022 132.126 24.913 131.135 29.6664C130.703 31.7311 129.192 33.1447 127.416 34.181C123.599 35.9785 118.265 35.6057 114.058 35.6019L104.983 35.5883C104.851 25.6643 104.89 15.0058 105 5.07851L110.789 5.058ZM122.348 22.2611C118.539 21.8234 114.035 22.0416 110.172 22.057L110.157 31.3666C113.751 31.3576 122.401 31.9664 125.009 29.9945C127.577 27.0955 126.084 22.6907 122.348 22.2611ZM123.926 10.8324C121.254 8.51063 113.578 9.2859 110.181 9.31874C110.147 12.1925 110.138 15.0669 110.155 17.9408C113.808 17.9554 120.692 18.6082 123.601 16.683C125.166 15.104 125.543 12.2374 123.926 10.8324Z" fill="#6B3686"/>
                <path d="M87.4287 5.07031C88.9971 8.21248 90.6344 12.0777 92.085 15.3105C95.0923 22.0818 98.1441 28.8339 101.238 35.5664C99.4653 35.6322 97.4699 35.5896 95.6807 35.5898C94.5997 33.1434 93.546 30.685 92.5195 28.2148L86.9414 28.2041C83.61 28.1829 80.2767 28.1941 76.9453 28.2383C76.3253 30.1539 74.7542 33.6362 73.9375 35.5801C72.1539 35.5958 70.3694 35.5926 68.5859 35.5693C71.5444 28.5138 74.8996 21.2859 78.0283 14.2871L80.7881 8.12207C81.1798 7.24799 81.6139 6.21782 82.0674 5.37695C82.2367 5.06431 82.3107 5.11946 82.6611 5.05469L87.4287 5.07031ZM84.6787 10.3848C82.9144 14.7083 80.7892 19.9045 78.8408 24.1279L85.3428 24.1348L90.6523 24.1221C90.1002 22.7094 85.1118 10.7386 84.6787 10.3848Z" fill="#6B3686"/>
                <path d="M137.198 5.39526H140.795V27.2339C140.795 32.7578 156.146 32.4366 156.146 27.2339V5.39526H160V28.9039C160 37.1897 137.198 37.7036 137.198 28.9039V5.39526Z" fill="#6B3686"/>
                <path d="M10.9721 5.21055C15.0838 4.61689 19.6259 5.86608 23.1432 8.03102C22.5318 9.40569 22.083 10.755 21.4133 12.1661C17.667 9.78934 11.0337 7.85562 7.15094 11.2851C6.5991 11.7724 5.97966 12.9017 6.07893 13.6513C6.90043 19.8585 18.8054 17.7247 22.2988 22.3699C23.6536 23.8116 24.3673 25.5528 24.2926 27.6261C24.0254 35.0392 17.0172 36.6593 11.1277 36.514C6.58143 35.9678 3.63151 35.3385 0 32.34C0.682031 31.0071 1.33446 29.6593 1.95699 28.2976C5.72885 31.1317 9.26861 32.561 14.0707 32.022C16.5955 31.7386 19.4861 30.4463 19.0674 27.4587C18.5259 23.5937 12.1917 23.3369 9.2446 22.3286C7.28452 21.658 5.46715 21.2535 3.77908 19.9543C0.358762 17.5057 0.103239 12.2444 2.67555 9.07005C4.8265 6.41571 7.70396 5.62292 10.9721 5.21055Z" fill="#6B3686"/>
                <path d="M30.8213 29.1439C32.4025 27.364 32.5156 26.3646 32.9392 24.0956C33.0406 23.5529 33.4939 22.8133 33.5984 22.2397C33.912 20.8207 33.1014 19.4661 33.1244 18.0364C33.1459 16.693 33.9397 15.9047 34.152 14.654C34.2683 13.5942 33.4937 12.4845 33.5099 11.3541C33.469 10.2135 34.3273 9.34201 34.4862 8.26296C34.6231 7.33339 34.4772 6.23727 34.4417 5.28495C34.3928 3.97102 34.7235 2.82121 35.0561 1.569C35.1861 1.07972 35.3005 0.467759 35.5115 0.0254827L35.6018 0C36.0112 0.681711 35.7857 2.77768 35.8257 3.61139C35.9332 5.84655 37.4521 7.68786 36.7233 9.9937C36.6657 10.1756 36.4706 10.9953 36.4723 11.1668C36.4845 12.4307 37.36 13.1 37.4597 14.4734C37.5571 15.8156 36.7273 16.8991 36.6881 17.998C36.6505 19.0479 37.5224 20.1663 37.6389 21.496C37.7722 23.0192 36.713 24.7044 37.3234 25.8715C37.7786 26.7418 39.3539 27.1781 39.0235 28.4994C39.0177 28.5225 39.0117 28.5455 39.0055 28.5685C38.6069 28.5868 38.5379 28.0516 37.9491 28.286C37.6573 28.7926 38.1249 28.9561 37.8372 29.1324C37.1829 29.178 36.4948 29.1562 35.8371 29.1483C35.4236 27.7468 35.1394 26.4513 35.4208 24.9755C35.6426 23.8125 36.0139 22.6465 35.9394 21.451C35.8593 20.1656 35.1306 19.0524 35.2462 17.7348C35.337 16.7005 36.0206 15.8796 36.0501 14.8463C35.7081 11.5851 34.4319 12.7184 35.7381 9.08658C35.7016 8.9007 35.6391 8.7789 35.562 8.60629C35.3902 9.58243 34.8732 10.3509 34.806 11.2577C34.7236 12.3693 35.5378 13.4157 35.5403 14.5785C35.5431 15.8731 34.7302 16.6834 34.6037 17.9134C34.4954 18.9671 35.0341 20.0142 35.2053 21.0156C35.4146 22.2405 34.9109 23.595 34.6625 24.7732C34.3867 26.0814 34.5457 27.8788 34.9997 29.1432L30.8213 29.1439Z" fill="#6B3686"/>
                <path d="M30.0363 29.7614L39.0011 29.7495C39.1684 30.1436 39.4583 30.6575 39.6632 31.0467C38.539 30.9982 37.3759 30.9637 36.2577 30.8664C36.2922 31.1194 36.3061 31.2846 36.3998 31.5276C37.582 32.1082 38.1005 32.888 37.1106 33.9955C37.1088 34.1855 37.1148 34.3755 37.1284 34.5652C37.1794 35.2028 37.4548 36.6518 37.9664 37.1002C38.2055 37.3098 38.6879 37.2228 39.0098 37.1948C39.3408 37.4439 39.807 37.7625 40.063 38.0739C41.0138 39.2307 40.4277 40.5787 39.3455 41.407C38.8943 41.6891 38.3688 41.8347 37.8342 41.8257C37.013 41.8057 36.4415 41.4126 35.9226 40.8753C33.8104 38.8658 33.7527 37.2699 33.6606 34.5674C33.6261 33.5564 32.4818 32.7335 34.1152 31.5687C34.2712 31.4574 34.3693 31.3201 34.3758 31.1252L34.2087 31.0089C32.908 30.8259 29.1773 31.972 27.8755 32.4217C28.2936 31.6484 29.2937 30.2301 30.0363 29.7614Z" fill="#6B3686"/>
                <path d="M45.8702 5.07104L50.9864 5.07163L50.9887 31.1943L66.5844 31.1921L66.5928 35.5832L45.8428 35.5856L45.8702 5.07104Z" fill="#6B3686"/>
            </svg>
        </a>
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Masuk ke SILABU</h2>
        <p class="text-sm text-gray-500">Masuk untuk melacak dan mengelola laporan Anda</p>
    </div>

    {{-- ── Form Card ── --}}
    <div class="bg-white p-7 sm:p-8 rounded-2xl shadow-sm border border-gray-100 w-full max-w-md">

        {{-- Error message --}}
        @if ($errors->any())
        <div class="mb-5 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-sm text-error">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-5" x-data="{ showPassword: false }">
            @csrf

            {{-- Identifier --}}
            <div>
                <label for="identifier" class="block text-sm font-medium text-gray-900 mb-2">
                    NIK
                </label>
                <input
                    type="text" id="identifier" name="identifier"
                    value="{{ old('identifier') }}"
                    placeholder="Masukkan NIK"
                    required autofocus
                    class="w-full px-4 py-3 rounded-lg border border-gray-200 bg-gray-10
                           text-gray-900 placeholder-gray-400
                           focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500
                           outline-none transition-all duration-150"
                >
                @error('identifier')
                    <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-900 mb-2">
                    Password
                </label>
                <div class="relative">
                    <input
                        :type="showPassword ? 'text' : 'password'"
                        id="password" name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-200 bg-gray-10
                               text-gray-900 placeholder-gray-400
                               focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500
                               outline-none transition-all duration-150"
                    >
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400
                               hover:text-gray-600 transition-colors"
                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    >
                        {{-- Eye open --}}
                        <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        {{-- Eye closed --}}
                        <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember + Forgot --}}
            <div class="flex items-center justify-between">
                <label for="remember" class="flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember" name="remember" type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-primary-500
                               focus:ring-primary-500 accent-primary-500"
                    >
                    <span class="text-sm text-gray-500">Ingat saya</span>
                </label>
                <a href="#" class="text-sm font-medium text-primary-500 hover:text-primary-700 hover:underline transition-colors">
                    Lupa password?
                </a>
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full flex items-center justify-center gap-2 bg-primary-500 hover:bg-primary-700
                       text-white py-3 rounded-lg font-semibold text-sm
                       transition-all duration-150 active:scale-[.98] shadow-sm"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Masuk
            </button>

            {{-- Divider --}}
            <div class="relative flex items-center py-1">
                <div class="grow border-t border-gray-100"></div>
                <span class="shrink-0 mx-4 text-xs text-gray-400">atau</span>
                <div class="grow border-t border-gray-100"></div>
            </div>

            {{-- Guest --}}
            <a
                href="{{ route('reports.create') }}"
                class="w-full flex items-center justify-center gap-2 bg-gray-10 border border-gray-200
                       hover:bg-gray-100 hover:border-gray-300 text-gray-700 py-3 rounded-lg
                       font-medium text-sm transition-all duration-150 active:scale-[.98]"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Masuk sebagai Tamu
            </a>
        </form>
    </div>

    {{-- Daftar --}}
    <p class="mt-8 text-center text-sm text-gray-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-primary-500 hover:text-primary-700 hover:underline transition-colors">
            Daftar sekarang
        </a>
    </p>

</div>
@endsection