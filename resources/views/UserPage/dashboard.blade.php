@extends('MasterPage.masterpage')

@section('content')
    <main>
      <h1>Dashboard</h1>
      <h2>Post to Pages</h2>
      <div class="grid">
        <div class="card" tabindex="0" role="button" aria-label="Create Text or Link Post">
          <i class="fa-solid fa-pen-to-square"></i>
          <span>Text, Link</span>
        </div>
        <div class="card" tabindex="0" role="button" aria-label="Upload Photos">
          <i class="fa-solid fa-image"></i>
          <span>Photos</span>
        </div>
        <div class="card" tabindex="0" role="button" aria-label="Upload Videos">
          <i class="fa-solid fa-video"></i>
          <span>Videos</span>
        </div>
        <!-- <div class="card" tabindex="0" role="button" aria-label="Start a Live Stream">
          <i class="fa-solid fa-tower-broadcast"></i>
          <span>Live Stream</span>
        </div> -->
        <div class="card" tabindex="0" role="button" aria-label="Start a Live Stream">
          <i class="fa-solid fa-photo-film"></i>
          <span>Video Carousel</span>
          <span>(Video PE)</span>
        </div>
        <div class="card" tabindex="0" role="button" aria-label="Start a Live Stream">
          <i class="fa-solid fa-images"></i>
          <span>Photo Carousel</span>
          <span>(Photo PE)</span>
        </div>
      </div>
    </main>
@endsection