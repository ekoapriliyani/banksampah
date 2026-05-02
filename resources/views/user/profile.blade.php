<x-app-layout>

<div class="max-w-xl mx-auto">

    <h2 class="text-xl font-bold mb-4">Profil Saya</h2>

    @if(session('success'))
        <div class="mb-3 p-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}"
                class="w-full border p-2 rounded">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>

</div>

</x-app-layout>