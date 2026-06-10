<x-admin-layout>

    <div class="max-w-4xl mx-auto">

        <div class="bg-[#23293D] rounded-2xl shadow-xl p-8">

            <h1 class="text-3xl font-bold text-white mb-8">
                Edit User
            </h1>

            <form action="/users/{{ $user->id }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Name -->

                    <div>
                        <label class="block text-slate-300 mb-2">
                            Name
                        </label>

                        <input type="text" name="name" value="{{ $user->name }}"
                            class="w-full bg-[#161B2B] border border-slate-600 rounded-xl px-4 py-3 text-white focus:outline-none">
                    </div>

                    <!-- Email -->

                    <div>
                        <label class="block text-slate-300 mb-2">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ $user->email }}"
                            class="w-full bg-[#161B2B] border border-slate-600 rounded-xl px-4 py-3 text-white focus:outline-none">
                    </div>

                    <!-- Role -->

                    <div>
                        <label class="block text-slate-300 mb-2">
                            Role
                        </label>

                        <select name="role"
                            class="w-full bg-[#161B2B] border border-slate-600 rounded-xl px-4 py-3 text-white">

                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>
                                User
                            </option>

                            <option value="manager" {{ $user->role == 'manager' ? 'selected' : '' }}>
                                Manager
                            </option>

                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                                Admin
                            </option>

                        </select>
                    </div>

                    <div class="flex flex-col">
                        <label class="text-slate-300 mb-2 font-medium">
                            Permission
                        </label>

                        <select name="permission"
                            class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white">

                            <option value="">None</option>
                            <option value="admin">Admin</option>
                            <option value="product_all">Product Full Access</option>
                            <option value="product_view">Only View</option>

                        </select>
                    </div>

                    <!-- Image Upload -->

                    <div>
                        <label class="block text-slate-300 mb-2">
                            Upload Image
                        </label>

                        <input type="file" name="image"
                            class="w-full bg-[#161B2B] border border-slate-600 rounded-xl p-3 text-white">
                    </div>

                </div>

                <!-- Current Image -->

                @if ($user->image)
                    <div class="mt-8">

                        <label class="block text-slate-300 mb-3">
                            Image
                        </label>

                        <img src="{{ asset('storage/' . $user->image) }}"
                            class="w-32 h-32 object-cover rounded-xl border border-slate-600">

                    </div>
                @endif

                <!-- Buttons -->

                <div class="flex gap-4 mt-10">

                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold">

                        Update User

                    </button>

                    <a href="/users"
                        class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-3 rounded-xl font-semibold">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-admin-layout>
