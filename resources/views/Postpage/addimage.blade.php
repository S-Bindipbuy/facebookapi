@extends('MasterPage.masterpage')
@section('content')
<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div class="w-[80vw] mx-auto">
    <h3 class="font-semibold text-gray-700 mb-4 text-lg">Right Side Images</h3>

    <div class="bg-gray-200 rounded-lg p-4">
        <!-- Upload Button -->
        <div class="bg-gray-300 rounded-md h-24 flex justify-center items-center mb-4">
            <button id="addPhotosBtn"
                class="bg-blue-600 text-white text-xs font-semibold px-4 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center gap-1"
                type="button">
                <i class="fas fa-plus fa-xs"></i> Add photos
            </button>
            <input type="file" id="fileInput" multiple accept="image/*" class="hidden" />
        </div>

        <!-- Image Grid -->
        <div id="imageGrid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-6 gap-2">
            @foreach($showimage as $image)
                <div class="relative w-full aspect-square rounded-md overflow-hidden border border-gray-300">
                    <img src="{{ asset('storage/images/' . $image->filename) }}"
                        alt="Image" class="w-full h-full object-cover" loading="lazy" />
                    <button class="absolute top-1 right-1 bg-red-600 rounded-full w-5 h-5 flex items-center justify-center text-white text-xs font-bold hover:bg-red-700">
                        ×
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    const addPhotosBtn = document.getElementById('addPhotosBtn');
    const fileInput = document.getElementById('fileInput');
    const imageGrid = document.getElementById('imageGrid');

    addPhotosBtn.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', async (event) => {
        const files = event.target.files;
        if (!files.length) return;

        const formData = new FormData();
        for (let file of files) {
            formData.append('images[]', file);
        }

        try {
            const response = await fetch('{{ route("images.upload") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData,
            });

            if (!response.ok) throw new Error('Upload failed.');

            const data = await response.json();

            data.uploaded.forEach(image => {
                const container = document.createElement('div');
                container.className = 'relative w-full aspect-square rounded-md overflow-hidden border border-gray-300';

                const img = document.createElement('img');
                img.src = image.url;
                img.alt = 'Uploaded Image';
                img.className = 'w-full h-full object-cover';
                img.loading = 'lazy';

                const removeBtn = document.createElement('button');
                removeBtn.className = 'absolute top-1 right-1 bg-red-600 rounded-full w-5 h-5 flex items-center justify-center text-white text-xs font-bold hover:bg-red-700';
                removeBtn.innerText = '×';

                container.appendChild(img);
                container.appendChild(removeBtn);
                imageGrid.appendChild(container);
            });

            fileInput.value = '';
        } catch (error) {
            console.error(error);
            alert('Error uploading images.');
        }
    });
</script>
@endsection
