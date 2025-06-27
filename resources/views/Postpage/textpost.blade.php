@extends('MasterPage.masterpage')
@section('content')
    <div class="max-w-4xl mx-auto p-4">
        <h2 class="font-bold text-lg mb-4">Post Text, Link to Pages</h2>

        {{-- Success/Error messages --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 border border-green-300 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @elseif(session('error'))
            <div class="bg-red-100 text-red-800 border border-red-300 px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- 🔄 Loading Spinner -->
        <div id="loadingSpinner" class="hidden mb-4 flex items-center gap-2 text-sm text-blue-700">
            <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <span>Posting, please wait...</span>
        </div>

        <form method="POST" action="posttext">
            @csrf

            <section class="mb-6 rounded-lg border border-gray-200 bg-gray-100 p-4">
                <h3 class="font-semibold mb-3">Choose an account</h3>
                <div class="bg-white flex items-center gap-3 px-4 py-2 rounded">
                    <img alt="Profile Image" class="w-10 h-10 rounded-full object-cover" height="40"
                         src="https://storage.googleapis.com/a1aa/image/ff197e69-4180-49f5-f5be-4ebf49aa6d60.jpg"
                         width="40" />
                    <span class="text-sm">Keo Asya</span>
                </div>
                <a class="text-blue-600 text-sm mt-2 inline-block" href="#">Change Account</a>
            </section>

            <section class="rounded-lg border border-gray-200 bg-gray-100 p-4">
                <h3 class="font-semibold mb-3">Post Data:</h3>

                {{-- Link input --}}
                <input name="link"
                       class="w-full border border-gray-300 rounded px-3 py-2 mb-2 text-sm placeholder-gray-500"
                       placeholder="Link to share" type="text" value="{{ old('link') }}" />

                {{-- Caption textarea --}}
                <textarea name="caption"
                          class="w-full border border-gray-300 rounded px-3 py-2 mb-4 text-sm font-mono placeholder-gray-500 resize-y"
                          placeholder="Caption" rows="5">{{ old('caption') }}</textarea>

                <div class="mb-4">
                    <label class="block font-semibold text-sm mb-1">Text Background:</label>
                    <button aria-label="Add text background"
                            class="w-16 h-16 border border-gray-300 bg-white flex items-center justify-center text-blue-700 text-4xl font-bold rounded"
                            type="button">
                        +
                    </button>
                </div>

                <div class="flex gap-4 text-xs mt-2">
                    <label class="flex items-center gap-1 text-orange-600">
                        <input type="radio" name="publish" value="now" checked /> Publish Now
                    </label>
                    <label class="flex items-center gap-1 text-blue-700">
                        <input type="radio" name="publish" value="schedule" /> Schedule
                    </label>
                </div>

                <div class="mt-4 flex justify-end">
                    <button
                        class="bg-green-600 text-white font-semibold text-xs px-5 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-400"
                        type="submit">
                        Post
                    </button>
                </div>
            </section>
        </form>
    </div>

    <script>
        const form = document.querySelector('form');
        const spinner = document.getElementById('loadingSpinner');

        form.addEventListener('submit', () => {
            spinner.classList.remove('hidden');
        });
    </script>
@endsection
