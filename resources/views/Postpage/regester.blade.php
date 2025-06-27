@extends('MasterPage.masterpage')
@section('content')
<div class="h-screen flex items-start justify-center bg-gray-100">
    <main class="max-w-md flex flex-col justify-start bg-white p-6 rounded shadow mt-12">
        <h2 class="font-semibold text-lg mb-6">Register New Account</h2>

        @if(session('success'))
            <div class="text-green-600 text-sm mb-4">{{ session('success') }}</div>
        @endif

        <form action="/regester" method="POST">
            @csrf

            {{-- Full Name --}}
            <label class="block mb-1 text-sm" for="fullname">Full Name:</label>
            <input class="w-full border @error('fullname') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 mb-1 text-sm"
                   id="fullname" name="fullname" type="text" value="{{ old('fullname') }}" />
            @error('fullname')
                <p class="text-red-600 text-xs mb-3">{{ $message }}</p>
            @enderror

            {{-- Email --}}
            <label class="block mb-1 text-sm" for="email">Email:</label>
            <input class="w-full border @error('email') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 mb-1 text-sm"
                   id="email" name="email" type="email" value="{{ old('email') }}"
                   placeholder="You'll need to verify email, please use the real one!" />
            @error('email')
                <p class="text-red-600 text-xs mb-3">{{ $message }}</p>
            @enderror

            {{-- Password --}}
            <label class="block mb-1 text-sm" for="password">Password:</label>
            <input class="w-full border @error('password') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 mb-1 text-sm"
                   id="password" name="password" type="password" />
            @error('password')
                <p class="text-red-600 text-xs mb-3">{{ $message }}</p>
            @enderror

            {{-- Confirm Password --}}
            <label class="block mb-1 text-sm" for="confirmpassword">Confirm Password:</label>
            <input class="w-full border @error('password_confirmation') border-red-500 @else border-gray-300 @enderror rounded px-3 py-2 mb-4 text-sm"
                   id="confirmpassword" name="password_confirmation" type="password" />
            @error('password_confirmation')
                <p class="text-red-600 text-xs mb-3">{{ $message }}</p>
            @enderror

            <button class="bg-gray-200 text-blue-700 font-semibold rounded-lg px-6 py-3 mb-6 hover:bg-gray-300" type="submit">
                Register
            </button>
        </form>

        <a class="text-xs text-blue-700" href="/login">
            Log In
        </a>
    </main>
</div>
@endsection
