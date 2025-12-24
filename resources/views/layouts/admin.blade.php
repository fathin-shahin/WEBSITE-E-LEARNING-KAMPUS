<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Sistem Informasi Akademik')</title>
    <link rel="stylesheet" href="{{ asset('css/custom-theme.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Immediately apply dark mode to prevent flash
        if (localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .no-transition { transition: none !important; }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans antialiased transition-colors duration-200" 
      x-data="{ 
          sidebarOpen: localStorage.getItem('sidebarOpen') === 'false' ? false : true,
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              localStorage.setItem('sidebarOpen', this.sidebarOpen);
          }
      }">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="main-sidebar" :class="sidebarOpen ? 'w-64' : 'w-20'" class="text-white transition-all duration-300 ease-in-out flex flex-col flex-shrink-0 relative z-20 no-transition" 
             :style="darkMode ? 'background-color: rgb(31, 41, 55)' : 'background-color: rgb(253, 121, 121)'"
             x-init="setTimeout(() => $el.classList.remove('no-transition'), 100)">
        <script>
            // Immediately set sidebar width to prevent flicker
            if (localStorage.getItem('sidebarOpen') === 'false') {
                document.getElementById('main-sidebar').classList.add('w-20');
            } else {
                document.getElementById('main-sidebar').classList.add('w-64');
            }
        </script>
            
            <!-- Minimize Button (Floating) -->
            <button @click="toggleSidebar()" 
                    class="absolute top-1/2 -right-3 transform -translate-y-1/2 w-6 h-6 bg-white rounded-full shadow-md flex items-center justify-center text-gray-500 hover:text-gray-700 focus:outline-none z-50 transition-colors duration-200"
                    :class="{'rotate-180': !sidebarOpen}"
                    :style="darkMode && 'background-color: rgb(55, 65, 81); color: rgb(209, 213, 219);'">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Logo / Brand -->
            <div class="h-16 flex items-center justify-center transition-colors duration-300 gap-3"
                 :style="darkMode ? 'background-color: rgb(17, 24, 39)' : 'background-color: rgb(240, 100, 100)'">
                <img src="{{ asset('images/logo_untag.png') }}" alt="Logo UNTAG" class="h-10 w-auto transition-all duration-300" :class="sidebarOpen ? 'h-10' : 'h-8'">
                <span x-show="sidebarOpen" x-transition class="font-bold text-sm leading-tight">
                    Sistem Informasi<br>Akademik
                </span>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard.admin') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('dashboard.admin') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('dashboard.admin') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Dashboard</span>
                </a>
                
                <a href="{{ route('mahasiswa.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('mahasiswa.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('mahasiswa.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Mahasiswa</span>
                </a>

                <a href="{{ route('dosen.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('dosen.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('dosen.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Dosen</span>
                </a>

                <a href="{{ route('mata-kuliah.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('mata-kuliah.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('mata-kuliah.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                   <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Mata Kuliah</span>
                </a>

                <a href="{{ route('kelas.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('kelas.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('kelas.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Kelas</span>
                </a>

                <!-- Divider -->
                <div x-show="sidebarOpen" class="my-2 border-t" style="border-color: rgba(255, 255, 255, 0.2);"></div>
                <div x-show="sidebarOpen" class="px-4 py-2 text-xs font-semibold text-white opacity-75">MASTER DATA</div>

                <a href="{{ route('fakultas.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('fakultas.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('fakultas.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Fakultas</span>
                </a>

                <a href="{{ route('program-studi.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('program-studi.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('program-studi.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Program Studi</span>
                </a>
            </nav>

            <!-- Sidebar Footer (Theme Toggle, Logout) -->
            <div class="border-t text-white" style="border-color: rgba(255, 255, 255, 0.2);" :style="darkMode && 'border-color: rgb(75, 85, 99);'">
                <!-- Theme Toggle Switch -->
                <div class="flex items-center justify-center transition-colors hover:bg-white/10 cursor-pointer" 
                     :class="sidebarOpen ? 'p-4' : 'py-4'"
                     @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode); 
                             if (darkMode) document.documentElement.classList.add('dark'); 
                             else document.documentElement.classList.remove('dark');">
                    
                    <!-- Switch Container -->
                    <div class="relative inline-flex items-center h-8 rounded-full w-16 transition-colors duration-200 focus:outline-none shadow-inner"
                         :class="darkMode ? 'bg-indigo-600' : 'bg-gray-200'"
                         :style="!darkMode && 'background-color: rgb(255, 235, 235); box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);'">
                         
                         <!-- Slider Circle -->
                        <span :class="darkMode ? 'translate-x-9' : 'translate-x-1'"
                              class="absolute left-0 inline-flex items-center justify-center w-6 h-6 transform bg-white rounded-full transition-transform duration-200 shadow-md">
                            
                            <!-- Sun Icon (Light Mode) -->
                            <svg x-show="!darkMode" class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>

                            <!-- Moon Icon (Dark Mode) -->
                            <svg x-show="darkMode" class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Logout Button -->
                <div class="px-4 pb-4">
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center px-4 py-2 rounded-md transition-colors text-white"
                                style="background-color: rgb(220, 38, 38);"
                                onmouseover="this.style.backgroundColor = 'rgb(185, 28, 28)';"
                                onmouseout="this.style.backgroundColor = 'rgb(220, 38, 38)';">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span x-show="sidebarOpen" class="ml-3">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
            <header class="h-16 bg-white dark:bg-gray-800 shadow flex justify-end items-center px-6 transition-colors duration-200">
                <!-- User Profile -->
                <div class="flex items-center space-x-4">
                    <div class="relative" x-data="{ profileOpen: false }">
                        <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false" class="flex items-center space-x-2 transition-colors focus:outline-none"
                            style="color: rgb(253, 121, 121);"
                            :style="darkMode && 'color: rgb(165, 180, 252);'"
                            onmouseover="if (!document.documentElement.classList.contains('dark')) { this.style.color = 'rgb(253, 172, 172)'; } else { this.style.color = 'rgb(129, 140, 248)'; }"
                            onmouseout="if (!document.documentElement.classList.contains('dark')) { this.style.color = 'rgb(253, 121, 121)'; } else { this.style.color = 'rgb(165, 180, 252)'; }">
                            @if(Auth::user()->avatar)
                                <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar"
                                     style="border: 2px solid rgb(253, 121, 121);"
                                     :style="darkMode && 'border-color: rgb(75, 85, 99);'">
                            @else
                                <div class="h-8 w-8 rounded-full flex items-center justify-center text-sm font-bold"
                                     style="background-color: rgb(255, 205, 201); color: rgb(253, 121, 121); border: 2px solid rgb(253, 172, 172);"
                                     :style="darkMode && 'background-color: rgb(49, 46, 129); color: rgb(165, 180, 252); border-color: rgb(67, 56, 202);'">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 ml-1 transform transition-transform duration-200" :class="{'rotate-180': profileOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="profileOpen" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-md shadow-lg py-1 z-50 ring-1 ring-black ring-opacity-5 focus:outline-none"
                             style="display: none;">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                Edit Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 dark:bg-gray-900 p-6 transition-colors duration-200">
                <!-- Flash Messages -->
                @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-400 p-4 shadow-sm rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
                @endif
        
                @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-400 p-4 shadow-sm rounded-md">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>
