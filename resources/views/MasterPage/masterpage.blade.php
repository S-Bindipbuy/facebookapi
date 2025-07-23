<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>
        No Name
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/alpinejs" defer></script>
    <script>
        // Toggle sidebar visibility on mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</head>

<body class="bg-white flex flex-col min-h-screen w-full">
    <!-- Top banner with repeated social icons pattern -->
     {{-- <div
        class="w-full bg-[url('https://placehold.co/1920x80?text=Social+Icons+Pattern+Background+Placeholder')] bg-repeat bg-center bg-opacity-10">
        <div class="max-w-full mx-auto py-2 flex justify-center">
            <img alt="No name logo with red and blue arrow" class="h-10 w-10" height="40"
                src=""
                width="40" />
        </div>
    </div>  --}}
    <!-- Navigation bar with mobile sidebar toggle button -->
    <x-nav />
    <!-- Tab bar -->
    <div
        class="max-w-7xl mx-auto border-t border-b border-gray-300 flex flex-wrap text-xs font-normal text-gray-700 select-none">
        <x-breadcrumb :active="request()->is('allpost','postvideo','textpost','postphoto')" link="/allpost" icon="fas fa-pen-square">Post</x-breadcrumb>
        <x-breadcrumb :active="request()->is('clone')" link="/clone" icon="fas fa-clone">Clone</x-breadcrumb>
        <x-breadcrumb :active="request()->is('delete')" link="/delete" icon="fas fa-trash-alt text-red-600">Delete</x-breadcrumb>
        <x-breadcrumb :active="request()->is('download','youtube','getvideo')" link="/download" icon="fas fa-download text-green-700">Download</x-breadcrumb>
    </div>
    <!-- Content -->
    @yield('content')
    <!-- Footer -->
    <footer class="bg-[#d2850e] text-white py-6 mt-auto w-full">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <p class="text-sm">
                © 2025 Keo Sathyarak. All rights reserved.
            </p>
        </div>
    </footer>
</body>

</html>
