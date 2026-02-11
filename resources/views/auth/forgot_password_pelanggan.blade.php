<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Lupa Password - Volty</title>
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="mb-6">
            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
        </div>

        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-lg border border-gray-200">
            <div class="mb-4 text-sm text-gray-600">
                {{ __('Lupa password? Jangan khawatir. Masukkan Nomor Kontrol Anda dan kami akan membantu Anda meresetnya melalui petugas.') }}
            </div>

            <form method="POST" action="#">
                @csrf
                <div>
                    <label for="no_kontrol" class="block font-medium text-sm text-gray-700">Nomor Kontrol</label>
                    <input id="no_kontrol" type="text" name="no_kontrol" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required autofocus>
                </div>

                <div class="flex items-center justify-end mt-6 pt-4 border-t border-gray-100">
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('pelanggan.login') }}">
                        {{ __('Kembali ke Login') }}
                    </a>

                    <button type="submit" class="ms-3 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                        {{ __('Kirim Link Reset') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>