@extends('MasterPage.masterpage')
@section('content')

<div class="min-h-screen pt-5 flex flex-col items-center bg-gray-100">
  <h2 class="text-gray-800 font-semibold text-lg mb-4">My Account</h2>

  {{-- Success message --}}
  @if(session('success'))
    <div class="text-green-600 text-sm mb-4">{{ session('success') }}</div>
  @endif

  {{-- Error message --}}
  @if(session('error'))
    <div class="text-red-600 text-sm mb-4">{{ session('error') }}</div>
  @endif

  <form method="POST" action="{{ route('updateprofile') }}" id="accountForm" class="space-y-3 bg-white p-6 rounded-xl shadow-md w-full max-w-xl">
    @csrf
    @method('PUT')

    {{-- Full Name --}}
    <div class="flex items-center justify-between border-b border-gray-300 rounded-tl-lg rounded-tr-lg py-3 px-4">
      <label for="fullName" class="font-semibold text-gray-700 text-sm w-32 cursor-pointer">Full Name</label>
      <input type="text" id="fullName" name="fullName" value="{{ old('fullName', Auth::user()->name) }}" disabled class="text-gray-700 text-sm flex-1 bg-transparent border border-transparent focus:border-blue-500 rounded px-2 py-1" />
      <div class="flex gap-2 w-20 justify-end">
        <button type="button" id="editNameBtn" class="text-blue-700 text-sm w-12 text-right">Edit</button>
        <button type="submit" id="saveNameBtn" class="text-green-700 text-sm hidden">Save</button>
      </div>
    </div>

    {{-- Email --}}
    <div class="flex items-center justify-between border-b border-gray-300 py-3 px-4">
      <label for="email" class="font-semibold text-gray-700 text-sm w-32">Email</label>
      <input type="email" id="email" value="{{ Auth::user()->email }}" disabled class="text-gray-700 text-sm flex-1 bg-transparent border border-transparent focus:border-blue-500 rounded px-2 py-1" />
      <span class="w-12"></span>
    </div>

    {{-- Password Display --}}
    <div id="passwordDisplayDiv" class="flex items-center justify-between border-b border-gray-300 py-3 px-4 {{ ($errors->has('old_password') || $errors->has('new_password')) ? 'hidden' : '' }}">
      <label for="password" class="font-semibold text-gray-700 text-sm w-32">Password</label>
      <input type="password" id="password" value="******" disabled class="text-gray-700 text-sm flex-1 bg-transparent border border-transparent rounded px-2 py-1" />
      <div class="flex gap-2 w-20 justify-end">
        <button type="button" id="editPasswordBtn" class="text-blue-700 text-sm w-12 text-right">Edit</button>
      </div>
    </div>

    {{-- Password Edit Form --}}
    <div id="passwordEditDiv" class="{{ ($errors->has('old_password') || $errors->has('new_password')) ? '' : 'hidden' }} space-y-2 border-b border-gray-300 py-3 px-4 rounded">

      <div>
        <label for="old_password" class="block font-semibold text-gray-700 text-sm mb-1">Old Password</label>
        <input type="password" name="old_password" id="old_password" value="{{ old('old_password') }}" class="w-full border border-gray-300 rounded px-2 py-1 @error('old_password') border-red-500 @enderror" />
        @error('old_password')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="new_password" class="block font-semibold text-gray-700 text-sm mb-1">New Password</label>
        <input type="password" name="new_password" id="new_password" value="{{ old('new_password') }}" class="w-full border border-gray-300 rounded px-2 py-1 @error('new_password') border-red-500 @enderror" />
        @error('new_password')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="new_password_confirmation" class="block font-semibold text-gray-700 text-sm mb-1">Confirm New Password</label>
        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="w-full border border-gray-300 rounded px-2 py-1" />
      </div>

      <div class="flex gap-2 justify-end">
        <button type="submit" name="action" value="save_password" class="text-green-700 text-sm">Save</button>
        <button type="button" id="cancelPasswordBtn" class="text-red-600 text-sm">Cancel</button>
      </div>
    </div>

    {{-- Member Since --}}
    <div class="flex items-center justify-between border-b border-gray-300 py-3 px-4">
      <span class="font-semibold text-gray-700 text-sm w-32">Member Since</span>
      <span class="text-gray-700 text-sm flex-1">{{ Auth::user()->created_at->format('d M Y . H:i:s') }}</span>
      <span class="w-12"></span>
    </div>

    {{-- Expiry Date --}}
    <div class="flex items-start justify-between border-b border-gray-300 py-3 px-4">
      <span class="font-semibold text-gray-700 text-sm w-32">Expiry Date</span>
      <div class="flex-1 text-sm text-green-600 leading-tight">
        <div>31 Dec 5000 . 23:59:59</div>
        <div>(3018 years left)</div>
      </div>
      <span class="w-12"></span>
    </div>

    {{-- Plan --}}
    <div class="flex items-center justify-between py-3 px-4 rounded-bl-lg rounded-br-lg">
      <span class="font-semibold text-gray-700 text-sm w-32">Plan</span>
      <span class="text-gray-700 text-sm flex-1">Business</span>
      <span class="w-12"></span>
    </div>

  </form>
</div>

<script>
  const editNameBtn = document.getElementById('editNameBtn');
  const saveNameBtn = document.getElementById('saveNameBtn');
  const fullNameInput = document.getElementById('fullName');

  editNameBtn.addEventListener('click', () => {
    fullNameInput.disabled = false;
    fullNameInput.focus();
    editNameBtn.classList.add('hidden');
    saveNameBtn.classList.remove('hidden');
  });

  const editPasswordBtn = document.getElementById('editPasswordBtn');
  const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');
  const passwordDisplayDiv = document.getElementById('passwordDisplayDiv');
  const passwordEditDiv = document.getElementById('passwordEditDiv');

  editPasswordBtn.addEventListener('click', () => {
    passwordDisplayDiv.classList.add('hidden');
    passwordEditDiv.classList.remove('hidden');
  });

  cancelPasswordBtn.addEventListener('click', () => {
    passwordDisplayDiv.classList.remove('hidden');
    passwordEditDiv.classList.add('hidden');
    document.getElementById('old_password').value = '';
    document.getElementById('new_password').value = '';
    document.getElementById('new_password_confirmation').value = '';
  });
</script>

@endsection
