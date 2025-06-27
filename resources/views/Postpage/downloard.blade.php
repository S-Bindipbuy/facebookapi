@extends('MasterPage.masterpage')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20 flex-grow w-full">
        <h2 class="text-gray-800 font-semibold text-xl mb-8">
            Download
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    <a href="">
        <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
            <i class="fab fa-facebook-square text-[#1e2e4a] text-5xl"></i>
            <span class="text-gray-700 text-sm">Facebook</span>
        </div>
    </a>

    <a href="">
        <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
            <i class="fab fa-youtube text-[#1e2e4a] text-5xl"></i>
            <span class="text-gray-700 text-sm">YouTube</span>
        </div>
    </a>

    <a href="">
        <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
            <i class="fab fa-tiktok text-[#1e2e4a] text-5xl"></i>
            <span class="text-gray-700 text-sm">TikTok</span>
        </div>
    </a>
</div>
    </main>
@endsection