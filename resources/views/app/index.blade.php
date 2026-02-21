<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('App Main Index') }}
                </h2>
                <p style="color: #d32f2f; font-size: 12px; font-weight: 700; text-transform: uppercase;">Quality is our
                    Speciality</p>
            </div>
            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    <nav class="flex items-center justify-end gap-4">
                        @auth
                            <div class="flex gap-2">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                    Admin Panel
                                </a>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                                Log in
                            </a>
                        @endauth
                    </nav>
                @endif
                <div class="logo font-extrabold text-2xl text-[#d32f2f]">ROTO</div>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    <div class="mb-8">
                        <h3 class="text-3xl font-extrabold text-[#d32f2f] mb-2">WELCOME TO ROTO</h3>
                        <p class="text-gray-600 max-w-2xl mx-auto">Explore your quality metrics, manage your profile,
                            and oversee application performance from your centralized command center.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
                        <div
                            class="p-8 bg-gray-50 rounded-2xl border border-gray-100 transition-all hover:shadow-lg group">
                            <div
                                class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2-2 0 012-2h2a2-2 0 012 2v10m-6 0a2-2 0 002 2h2a2-2 0 002-2m0 0V5a2-2 0 012-2h2a2-2 0 012 2v14a2-2 0 01-2 2h-2a2-2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Quality Analytics</h4>
                            <p class="text-gray-500 mb-6">Real-time tracking of production quality and speciality
                                metrics.</p>
                            <a href="#" class="inline-flex items-center text-red-600 font-semibold hover:underline">
                                View reports
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <div
                            class="p-8 bg-gray-50 rounded-2xl border border-gray-100 transition-all hover:shadow-lg group">
                            <div
                                class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Admin Center</h4>
                            <p class="text-gray-500 mb-6">Manage users, permissions, and application configurations.</p>
                            <a href="{{ route('admin.dashboard') }}"
                                class="inline-flex items-center text-blue-600 font-semibold hover:underline">
                                Go to Panel
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>