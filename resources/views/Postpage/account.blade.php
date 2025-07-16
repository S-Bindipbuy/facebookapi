@extends('MasterPage.masterpage')
@section('content')
    <title>Facebook Accounts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

    <!-- Main Wrapper -->
    <div class="w-full md:w-[90%] lg:w-[70%] mx-auto mt-6 text-sm">

        <h3 class="text-base font-bold text-gray-900 mb-3 text-center">Facebook Accounts</h3>

        <!-- Help Section -->
        <div class="border border-yellow-300 bg-yellow-50 p-4 mb-6 leading-tight text-gray-700 rounded">
            <div class="mb-2 font-semibold">How to Connect Facebook Account:</div>
            <div class="mb-1">
                Default App:
                <span class="inline-flex items-center ml-1 text-red-600">
                    <i class="fas fa-square-full fa-[8px] mr-1"></i>
                    <a class="underline text-blue-700 hover:text-blue-900" href="https://youtu.be/luWQdUipxhg"
                        target="_blank">
                        https://youtu.be/luWQdUipxhg
                    </a>
                </span>
            </div>
            <div>
                Access Token:
                <span class="inline-flex items-center ml-1 text-red-600">
                    <i class="fas fa-square-full fa-[8px] mr-1"></i>
                    <a class="underline text-blue-700 hover:text-blue-900" href="https://youtu.be/I5jVz6bDZJ4"
                        target="_blank">
                        https://youtu.be/I5jVz6bDZJ4
                    </a>
                </span>
            </div>
        </div>

        <!-- Account List -->
        <div class="bg-gray-100 rounded-md p-5 text-gray-700">
            <div class="mb-3 font-semibold border-b border-gray-300 pb-1">
                Authorized Facebook Accounts:
            </div>

            <ul>
                @foreach ($profileshow as $profile)
                    <li class="flex items-center justify-between border-b border-gray-300 py-2">
                        <div class="flex items-center space-x-3">
                            <img class="w-8 h-8 rounded-full object-cover"
                                src="{{ asset('images/profile/' . $profile['pictures']) }}" alt="Profile Image" />
                            <span class="text-gray-600 text-sm">{{ $profile['name'] }}</span>
                        </div>

                        <!-- Delete Form -->
                        <form action="/deleteaccount" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $profile['id'] }}">
                            <button type="submit" title="Disconnect">
                                <svg width="14" height="14" class="text-red-600 fill-current hover:text-red-800"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                    <path
                                        d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                                </svg>
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>




            <!-- Add New Button -->
            <div class="mt-4 text-center">
                <button onclick="document.getElementById('addModal').classList.remove('hidden')"
                    class="bg-blue-700 text-white text-xs px-4 py-1 rounded-md hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <i class="fas fa-plus mr-1 text-xs"></i>
                    Add New
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div id="addModal"
        class="hidden fixed inset-0 z-50 bg-black bg-opacity-30 backdrop-blur-sm flex items-center justify-center min-h-screen">
        <div class="bg-white rounded-md p-6 w-[90%] max-w-md shadow-xl max-h-[90vh] overflow-y-auto relative">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-semibold text-gray-700">Connect New Facebook Account</h2>
                <button onclick="document.getElementById('addModal').classList.add('hidden')"
                    class="text-red-600 hover:text-red-800 text-sm">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="border border-gray-300 rounded-lg mb-4">
                <!-- Tabs -->
                <div class="flex border-b border-gray-300 text-sm font-semibold">
                    <button type="button" onclick="showTab('defaultApp')" id="tabDefault"
                        class="bg-blue-300 text-blue-800 px-4 py-1 rounded-t-md focus:outline-none">
                        Default App
                    </button>
                    <button type="button" onclick="showTab('accessToken')" id="tabToken"
                        class="text-orange-400 px-4 py-1 rounded-t-md border border-t-0 border-r-0 border-l-0 border-gray-300 focus:outline-none">
                        Access Token
                    </button>
                </div>

                <!-- Default App Form -->
                <form id="defaultApp" class="p-4 text-sm block">
                    <div class="text-center">
                        <button type="submit"
                            class="bg-blue-600 text-white text-xs font-semibold px-4 py-1 rounded flex items-center justify-center mx-auto space-x-1">
                            <i class="fas fa-save text-xs"></i>
                            <span>Connect with Facebook</span>
                        </button>
                    </div>
                </form>

                <!-- Access Token Form -->
                <form id="accessToken" action="/saveaccount" method="POST" class="p-4 text-sm hidden">
                    @csrf
                    <label class="font-semibold block mb-2">Please enter Access Token:</label>
                    <input name="token" type="text" placeholder="Access Token"
                        class="w-full border border-gray-300 rounded px-3 py-2 mb-4 text-xs text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                    <div class="text-center">
                        <button type="submit"
                            class="bg-blue-600 text-white text-xs font-semibold px-4 py-1 rounded flex items-center justify-center mx-auto space-x-1">
                            <i class="fas fa-save text-xs"></i>
                            <span>Save</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript for Tabs & Modal ESC/Click Outside -->
    <script>
        function showTab(tab) {
            const defaultApp = document.getElementById('defaultApp');
            const accessToken = document.getElementById('accessToken');
            const tabDefault = document.getElementById('tabDefault');
            const tabToken = document.getElementById('tabToken');

            if (tab === 'defaultApp') {
                defaultApp.classList.remove('hidden');
                accessToken.classList.add('hidden');
                tabDefault.classList.add('bg-blue-300', 'text-blue-800');
                tabDefault.classList.remove('text-orange-400');
                tabToken.classList.remove('bg-blue-300', 'text-blue-800');
                tabToken.classList.add('text-orange-400');
            } else {
                accessToken.classList.remove('hidden');
                defaultApp.classList.add('hidden');
                tabToken.classList.add('bg-blue-300', 'text-blue-800');
                tabToken.classList.remove('text-orange-400');
                tabDefault.classList.remove('bg-blue-300', 'text-blue-800');
                tabDefault.classList.add('text-orange-400');
            }
        }

        // Close modal with ESC key or clicking outside
        const modal = document.getElementById('addModal');
        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                modal.classList.add('hidden');
            }
        });
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });
    </script>
@endsection
