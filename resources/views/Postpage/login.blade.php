@extends('MasterPage.masterpage')
@section('content')
    <div class="h-screen flex items-start justify-center bg-gray-100">
        <main class="max-w-md flex flex-col justify-start bg-white p-6 rounded shadow mt-12">
            <h2 class="font-semibold text-2xl mb-6">Log In</h2>
            <form action="/login" method="POST">
                @csrf

                <label for="email" class="block mb-1 text-sm">Email:</label>
                <input id="email" type="email" name="email"
                    value="{{ old('email') }}"
                    class="w-full border border-gray-300 rounded-sm px-3 py-2 mb-1 text-gray-900 @error('email') border-red-500 @enderror" />
                @error('email')
                    <p class="text-red-600 text-sm mb-4">{{ $message }}</p>
                @enderror

                <label for="password" class="block mb-1 text-sm">Password:</label>
                <input id="password" type="password" name="password"
                    class="w-full border border-gray-300 rounded-sm px-3 py-2 mb-6 text-gray-900 @error('password') border-red-500 @enderror" />
                @error('password')
                    <p class="text-red-600 text-sm mb-4">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="bg-gray-200 text-blue-700 font-semibold rounded-tl-2xl rounded-bl-2xl px-8 py-4 mb-6">
                    Log In
                </button>
            </form>
            <a href="#" class="text-sm text-blue-700 mb-12 inline-block">Lost your password?</a>
            <p class="text-sm">
                Don’t have an account?
                <a href="regester" class="text-blue-700">Register</a>
            </p>
        </main>
    </div>
@endsection
