<x-guest-layout>

<div class="w-full max-w-sm p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg">

    <!-- LOGO -->
    <div class="text-center mb-5">
        <div class="text-4xl mb-2">♻️</div>
        <h2 class="text-xl font-bold">
            <span class="text-blue-600">BANK</span>
            <span class="text-red-500">SAMPAH</span>
        </h2>
        <p class="text-gray-500 text-xs mt-1">
            Silakan login ke akun Anda
        </p>
    </div>

    <!-- ✅ NOTIF SUKSES REGISTER -->
    @if(session('success'))
        <div class="mb-3 p-2 text-xs bg-green-100 border border-green-300 text-green-700 rounded">
            ✔ {{ session('success') }}
        </div>
    @endif

    <!-- ❌ ERROR LOGIN -->
    @if ($errors->any())
        <div class="mb-3 p-2 text-xs bg-red-100 border border-red-300 text-red-600 rounded">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- EMAIL -->
        <div class="mb-3">
            <label class="text-sm">Email</label>
            <div class="flex items-center border rounded-md px-2 mt-1 focus-within:ring-1 focus-within:ring-blue-400 dark:bg-gray-700">
                <span class="text-gray-400 mr-2">📧</span>
                <input type="email" name="email" required autofocus
                    class="w-full py-1.5 text-sm outline-none bg-transparent">
            </div>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <label class="text-sm">Password</label>
            <div class="flex items-center border rounded-md px-2 mt-1 focus-within:ring-1 focus-within:ring-blue-400 dark:bg-gray-700">
                <span class="text-gray-400 mr-2">🔒</span>
                <input type="password" name="password" required
                    class="w-full py-1.5 text-sm outline-none bg-transparent">
            </div>
        </div>

        <!-- REMEMBER + LUPA -->
        <div class="flex items-center justify-between mb-3 text-xs">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="mr-1">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-blue-500 hover:underline">
                Lupa password?
            </a>
            @endif
        </div>

        <!-- BUTTON -->
        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-1.5 text-sm rounded-md transition shadow">
            Login
        </button>
    </form>

    <!-- REGISTER -->
    <p class="mt-4 text-xs text-center text-gray-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-green-600 hover:underline font-semibold">
            Daftar disini
        </a>
    </p>

</div>

</x-guest-layout>