@extends('MasterPage.masterpage')
@section('content')
<style>
    .transition-section {
        transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out;
    }
    video, img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .spinner {
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top: 3px solid white;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        animation: spin 1s linear infinite;
        display: inline-block;
        margin-left: 6px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<div class="w-full max-w-none mx-auto p-6 sm:w-[100vw] md:w-[70vw]">
    <h2 class="font-semibold text-gray-900 text-lg mb-4">Post Video to Pages</h2>

    <!-- STEP 1: Account -->
    <div id="stepAccount" class="max-h-[1000px] overflow-hidden transition-section bg-gray-100 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-gray-900 mb-2">Choose an account</h3>
        <ul class="divide-y divide-gray-200 border border-gray-200 rounded-md overflow-hidden">
            @foreach ($getuser as $profile)
                <li onclick="selectAccount('{{ $profile['id'] }}')"
                    class="cursor-pointer hover:bg-gray-200 transition flex items-center justify-between py-2 px-3">
                    <div class="flex items-center space-x-3">
                        <img class="w-8 h-8 rounded-full object-cover"
                            src="{{ asset('images/profile/' . $profile['pictures']) }}" alt="Profile Image" />
                        <span class="text-gray-600 text-sm">{{ $profile['name'] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- STEP 2: Page -->
    <div id="stepPage" class="max-h-0 overflow-hidden transition-section bg-gray-100 rounded-lg p-0 mb-6">
        <div class="p-4">
            <h3 class="font-semibold text-gray-900 mb-2">Choose a page</h3>
            <ul class="divide-y divide-gray-200 border border-gray-200 rounded-md overflow-hidden" id="choosepage"></ul>
            <button onclick="goBackToAccount()" class="mt-4 text-blue-600 text-xs hover:underline">&larr; Back to Accounts</button>
        </div>
    </div>

    <!-- STEP 3: Upload Form -->
    <form id="uploadForm" action="/api/upload_video" method="POST" enctype="multipart/form-data" onsubmit="return false;">
        @csrf
        <input type="hidden" name="page_id" id="selectedPageId">
        <div id="stepForm" class="max-h-0 overflow-hidden transition-section">
            <div class="p-4 bg-gray-100 border border-gray-300 rounded-md">
                <h3 class="font-semibold text-gray-700 mb-2">Add Video:</h3>

                <div class="bg-gray-300 rounded-b-md p-8 flex justify-center">
                    <input type="file" name="video" id="videoInput" accept="video/*" hidden onchange="handleFile(this.files)" />
                    <button type="button" onclick="document.getElementById('videoInput').click()"
                        class="bg-blue-600 text-white text-xs font-bold px-4 py-1 rounded-md flex items-center gap-1 hover:bg-blue-700">
                        <i class="fas fa-plus fa-xs"></i> Add video
                    </button>
                </div>

                <div id="previewContainer" class="space-y-4 mt-4"></div>

                <!-- Upload Progress Bar -->
                <div id="uploadProgress" class="hidden mt-4">
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div id="uploadProgressBar" class="bg-blue-500 h-4 rounded-full text-xs text-white text-center" style="width: 0%">0%</div>
                    </div>
                </div>

                <!-- Message box -->
                <div id="uploadMessage" class="hidden mt-4 text-sm font-medium px-4 py-2 rounded"></div>

                <button type="button" onclick="goBackToPage()" class="mt-6 ml-4 text-blue-600 text-xs hover:underline">&larr; Back to Pages</button>
            </div>
        </div>
    </form>

    <!-- Footer Post Bar -->
    <div id="footerPostBar" class="hidden fixed bottom-0 left-0 w-full bg-gray-600 bg-opacity-90 text-white flex items-center gap-3 px-4 py-2 text-xs">
        <div class="flex-grow"></div>
        <button id="postBtn" onclick="submitSingleForm()"
            class="ml-2 bg-blue-600 hover:bg-blue-700 rounded px-4 py-1 text-xs font-semibold flex items-center gap-1">
            POST <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

<script>
let page = null;

function slideDown(id) {
    const el = document.getElementById(id);
    el.classList.remove('max-h-0', 'overflow-hidden', 'p-0');
    el.classList.add('max-h-[1000px]', 'p-4');
}
function slideUp(id) {
    const el = document.getElementById(id);
    el.classList.add('max-h-0', 'overflow-hidden', 'p-0');
    el.classList.remove('max-h-[1000px]', 'p-4');
}

function selectAccount(id) {
    getpage(id);
    slideUp('stepAccount');
    slideDown('stepPage');
}
function goBackToAccount() {
    slideUp('stepPage');
    slideDown('stepAccount');
}
function goBackToPage() {
    slideUp('stepForm');
    slideDown('stepPage');
    document.getElementById('footerPostBar').classList.add('hidden');
}

async function getpage(id) {
    try {
        const response = await fetch(`/api/getpage/${id}`);
        const data = await response.json();
        const container = document.querySelector('#stepPage ul');
        container.innerHTML = '';
        if (data.length === 0) {
            container.innerHTML = `<li class="text-gray-500 text-sm px-3 py-2">No pages found.</li>`;
            return;
        }
        data.forEach(page => {
            const li = document.createElement('li');
            li.className = 'cursor-pointer hover:bg-gray-200 transition flex items-center justify-between py-2 px-3';
            li.setAttribute('onclick', `selectPage('${page.id}')`);
            li.innerHTML = `
                <div class="flex items-center space-x-3">
                    ${page.pictures
                        ? `<img src="/images/page/${page.pictures}" class="w-8 h-8 rounded-full object-cover" alt="${page.name}">`
                        : `<div class="w-8 h-8 rounded-full bg-orange-400 flex items-center justify-center text-white font-semibold text-sm">${page.name.charAt(0).toUpperCase()}</div>`}
                    <span class="text-gray-600 text-sm">${page.name}</span>
                </div>`;
            container.appendChild(li);
        });
    } catch (error) {
        console.error('Error fetching pages:', error);
    }
}

function selectPage(id) {
    page = id;
    document.getElementById('selectedPageId').value = id;
    slideUp('stepPage');
    slideDown('stepForm');
    document.getElementById('footerPostBar').classList.remove('hidden');
}

function handleFile(files) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';

    const file = files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        const mediaPreview = file.type.startsWith("video/")
            ? `<video src="${e.target.result}" controls class="w-full max-h-48 rounded"></video>`
            : `<img src="${e.target.result}" class="w-full max-h-48 object-cover rounded" />`;

        const previewHTML = `
            <div class="bg-white border border-gray-300 rounded-md p-3 relative">
                <div class="flex gap-3 items-center">
                    <div class="w-full sm:w-32 max-h-48 overflow-hidden rounded">${mediaPreview}</div>

                    <div class="flex-1 flex flex-col space-y-2">
                        <input type="text" name="title" placeholder="Title" class="border border-gray-300 rounded px-2 py-1 text-xs text-gray-700" required />
                        <textarea name="description" rows="3" placeholder="Description" class="border border-gray-300 rounded px-2 py-1 text-xs text-gray-700 resize-none"></textarea>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML = previewHTML;

        const fileInput = new DataTransfer();
        fileInput.items.add(file);
        document.querySelector('#uploadForm input[name="video"]').files = fileInput.files;
    };
    reader.readAsDataURL(file);
}

async function submitSingleForm() {
    const messageBox = document.getElementById('uploadMessage');
    const progressBox = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('uploadProgressBar');
    messageBox.classList.add('hidden');
    progressBox.classList.remove('hidden');
    progressBar.style.width = '0%';
    progressBar.textContent = '0%';

    if (!page) return showMessage("❗ Please select a page.", "error");

    const videoInput = document.getElementById('videoInput');
    if (!videoInput.files.length) return showMessage("❗ Please select a video to upload.", "error");

    const postBtn = document.getElementById('postBtn');
    postBtn.disabled = true;
    const spinner = document.createElement('span');
    spinner.classList.add('spinner');
    spinner.id = 'loadingSpinner';
    postBtn.appendChild(spinner);

    const form = document.getElementById('uploadForm');
    const formData = new FormData(form);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);
    xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    xhr.upload.addEventListener("progress", function(e) {
        if (e.lengthComputable) {
            const percent = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percent + "%";
            progressBar.textContent = percent + "%";
        }
    });

    xhr.onload = function() {
        postBtn.disabled = false;
        const existingSpinner = document.getElementById('loadingSpinner');
        if (existingSpinner) existingSpinner.remove();

        if (xhr.status === 200) {
            const result = JSON.parse(xhr.responseText);
            if (result.success) {
                showMessage("Upload successful!", "success");
                form.reset();
                document.getElementById('previewContainer').innerHTML = '';
                goBackToAccount();
                page = null;
                document.getElementById('footerPostBar').classList.add('hidden');
                progressBox.classList.add('hidden');
                progressBar.style.width = '0%';
            } else {
                showMessage("" + (result.message || "Upload failed."), "error");
            }
        } else {
            showMessage("Upload failed with status " + xhr.status, "error");
        }
    };

    xhr.onerror = function() {
        postBtn.disabled = false;
        const existingSpinner = document.getElementById('loadingSpinner');
        if (existingSpinner) existingSpinner.remove();
        showMessage("Upload failed. Please try again.", "error");
    };

    xhr.send(formData);
}

function showMessage(text, type) {
    const box = document.getElementById('uploadMessage');
    box.textContent = text;
    box.classList.remove('hidden');
    box.className = 'mt-4 text-sm font-medium px-4 py-2 rounded';
    if (type === 'success') {
        box.classList.add('text-green-700', 'bg-green-100', 'border', 'border-green-300');
    } else {
        box.classList.add('text-red-700', 'bg-red-100', 'border', 'border-red-300');
    }
}
</script>
@endsection
