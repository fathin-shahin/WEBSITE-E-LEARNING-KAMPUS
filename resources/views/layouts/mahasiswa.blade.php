<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Mahasiswa')</title>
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
                <a href="{{ route('dashboard.mahasiswa') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('dashboard.mahasiswa') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('dashboard.mahasiswa') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Dashboard</span>
                </a>
                
                <a href="{{ route('mahasiswa.krs.index') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('mahasiswa.krs.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('mahasiswa.krs.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">KRS</span>
                </a>

                <a href="{{ route('mahasiswa.profile.edit') }}" class="flex items-center px-4 py-2 rounded-md transition-colors text-white hover:bg-opacity-80 dark:hover:bg-indigo-700 {{ request()->routeIs('mahasiswa.profile.*') ? 'bg-opacity-70' : '' }}"
                   style="{{ request()->routeIs('mahasiswa.profile.*') ? 'background-color: rgba(253, 172, 172, 0.8);' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-3">Profil Saya</span>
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
                            <a href="{{ route('mahasiswa.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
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
                @yield('content')
            </main>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
