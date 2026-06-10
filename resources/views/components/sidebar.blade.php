<aside class="w-72 min-h-screen bg-[#111827] p-6 border-r border-slate-700">

    <!-- Logo -->
    <div class="flex items-center gap-12 mb-20">

        <img src="{{ asset('asset/images/admin/dashboard.png') }}" class="w-14 h-14 rounded-full">

        <div>
            <h2 class="text-2xl font-bold">File Storage</h2>
            <p class="text-gray-400">System</p>
        </div>

    </div>

    <!-- Menu -->
    <ul class="space-y-3">

        <li class="nav-item mb-6 hover:bg-sky-700">
            <a href="{{ url('/dashboard') }}" class="nav-link text-white">
                <span>🏠Dashboard</span>
            </a>
        </li>
        <li class="nav-item mb-6">
            <a href="{{ url('/users') }}" class="nav-link text-white">
                <span>👤 User </span>
            </a>
        </li>
        <li class="nav-item mb-6">
            <a href="{{ url('/product') }}" class="nav-link text-white">
                <span>📦 Product Upload</span>
            </a>
        </li>
        <li class="nav-item mb-6">
            <a href="{{ url('/gallery') }}" class="nav-link text-white">

                <span>🖼 Gallery Upload</span>
            </a>
        </li>
        <li class="nav-item mb-6">
            <a href="{{ url('/profile') }}" class="nav-link text-white">

                <span>👤 Profile Update</span>
            </a>
        </li>

    </ul>



</aside>
