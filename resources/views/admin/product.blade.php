<x-admin-layout>

    <div class="bg-[#23293D] rounded-xl p-6 shadow-xl">

        <!-- HEADER -->

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-2xl font-bold text-white">
                    Product List
                </h1>

                <p class="text-slate-400 mt-1">
                    Manage your uploaded products
                </p>

            </div>

            <button onclick="document.getElementById('addForm').classList.toggle('hidden')"
                class="bg-cyan-500 hover:bg-cyan-600 px-5 py-2 rounded-lg text-white font-semibold"
                style="background-color:rgb(8, 8, 77)">
                + Add Product
            </button>

        </div>


        <!-- FORM -->

        <div id="addForm" class="hidden bg-[#2D344B] rounded-xl p-6 mb-8" style="border-radius:20px;">

            <form method="POST" enctype="multipart/form-data" class="max-w-4xl mx-auto">
                @csrf

                <div class="bg-[#161B2B] p-8 rounded-2xl shadow-2xl border border-slate-700"
                    style="border-radius:20px; padding:20px;">

                    <h2 class="text-2xl font-bold text-white mb-6">
                        Add New Product
                    </h2>

                    <div class="grid md:grid-cols-3 gap-6 items-end">

                        <!-- Product Name -->
                        <div class="flex flex-col">
                            <label class="text-slate-300 mb-2 font-medium">
                                Product Name
                            </label>

                            <input type="text" name="name" placeholder="Enter product name"
                                class="bg-[#1E2435] border border-slate-600 rounded-xl p-4 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition duration-300">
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
                            Save Product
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
                        <th class="p-4 text-left">Preview</th>
                        <th class="p-4 text-left">Product</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($products as $p)
                        <tr
                            class="
                    border-b border-slate-800
                    hover:bg-[#2B3248]
                    transition
                    ">

                            <td class="p-5 text-slate-300">
                                {{ $p->id }}
                            </td>

                            <td class="p-5">

                                <img src="{{ asset('storage/' . $p->image) }}"
                                    class="
                            w-16 h-16
                            object-cover
                            rounded-md
                            ">

                            </td>

                            <td class="p-5">

                                <div class="text-white font-semibold">
                                    {{ $p->name }}
                                </div>

                                <div class="text-slate-500 text-sm">
                                    Product Item
                                </div>

                            </td>

                            <td class="p-5">

                                <span
                                    class="
                            bg-emerald-500/20
                            text-emerald-400
                            px-3 py-1
                            rounded-md
                            text-sm
                            ">
                                    Active
                                </span>

                            </td>

                            <td class="p-5 text-center">

                                @if (auth()->check() && in_array(auth()->user()->permission, ['admin', 'product_all']))
                                    <form action="/product/{{ $p->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">
                                            Delete
                                        </button>
                                    </form>
                                @endif

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-admin-layout>
