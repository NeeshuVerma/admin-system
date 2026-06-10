<x-admin-layout>

    <h1 class="text-4xl font-bold mb-8">
        Hello, {{ Auth::user()->name }} 👋
    </h1>

    <div class="flex gap-6 mt-8">

        <div class="bg-slate-800 p-6 rounded-xl shadow-lg flex-1">
            <h3 class="text-gray-400">📁Total Files</h3>
            <p class="text-3xl font-bold mt-2">24</p>
        </div>

        <div class="bg-slate-800 p-6 rounded-xl shadow-lg flex-1">
            <h3 class="text-gray-400">☁️Storage Used</h3>
            <p class="text-3xl font-bold mt-2">45 MB</p>
        </div>

        <div class="bg-slate-800 p-6 rounded-xl shadow-lg flex-1">
            <h3 class="text-gray-400">⬆️ Uploads</h3>
            <p class="text-3xl font-bold mt-2">18</p>
        </div>

    </div>

</x-admin-layout>