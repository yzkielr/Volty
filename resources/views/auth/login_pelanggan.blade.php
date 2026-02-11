<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        
        <div class="mb-6">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </div>

        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-lg border border-gray-200">
            
            <div class="mb-6 text-center">
                <h2 class="text-lg font-bold text-gray-800 uppercase tracking-tight">Login Pelanggan</h2>
                <div class="h-1 w-10 bg-indigo-500 mx-auto mt-1 rounded-full"></div>
            </div>

            @if (session('error'))
                <div class="mb-4 font-medium text-sm text-red-600 bg-red-50 p-3 rounded-md border border-red-200 text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('pelanggan.login.post') }}">
                @csrf

                <div>
                    <label for="no_kontrol" class="block font-medium text-sm text-gray-700">Nomor Kontrol</label>
                    <input id="no_kontrol" type="text" name="no_kontrol" value="{{ old('no_kontrol') }}" required autofocus
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <x-input-error :messages="$errors->get('no_kontrol')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4 flex flex-col space-y-2">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600 italic">Ingat saya</span>
                    </label>

                    @if (Route::has('pelanggan.password.request'))
                        <div class="flex justify-start">
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('pelanggan.password.request') }}">
                                {{ __('Lupa password?') }}
                            </a>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-100">
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none" href="{{ url('/') }}">
                        {{ __('Kembali') }}
                    </a>

                    <button type="submit" class="ms-3 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                        {{ __('Log in Pelanggan') }}
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-6 text-xs text-gray-400 font-medium uppercase tracking-widest">Sistem Kelistrikan Volty</p>
    </div>
</body>
</html>