@extends('MasterPage.masterpage')
@section('content')

<style>
    .transition-section {
        transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out;
    }
    textarea::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    textarea::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 3px;
    }
    video, img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<!-- Loading Spinner -->
<div id="loadingSpinner" class="fixed inset-0 bg-gray-800 bg-opacity-50 z-50 flex items-center justify-center hidden">
    <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-white"></div>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 w-[90vw] md:w-[600px] relative">
        <button onclick="closePreviewModal()"
            class="absolute top-2 right-2 text-gray-700 hover:text-red-600 text-xl font-bold">&times;</button>
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Preview</h2>
        <div id="previewModalContent" class="space-y-4 max-h-[60vh] overflow-y-auto text-sm text-gray-700"></div>
        <div class="mt-4 text-right">
            <button onclick="closePreviewModal()"
                class="mr-2 px-4 py-1 text-sm bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
            <button onclick="submitPost()"
                class="px-4 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Submit</button>
        </div>
    </div>
</div>

<div class="w-full max-w-none mx-auto p-6 sm:w-[100vw] md:w-[70vw]">
    <h2 class="font-semibold text-gray-900 text-lg mb-4">Post Video to Pages</h2>

    <!-- STEP 1: Account -->
    <div id="stepAccount" class="max-h-[1000px] overflow-hidden transition-section bg-gray-100 rounded-lg p-4 mb-6">
        <h3 class="font-semibold text-gray-900 mb-2">Choose an account</h3>
        <ul class="divide-y divide-gray-200 border border-gray-200 rounded-md overflow-hidden">
            @foreach ($getuser as $profile)
                <li onclick="selectAccount('{{ $profile['id'] }}', '{{ $profile['name'] }}')"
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
            <button onclick="goBackToAccount()" class="mt-4 text-blue-600 text-xs hover:underline">
                &larr; Back to Accounts
            </button>
        </div>
    </div>

    <!-- STEP 3: Upload Form -->
    <div id="stepForm" class="max-h-0 overflow-hidden transition-section">
        <div class="p-4 bg-gray-100 border border-gray-300 rounded-md">
            <h3 class="font-semibold text-gray-700 mb-2">Add Videos:</h3>
            <div class="bg-gray-300 rounded-t-md flex text-xs font-semibold text-gray-600">
                <button
                    class="flex items-center gap-1 px-3 py-1 border border-gray-400 border-b-0 rounded-t-md bg-gray-200 cursor-default"
                    type="button">
                    <i class="fas fa-link"></i> URLs
                </button>
                <button
                    class="flex items-center gap-1 px-3 py-1 border border-gray-400 border-b-0 rounded-t-md bg-gray-300 font-bold"
                    type="button">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>

            <div class="bg-gray-300 rounded-b-md p-8 flex justify-center">
                <input type="file" id="videoInput" accept="video/*,image/*" multiple hidden
                    onchange="handleFiles(this.files)" />
                <button onclick="document.getElementById('videoInput').click()"
                    class="bg-blue-600 text-white text-xs font-bold px-4 py-1 rounded-md flex items-center gap-1 hover:bg-blue-700">
                    <i class="fas fa-plus fa-xs"></i> Add videos
                </button>
            </div>

            <div id="previewContainer" class="space-y-4 mt-4"></div>
            <button onclick="goBackToPage()" class="mt-6 text-blue-600 text-xs hover:underline">&larr; Back to Pages</button>
        </div>
    </div>

    <!-- Footer Post Bar -->
    <div id="footerPostBar"
        class="hidden fixed bottom-0 left-0 w-full bg-gray-600 bg-opacity-90 text-white flex items-center gap-3 px-4 py-2 text-xs">
        <label class="flex items-center gap-1 cursor-pointer">
            <input type="checkbox" class="w-4 h-4" /> <span>Select All</span>
        </label>
        <span class="bg-gray-700 rounded px-2 py-0.5">0</span>
        <div class="flex-grow"></div>
        <select class="bg-white text-gray-900 text-xs rounded px-2 py-1 outline-none">
            <option>Delay 5 sec</option>
            <option>Delay 10 sec</option>
            <option>Delay 15 sec</option>
        </select>
        <button id="postBtn" onclick="submitPost()"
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

    function selectAccount(id, name) {
        getpage(id);
        slideUp('stepAccount');
        slideDown('stepPage');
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
            console.log(data);
            data.forEach(page => {
                const li = document.createElement('li');
                li.className = 'cursor-pointer hover:bg-gray-200 transition flex items-center justify-between py-2 px-3';
                li.setAttribute('onclick', `selectPage('${page.id}', '${page.name}')`);
                li.innerHTML = `
                    <div class="flex items-center space-x-3">
                        ${page.pictures
                            ? `<img src="/images/page/${page.pictures}" class="w-8 h-8 rounded-full object-cover" alt="${page.name}">`
                            : `<div class="w-8 h-8 rounded-full bg-orange-400 flex items-center justify-center text-white font-semibold text-sm">${page.name.charAt(0).toUpperCase()}</div>`}
                        <span class="text-gray-600 text-sm">${page.name}</span>
                    </div>
                `;
                container.appendChild(li);
            });
        } catch (error) {
            console.error('Error fetching pages:', error);
        }
    }

    function selectPage(id, name) {
        page = id;
        slideUp('stepPage');
        slideDown('stepForm');
        document.getElementById('footerPostBar').classList.remove('hidden');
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

    function handleFiles(files) {
        const container = document.getElementById('previewContainer');
        for (let file of files) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const isVideo = file.type.startsWith("video/");
                const mediaPreview = isVideo
                    ? `<video src="${e.target.result}" controls></video>`
                    : `<img src="${e.target.result}" />`;

                const previewHTML = `
                    <div class="bg-white border border-gray-300 rounded-md p-3 relative">
                        <div class="absolute top-1 right-1 w-4 h-4 bg-red-600 rounded-full flex items-center justify-center cursor-pointer" onclick="this.parentElement.remove()" title="Remove">
                            <span class="text-white text-[10px] font-bold leading-none">&times;</span>
                        </div>
                        <div class="flex gap-3">
                            <div class="flex flex-col items-center w-20">
                                <div class="relative w-16 h-16 rounded-sm overflow-hidden border border-gray-300">${mediaPreview}</div>
                                <div class="mt-2 w-16 h-16 bg-gray-200 border border-gray-300 text-xs text-center flex items-center justify-center rounded-sm font-semibold text-gray-400">
                                    ${isVideo ? 'Thumbnail<br>(optional)' : 'Custom<br />Thumbnail'}
                                </div>
                            </div>
                            <div class="flex-1 flex flex-col">
                                <input type="text" placeholder="Title" class="border border-gray-300 rounded-sm px-2 py-1 text-xs text-gray-700 focus:ring-1 focus:ring-blue-400" />
                                <textarea rows="4" class="mt-1 border border-gray-300 rounded-sm px-2 py-1 text-xs font-mono text-gray-700 resize-none focus:ring-1 focus:ring-blue-400">${file.name}</textarea>
                            </div>
                        </div>
                    </div>`;
                container.insertAdjacentHTML('beforeend', previewHTML);
            };
            reader.readAsDataURL(file);
        }
    }

    async function submitPost() {
        const previews = document.querySelectorAll('#previewContainer .bg-white.border');
        const fileInput = document.getElementById('videoInput');
        const files = fileInput.files;
        const postBtn = document.getElementById('postBtn');

        if (!page) return alert('❗ Please select a page first.');
        if (!files.length) return alert('❗ Please add at least one file.');
        if (previews.length !== files.length) return alert('❗ File mismatch. Try again.');

        postBtn.disabled = true;
        postBtn.innerHTML = 'Posting...';
        showLoading();

        const formData = new FormData();
        formData.append('page_id', page);

        let valid = true;

        previews.forEach((preview, index) => {
            const file = files[index]; // ✅ Now this works
            const title = preview.querySelector('input[type="text"]').value || file.name;
            const desc = preview.querySelector('textarea').value || '';

            if (!file || !(file instanceof File)) {
                alert(`❗ Missing or invalid file for item ${index + 1}`);
                valid = false;
                return;
            }

            formData.append('videos[]', file);
            formData.append('titles[]', title);
            formData.append('descriptions[]', desc);
        });

        if (!valid) return;

        for (let [key, value] of formData.entries()) {
            console.log(`${key}:`, value instanceof File ? value.name : value);
        }

        try {
            const response = await fetch('/api/uploadvideo', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const result = await response.json();
            hideLoading();

            if (response.ok && result.success) {
                alert('✅ Uploaded successfully!');
                console.log(result.data);
            } else {
                console.error(result);
                alert(`❌ Upload failed: ${result.message || 'Unknown error'}`);
            }
        } catch (error) {
            hideLoading();
            console.error(error);
            alert('❌ Network error. Please try again.');
            } finally {
                postBtn.disabled = false;
                postBtn.innerHTML = 'POST <i class="fas fa-arrow-right"></i>';
            }
    }

    function showLoading() {
        document.getElementById('loadingSpinner').classList.remove('hidden');
    }

    function hideLoading() {
        document.getElementById('loadingSpinner').classList.add('hidden');
    }
</script>
@endsection
