@extends('MasterPage.masterpage')

@section('content')


<div class="bg-white text-gray-900 min-h-screen flex flex-col items-center p-4 relative">
    <h1 class="text-3xl sm:text-4xl font-normal mt-10 mb-8 text-center text-gray-800">
        Please Enter link for Video Downloader
    </h1>

    <form method="POST" action="{{ route('download.getvideo') }}"
          class="w-full max-w-3xl flex rounded-md overflow-hidden mb-16 shadow-md border border-gray-300"
          onsubmit="showLoadingInButton(event)">
        @csrf
        <input name="youtubeUrl"
               class="flex-grow px-4 py-3 text-gray-800 text-base outline-none"
               type="url"
               placeholder="Enter YouTube video URL"
               value="{{ old('youtubeUrl', $videoUrl ?? '') }}"
               required />

        <button id="downloadBtn"
                class="bg-orange-500 text-white px-6 sm:px-8 py-3 text-lg font-medium flex items-center justify-center gap-2 hover:bg-orange-600 transition"
                type="submit">
            <span id="buttonText">Download</span>
            <i class="fas fa-arrow-right" id="downloadIcon"></i>
            <svg id="spinner" class="hidden animate-spin h-5 w-5 text-white"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
        </button>
    </form>

    @if ($errors->any())
        <div class="mb-6 text-red-600">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!empty($videoInfo))
        <div class="w-full max-w-4xl flex flex-col sm:flex-row gap-10 sm:gap-16">
            <!-- Thumbnail Section -->
            <div class="flex flex-col items-center text-center max-w-xs sm:max-w-[280px]">
                <img alt="YouTube video thumbnail" class="rounded-md mb-4" height="160"
                     src="{{ $videoInfo['thumbnail'] }}" width="280" />
                <p class="text-base font-normal leading-snug mb-2 text-gray-800">
                    {{ $videoInfo['title'] }}
                </p>
                <p class="text-sm font-normal text-gray-600">Duration: {{ $videoInfo['duration'] }}</p>
            </div>

            <!-- Download Options Section -->
            <div class="flex-1 border border-gray-300 rounded-md shadow-sm">
                <div
                    class="border-b border-gray-300 px-6 py-3 flex items-center gap-2 text-orange-500 font-semibold text-lg">
                    <i class="fab fa-youtube"></i>
                    <span>Video</span>
                </div>

                <div class="divide-y divide-gray-200">
                    @foreach ($videoInfo['formats'] as $format)
                        <div class="flex justify-between items-center px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-gray-800 text-lg">{{ $format['quality'] }}</span>
                                <span class="text-gray-800 text-lg">.{{ $format['ext'] }}</span>
                                @isset($format['tag'])
                                    <span class="font-semibold text-gray-800 text-lg">{{ $format['tag'] }}</span>
                                @endisset
                            </div>
                            <a href="{{ route('download.video', ['format_id' => $format['format_id'], 'url' => $videoUrl]) }}"
                               class="bg-orange-500 text-white px-4 py-2 rounded-md flex items-center gap-2 text-sm hover:bg-orange-600 transition"
                               target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-download"></i>
                                Download
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20 flex-grow w-full">
    <h2 class="text-gray-800 font-semibold text-xl mb-8">
        Download From
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <a href="">
            <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center space-y-3">
                <i class="fab fa-facebook-square text-[#1e2e4a] text-5xl"></i>
                <span class="text-gray-700 text-sm">Facebook</span>
            </div>
        </a>

        <a href="youtube">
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

<!-- JavaScript to trigger loading spinner in button -->
<script>
    function showLoadingInButton(event) {
        event.preventDefault(); // Stop immediate form submission

        const btn = document.getElementById("downloadBtn");
        const icon = document.getElementById("downloadIcon");
        const text = document.getElementById("buttonText");
        const spinner = document.getElementById("spinner");

        icon.classList.add('hidden');
        spinner.classList.remove('hidden');
        text.textContent = "Processing...";
        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');

        // Submit form manually
        setTimeout(() => {
            event.target.submit();
        }, 100);
    }
</script>
@endsection
