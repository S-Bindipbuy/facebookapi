@extends('MasterPage.masterpage')
@section('content')
<div class="bg-white p-6 w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-3xl xl:max-w-4xl mx-auto mt-10 rounded-lg shadow">

  <div class="flex flex-col lg:flex-row items-center lg:items-start gap-6">
    <!-- Image on left -->
    <div class="w-full lg:w-1/2 rounded-2xl overflow-hidden">
      <img 
        alt="Illustration of a man in a black suit with a red tie pointing at a browser window with two gears"
        class="w-full h-auto object-cover rounded-2xl"
        src="https://storage.googleapis.com/a1aa/image/d436d8ec-7b62-46d2-5c1a-0ca31adae27a.jpg" 
      />
    </div>

    <!-- Text on right -->
    <div class="w-full lg:w-1/2 text-left lg:text-left">
      <h2 class="font-semibold text-gray-700 text-lg mb-4">
        Welcome
      </h2>

      <p class="mb-2 text-base">
        <span class="text-indigo-300">What</span> does it do?
      </p>

      <p class="mb-2 text-sm text-gray-900">
        <strong>Noname.net</strong> is the web-based MMO tool providing you the ability to
        post/share links, text, photos, and videos to multiple accounts, groups, and
        pages with one click.
      </p>

      <p class="text-sm text-gray-900">
        Moreover, it also lets you post Power Editor (Video Carousel), Clone
        Videos, Delete Videos, and more.
      </p>
    </div>
  </div>

</div>
@endsection
