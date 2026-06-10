<x-admin-layout>

    <div class="bg-[#23293D] rounded-xl p-6 shadow-xl max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold text-white mb-6">
            User Details
        </h1>

        <div class="flex items-center gap-6">

            @if ($user->image)
                <img src="{{ asset('storage/' . $user->image) }}" class="w-24 h-24 rounded-lg object-cover">
            @endif

            <div>

                <div class="mb-3">
                    <span class="text-slate-400">Name:</span>
                    <span class="text-white ml-2">{{ $user->name }}</span>
                </div>

                <div class="mb-3">
                    <span class="text-slate-400">Email:</span>
                    <span class="text-white ml-2">{{ $user->email }}</span>
                </div>

                <div>
                    <span class="text-slate-400">Role:</span>

                    <span
                        class="px-3 py-1 rounded text-white{{ $user->role == 'admin' ? 'bg-red-500' : ($user->role == 'manager' ? 'bg-yellow-500' : 'bg-green-500') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

            </div>

        </div>

        <div class="mt-6">

            <a href="/users" class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded">
                Back
            </a>

            <a href="/users/{{ $user->id }}/edit"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded ml-2">
                Edit
            </a>

        </div>

    </div>

</x-admin-layout>
