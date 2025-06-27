@extends('MasterPage.masterpage')
@section('content')

<title>Upload Photos</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />

<div class="max-w-4xl mx-auto w-full md:w-[70%] lg:w-[40%] mt-6 bg-gray-200 rounded-lg p-5 shadow-lg">
    <h2 class="font-bold text-lg mb-4 text-center">Post Photos to Pages</h2>

    <!-- Progress and Message -->
    <div id="progressContainer" class="hidden mb-3">
        <div class="w-full bg-gray-300 rounded-full overflow-hidden">
            <div id="progressBar" class="bg-green-500 h-2 w-0 transition-all duration-300"></div>
        </div>
        <p id="percentText" class="text-xs mt-1 text-right text-gray-700">0%</p>

        <!-- Uploading Spinner -->
        <div id="uploadingSpinner" class="hidden flex items-center gap-2 text-sm text-gray-700 mt-2">
            <svg class="animate-spin h-4 w-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <span>Uploading...</span>
        </div>
    </div>

    <!-- Success Message -->
    <div id="successMessage" class="hidden bg-green-100 text-green-800 px-4 py-2 rounded mb-3 text-sm">
        Photo uploaded successfully!
    </div>

    <!-- Account Info -->
    <section class="mb-6 rounded-lg border border-gray-200 bg-gray-100 p-4">
        <h3 class="font-semibold mb-3">Choose an account</h3>
        <div class="bg-white flex items-center gap-3 px-4 py-2 rounded">
            <img alt="Profile Image" class="w-10 h-10 rounded-full object-cover" src="https://storage.googleapis.com/a1aa/image/ff197e69-4180-49f5-f5be-4ebf49aa6d60.jpg" />
            <span class="text-sm">Keo Asya</span>
        </div>
        <a class="text-blue-600 text-sm mt-2 inline-block" href="#">Change Account</a>
    </section>

    <!-- Upload Form -->
    <form id="uploadForm" action="{{ url('postphoto') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Upload Button & Preview -->
        <div class="bg-gray-300 rounded-md p-6 mb-3 flex flex-col items-center cursor-pointer">
            <input accept="image/*" class="hidden" id="uploadInput" name="photo" type="file" onchange="handlePreview(event)" />
            <div id="previewWrapper" class="w-full flex justify-center items-center mb-2">
                <img id="videoPreview" class="hidden object-contain rounded shadow max-h-64 w-full sm:max-w-[80%] md:max-w-[70%] lg:max-w-[60%]" />
            </div>
            <button type="button" onclick="document.getElementById('uploadInput').click()"
                class="bg-blue-600 text-white font-semibold text-xs px-4 py-2 rounded-md flex items-center gap-1 hover:bg-blue-700">
                <i class="fas fa-plus"></i> Add Photo
            </button>
        </div>

        <!-- Caption -->
        <div class="bg-blue-100 border border-blue-300 rounded-md p-3 relative text-sm">
            <div class="absolute top-0 left-0 bg-blue-400 text-white text-xs rounded-br-md px-2 py-0.5">1</div>
            <textarea name="caption" placeholder="Caption"
                class="border border-blue-300 rounded px-2 py-1 text-xs font-mono resize w-full" rows="3"></textarea>
            <div class="flex gap-4 text-xs mt-2">
                <label class="flex items-center gap-1 text-orange-600">
                    <input type="radio" name="publish" value="now" checked /> Publish Now
                </label>
                <label class="flex items-center gap-1 text-blue-700">
                    <input type="radio" name="publish" value="schedule" /> Schedule
                </label>
            </div>
        </div>

        <!-- Submit -->
        <div class="mt-4 flex justify-end">
            <button type="submit"
                class="bg-green-600 text-white font-semibold text-xs px-5 py-2 rounded-md hover:bg-green-700 focus:ring-2 focus:ring-green-400">
                Post
            </button>
        </div>
    </form>
</div>

<script>
    function handlePreview(event) {
        const file = event.target.files[0];
        if (!file) return;

        const preview = document.getElementById('videoPreview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        preview.onload = () => URL.revokeObjectURL(preview.src);
    }

    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const fileInput = document.getElementById('uploadInput');
        const file = fileInput.files[0];

        if (!file) {
            alert("Please select a photo.");
            return;
        }

        if (!file.type.startsWith("image/")) {
            alert("Only image files are allowed.");
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert("Max file size is 10MB.");
            return;
        }

        const formData = new FormData(form);
        const xhr = new XMLHttpRequest();

        const progressContainer = document.getElementById('progressContainer');
        const progressBar = document.getElementById('progressBar');
        const percentText = document.getElementById('percentText');
        const successMessage = document.getElementById('successMessage');
        const spinner = document.getElementById('uploadingSpinner');
        const submitBtn = form.querySelector('button[type="submit"]');

        progressBar.style.width = "0%";
        percentText.innerText = "0%";
        progressContainer.classList.remove('hidden');
        successMessage.classList.add('hidden');
        spinner.classList.remove('hidden');
        submitBtn.disabled = true;
        submitBtn.classList.add("opacity-60", "cursor-not-allowed");

        xhr.upload.addEventListener("progress", function (e) {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percent + "%";
                percentText.innerText = percent + "%";
            }
        });

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                spinner.classList.add('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove("opacity-60", "cursor-not-allowed");

                if (xhr.status === 200) {
                    successMessage.classList.remove("hidden");
                } else if (xhr.status === 422) {
                    const res = JSON.parse(xhr.responseText);
                    let errors = '';
                    for (let field in res.errors) {
                        errors += `⚠️ ${res.errors[field][0]}\n`;
                    }
                    alert(errors);
                } else {
                    alert("Upload failed. Please try again.");
                }

                setTimeout(() => {
                    progressContainer.classList.add('hidden');
                    progressBar.style.width = "0%";
                    percentText.innerText = "0%";
                }, 2000);
            }
        };

        xhr.open("POST", form.action);
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('input[name="_token"]').value);
        xhr.send(formData);
    });
</script>

@endsection
