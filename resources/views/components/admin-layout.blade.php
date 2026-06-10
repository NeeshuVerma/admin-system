<x-app-layout>

    <div class="flex bg-[#0B1120] text-white">

        <!-- SIDEBAR -->
        @include('components.sidebar')

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-10">

            {{ $slot }}

        </main>

    </div>

</x-app-layout>