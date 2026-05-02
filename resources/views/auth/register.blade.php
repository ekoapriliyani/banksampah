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
                Daftar akun baru
            </p>
        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAMA -->
            <div class="mb-3">
                <label class="text-sm">Nama</label>
                <div class="flex items-center border rounded-md px-2 mt-1 focus-within:ring-1 focus-within:ring-blue-400 dark:bg-gray-700">
                    <span class="text-gray-400 mr-2">👤</span>
                    <input type="text" name="name" required
                        class="w-full py-1.5 text-sm outline-none bg-transparent">
                </div>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="text-sm">Email</label>
                <div class="flex items-center border rounded-md px-2 mt-1 focus-within:ring-1 focus-within:ring-blue-400 dark:bg-gray-700">
                    <span class="text-gray-400 mr-2">📧</span>
                    <input type="email" name="email" required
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

            <!-- KONFIRMASI PASSWORD -->
            <div class="mb-3">
                <label class="text-sm">Konfirmasi Password</label>
                <div class="flex items-center border rounded-md px-2 mt-1 focus-within:ring-1 focus-within:ring-blue-400 dark:bg-gray-700">
                    <span class="text-gray-400 mr-2">🔑</span>
                    <input type="password" name="password_confirmation" required
                        class="w-full py-1.5 text-sm outline-none bg-transparent">
                </div>
            </div>

            <!-- BUTTON -->
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-1.5 text-sm rounded-md transition mb-3">
                Daftar
            </button>

            <!-- LINK LOGIN -->
            <p class="text-xs text-center text-gray-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-500 hover:underline">
                    Login
                </a>
            </p>

        </form>

    </div>

</x-guest-layout>