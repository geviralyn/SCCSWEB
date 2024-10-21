<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css','resources/js/app.js'])
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

    
    </head>
    <body class="bg-white">
        <br>
        <header>
            <nav class="bg-white border-gray-200 px-4 lg:px-6 py-2.5 ms-20 me-20">
                <div class="flex flex-wrap justify-between items-center mx-auto max-screen-xl">
                    <a href="https://flowbite.com" class="flex items-center">
                        <img src="https://flowbite.com/docs/images/logo.svg" class="mr-3 h-6 sm:h-9" alt="Flowbite Logo" />
                        <span class="self-center text-xl font-semibold whitespace-nowrap text-gray-800">Flowbite</span>
                    </a>
                    <div class="flex items-center lg:order-2">
                        <button type="button" class="text-gray-800 hover:bg-gray-100 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-4 lg:px-5 py-2 lg:py-2.5 mr-2" data-modal-target="loginModal" data-modal-toggle="loginModal">
                            Log in
                        </button>
                        <button type="button" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 lg:px-5 py-2 lg:py-2.5 mr-2" data-modal-target="registerModal" data-modal-toggle="registerModal">
                           Registration
                        </button>
                    </div>
                </div>
            </nav>
        </header>
        
                <!-- Modal Login -->
                <div id="loginModal" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal md:h-full" aria-hidden="true">
                    <div class="relative p-4 w-full h-full max-w-md md:h-auto">
                        <div class="relative bg-white rounded-lg shadow">
                            <div class="flex justify-between items-start p-4 border-b rounded-t">
                                <h3 class="text-xl font-semibold text-gray-900">Login</h3>
                                <button type="button" class="text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="loginModal">
                                    <span class="sr-only">Close modal</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9.293l4.293-4.293 1.414 1.414L11.414 10l4.293 4.293-1.414 1.414L10 11.414l-4.293 4.293-1.414-1.414L8.586 10 4.293 5.707 5.707 4.293 10 8.586z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                            <div class="p-6 space-y-6">
                                <form action="{{ route('login') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="email" id="email" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="you@example.com">
                                    </div>
                                    <div class="mb-6">
                                        <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                                        <input type="password" name="password" id="password" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="••••••••">
                                    </div>
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-md py-2">Login</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Register -->
                <div id="registerModal" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 w-full md:inset-0 h-modal md:h-full" aria-hidden="true">
                    <div class="relative p-4 w-full h-full max-w-md md:h-auto">
                        <div class="relative bg-white rounded-lg shadow">
                            <div class="flex justify-between items-start p-4 border-b rounded-t">
                                <h3 class="text-xl font-semibold text-gray-900">Registration</h3>
                                <button type="button" class="text-gray-400 hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="registerModal">
                                    <span class="sr-only">Close modal</span>
                                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9.293l4.293-4.293 1.414 1.414L11.414 10l4.293 4.293-1.414 1.414L10 11.414l-4.293 4.293-1.414-1.414L8.586 10 4.293 5.707 5.707 4.293 10 8.586z" clip-rule="evenodd"></path></svg>
                                </button>
                            </div>
                            <div class="p-6 space-y-6">
                                <form action="{{ route('register') }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Name</label>
                                        <input type="text" name="name" id="name" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="Your Name">
                                    </div>
                                    <div class="mb-4">
                                        <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="email" id="email" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="you@example.com">
                                    </div>
                                    <div class="mb-6">
                                        <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password</label>
                                        <input type="password" name="password" id="password" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="••••••••">
                                    </div>
                                    <div class="mb-6">
                                        <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-700">Confirm Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" required class="block w-full p-2 border border-gray-300 rounded-md" placeholder="••••••••">
                                    </div>
                                    <div class="mb-6">
                                        <x-input-label for="role" :value="__('Register as')" />
                                        <select id="role" name="role" class="block mt-1 w-full" required>
                                            <option value="siswa">Siswa</option>
                                            <option value="guru">Guru</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                    </div>
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-md py-2">Register</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                
            <div class="py-8 px-4 mx-auto max-screen ms-20 lg:py-16 ">
                <div class="max-w-screen-lg text-gray-600 sm:text-lg">
                    <h2 class="mb-4 text-4xl tracking-tight font-bold text-gray-900">Layanan Pengaduan Masyarakat SMK Pesat IT XPRO <span class="font-extrabold">200.000+</span> Aduan yang Sudah dilayani</h2>
                    <p class="mb-4 font-light">Track work across the enterprise through an open, collaborative platform. Link issues across Jira and ingest data from other software development tools, so your IT support and operations teams have richer contextual information to rapidly respond to requests, incidents, and changes.</p>
                    <p class="mb-4 font-medium">Deliver great service experiences fast - without the complexity of traditional ITSM solutions. Accelerate critical development work, eliminate toil, and deploy changes with ease.</p>
                </div>
            </div>
  

        <section class="bg-white">
            <div class="py-8 px-4 mx-auto max-screen lg:py-2 ms-20 me-20 ">
                <div class="grid gap-3 lg:grid-cols-4">
                    <article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md">
                        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"><a href="#">How to quickly deploy a static website</a></h2>
                        <p class="mb-5 font-light text-gray-500">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                    </article> 
                    <article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md">
                        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"><a href="#">Our first project with React</a></h2>
                        <p class="mb-5 font-light text-gray-500">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                    </article>      
                    <article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md">
                        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"><a href="#">Our first project with React</a></h2>
                        <p class="mb-5 font-light text-gray-500">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                    </article>    
                    <article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md">
                        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900"><a href="#">Our first project with React</a></h2>
                        <p class="mb-5 font-light text-gray-500">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                    </article>                
                </div>  
            </div>
          </section>
          
          
    </body>
</html>


{{-- @if (Route::has('login'))
<nav class="-mx-3 flex flex-1 justify-end">
    @auth
        <a
            href="{{ url('/dashboard') }}"
            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
        >
            Dashboard
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
        >
            Log in
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
            >
                Register
            </a>
        @endif
    @endauth
</nav>
@endif --}}