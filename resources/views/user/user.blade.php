<x-admin-layout>
    <div class="bg-[#23293D] rounded-xl p-6 shadow-xl">

        <!-- HEADER -->

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-2xl font-bold text-white">
                    User
                </h1>

            </div>

            <button onclick="document.getElementById('addForm').classList.toggle('hidden')"
                class="bg-cyan-500 hover:bg-cyan-600 px-5 py-2 rounded-lg text-white font-semibold"
                style="background-color:rgb(8, 8, 77)">
                + Add User
            </button>

        </div>


        <!-- FORM -->

        <div id="addForm" class="hidden bg-[#2D344B] rounded-xl p-6 mb-8" style="border-radius:20px;">

            <form action="/users" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="bg-[#161B2B] p-8 rounded-2xl shadow-2xl border border-slate-700"
                    style="border-radius:20px; padding:20px;">

                    <h2 class="text-2xl font-bold text-white mb-6">
                        Add New User
                    </h2>

                    <div class="grid md:grid-cols-3 gap-6 items-end">

                        <!--user Name -->
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                Name
                            </label>

                            <input type="text" name="name" placeholder="Enter user name"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition duration-300">
                        </div>
                        <!-- e-mail -->
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                E-mail
                            </label>

                            <input type="email" name="email" placeholder="Enter user e-mail"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition duration-300">
                        </div>
                        {{-- password --}}
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                Password
                            </label>

                            <input type="password" name="password" placeholder="Enter user password"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition duration-300">
                        </div>
                        {{-- role --}}
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                Role
                            </label>

                            <input type="text" name="role" placeholder="Enter user role"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition duration-300">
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
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                Upload Image
                            </label>

                            <input type="file" name="image"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-3 text-slate-300 file:bg-emerald-500 file:text-white file:border-0 file:px-4 file:py-2 file:rounded-lg file:mr-4 hover:file:bg-emerald-600 transition duration-300">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700
                                     text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-emerald-500/30 transition duration-300 transform hover:scale-105">
                            Save User
                        </button>

                    </div>

                </div>
            </form>

        </div>


        <!-- TABLE -->

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="text-slate-400 border-b border-slate-700">

                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Name</th>
                        <th class="p-4 text-left">E-mail</th>
                        <th class="p-4 text-left">Role</th>
                        <th class="p-4 text-left">Image</th>
                        <th class="p-4 text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($users as $user)
                        <tr>
                            <td class="p-5">{{ $user->id }}</td>
                            <td class="p-5">{{ $user->name }}</td>
                            <td class="p-5">{{ $user->email }}</td>
                            <td class="p-5">{{ $user->role }}</td>
                            <td class="p-5">
                                @if ($user->image)
                                    <img src="{{ asset('storage/' . $user->image) }}" class="w-12 h-12 rounded-2xl">
                                @endif
                            </td>

                            <td class="p-5 text-center">

                                <div class="flex justify-center gap-3">

                                    <a href="/users/{{ $user->id }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">
                                        View
                                    </a>

                                    <a href="/users/{{ $user->id }}/edit"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded">
                                        Edit
                                    </a>

                                    <form action="/users/{{ $user->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded">
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
            <div class="mt-5">
                {{ $users->links() }}
            </div>

        </div>

    </div>
</x-admin-layout>
