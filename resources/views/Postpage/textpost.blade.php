@extends('MasterPage.masterpage')
@section('content')

<div class="w-full max-w-none mx-auto p-6 sm:w-[100vw] md:w-[70vw]">
    <h2 class="font-semibold text-gray-900 text-lg mb-4">
            Post Text,Link to Pages
        </h2>
    {{-- Account Selection (Always Visible) --}}
    <div id="accountSelection" class="bg-gray-100 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-gray-900 mb-2">Choose an account</h3>
        <ul class="divide-y divide-gray-200 border border-gray-200 rounded-md overflow-hidden">
            @foreach ($getuser as $profile)
                <li onclick="selectAccount('{{ $profile['id'] }}', '{{ $profile['name'] }}')" class="cursor-pointer hover:bg-gray-200 transition flex items-center justify-between py-2 px-3">
                    <div class="flex items-center space-x-3">
                        <img class="w-8 h-8 rounded-full object-cover" src="{{ asset('images/profile/' . $profile['pictures']) }}" alt="Profile Image" />
                        <span class="text-gray-600 text-sm">{{ $profile['name'] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Post Form Section (Initially hidden) --}}
    <div id="postFormSection" class="hidden">
        <form action="posttext" method="POST">
            @csrf

            <input type="hidden" name="account_id" id="selectedAccountId">

            <div class="mb-3 flex items-center justify-between text-sm text-gray-600">
                <div>
                    Selected Account: <span id="selectedAccountName" class="font-semibold text-blue-700"></span>
                </div>
                <button type="button" onclick="resetAccount()" class="text-red-600 text-xs hover:underline">Change Account</button>
            </div>

            <!-- Post Data -->
            <section class="bg-gray-100 rounded-lg p-4 space-y-3">
                <h2 class="font-semibold text-gray-700">Post Data:</h2>
                <input class="w-full border border-gray-300 rounded px-3 py-1 text-xs text-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500"
                       placeholder="Link to share" type="text" name="link" />
                <textarea class="w-full border border-gray-300 rounded px-3 py-1 text-xs text-gray-600 resize-none focus:outline-none focus:ring-1 focus:ring-blue-500"
                          placeholder="Caption" rows="4" name="caption"></textarea>
                <div>
                    <h3 class="font-semibold text-gray-700 text-xs mb-1">Text Background:</h3>
                    <button class="w-16 h-16 border border-gray-300 rounded flex items-center justify-center text-blue-600 text-3xl font-light" type="button">+</button>
                </div>
                <div class="flex items-center space-x-3 text-xs">
                    <span class="font-semibold text-gray-700">Publishing Options:</span>
                    <button class="bg-orange-400 text-orange-900 px-2 rounded text-[10px] font-normal" type="button">Publish Now</button>
                    <a class="text-blue-600" href="#">Schedule</a>
                </div>
            </section>

            <!-- Destination Page -->
            <section class="bg-gray-100 rounded-lg p-4 mt-6 mb-6">
    <h2 class="font-semibold text-gray-700 mb-3">Destination Page</h2>

    @forelse ($getpage as $page)
        <div class="bg-white rounded border border-gray-300 flex items-center justify-between px-4 py-3 mb-2">
            <label class="flex items-center space-x-3">
                <input class="w-4 h-4 border border-gray-300 rounded text-blue-600 focus:ring-blue-500"
                       type="checkbox" name="destination[]" value="{{ $page->id }}" />
                
                @if (!empty($page->pictures))
                    <img src="{{ asset('images/page/' . $page->pictures) }}"
                         alt="Page Picture"
                         class="w-8 h-8 rounded-full object-cover" />
                @else
                    <div class="w-8 h-8 rounded-full bg-orange-400 flex items-center justify-center text-white font-semibold text-sm">
                        {{ strtoupper(substr($page->name ?? 'P', 0, 1)) }}
                    </div>
                @endif

                <div class="text-xs text-gray-700">
                    <div class="font-semibold">{{ $page->name }}</div>
                    <div class="text-gray-400 text-[9px]">0 followers</div> {{-- Update with actual followers if available --}}
                </div>
            </label>
            <button class="w-8 h-8 border border-gray-300 rounded flex items-center justify-center text-blue-700" type="button">
                <i class="fas fa-comment-alt"></i>
            </button>
        </div>
    @empty
        <p class="text-sm text-gray-500">No pages found.</p>
    @endforelse
</section>

        </form>
    </div>
</div>

<!-- Footer Post Bar -->
<div id="footerPostBar" class="hidden fixed bottom-0 left-0 w-full bg-gray-600 bg-opacity-90 text-white flex items-center gap-3 px-4 py-2 text-xs select-none">
    <label class="flex items-center gap-1 cursor-pointer">
        <input class="w-4 h-4" type="checkbox" />
        <span>Select All</span>
    </label>
    <span class="bg-gray-700 rounded px-2 py-0.5">0</span>
    <div class="flex-grow"></div>
    <select class="bg-white text-gray-900 text-xs rounded px-2 py-1 outline-none">
        <option>Delay 5 sec</option>
        <option>Delay 10 sec</option>
        <option>Delay 15 sec</option>
    </select>
    <button class="ml-2 bg-blue-600 hover:bg-blue-700 rounded px-4 py-1 text-xs font-semibold flex items-center gap-1">
        POST <i class="fas fa-arrow-right"></i>
    </button>
</div>

<script>
    function selectAccount(id, name) {
        document.getElementById('selectedAccountId').value = id;
        document.getElementById('selectedAccountName').textContent = name;
        document.getElementById('postFormSection').classList.remove('hidden');
        document.getElementById('footerPostBar').classList.remove('hidden');
        // Optional: scroll into view
        document.getElementById('postFormSection').scrollIntoView({ behavior: 'smooth' });
    }

    function resetAccount() {
        // Clear selection
        document.getElementById('selectedAccountId').value = '';
        document.getElementById('selectedAccountName').textContent = '';
        document.getElementById('postFormSection').classList.add('hidden');
        document.getElementById('footerPostBar').classList.add('hidden');
        // Scroll to top of account list
        document.getElementById('accountSelection').scrollIntoView({ behavior: 'smooth' });
    }
</script>

@endsection
