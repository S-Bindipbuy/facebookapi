@extends('MasterPage.masterpage')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20 flex-grow w-full">
        <h2 class="text-gray-800 font-semibold text-xl mb-8">
            Post to Pages
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="textpost">
                <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-edit text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm">
                    Text, Link
                </span>
            </div>
            </a>
            <a href="/postphoto">
                <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-image text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm">
                    Photos
                </span>
            </div>
            </a>
            <a href="postvideo">
                <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-video text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm">
                    Videos
                </span>
            </div>
            </a>
            <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-broadcast-tower text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm">
                    Live Stream
                </span>
            </div>
            <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-comments text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm">
                    Comment
                </span>
            </div>
            <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fas fa-photo-video mr-2 text-[#1e2e4a] text-5xl">
                </i>
                <span class="text-gray-700 text-sm ">
                    Video Carousel (PE)
                </span>
            </div>
        </div>
    </main>
@endsection