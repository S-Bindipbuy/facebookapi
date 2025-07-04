@extends('MasterPage.masterpage')
@section('content')
    <div class="w-full max-w-none mx-auto p-6 sm:w-[100vw] md:w-[70vw]">
        <h2 class="font-semibold text-gray-900 text-lg mb-4">
            Post Text, Link to Pages
        </h2>
        <div class="bg-gray-100 rounded-lg p-4">
            <h3 class="font-semibold text-gray-900 mb-2">
                Choose an account
            </h3>
            <ul class="divide-y divide-gray-200 border border-gray-200 rounded-md overflow-hidden">
                @foreach ($showaccount as $profile)
                    <li class="flex items-center justify-between border-b border-gray-300 py-2">
                        <div class="flex items-center space-x-3">
                            <img class="w-8 h-8 rounded-full object-cover" src="{{ asset('images/' . $profile['pictures']) }}"
                                alt="Profile Image" />
                            <span class="text-gray-600 text-sm">{{ $profile['name'] }}</span>
                        </div>
                @endforeach
            </ul>
        </div>
    </div>
    <div
        class="fixed bottom-0 left-0 w-full bg-gray-600 bg-opacity-90 text-white flex items-center gap-3 px-4 py-2 text-xs select-none">
        <label class="flex items-center gap-1 cursor-pointer">
            <input class="w-4 h-4" type="checkbox" />
            <span>
                Select All Pages
            </span>
        </label>
        <span class="bg-gray-700 rounded px-2 py-0.5">
            0
        </span>
        <div class="flex-grow">
        </div>
        <select class="bg-white text-gray-900 text-xs rounded px-2 py-1 outline-none">
            <option>
                Delay 5 sec
            </option>
            <option>
                Delay 10 sec
            </option>
            <option>
                Delay 15 sec
            </option>
        </select>
        <button class="ml-2 bg-blue-600 hover:bg-blue-700 rounded px-4 py-1 text-xs font-semibold flex items-center gap-1">
            POST
            <i class="fas fa-arrow-right">
            </i>
        </button>
    </div>
@endsection
