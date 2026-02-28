<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | CampaignFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    @yield('styles')
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#7357d2',
                    },

                },
            },
        }
    </script>
</head>

<body class="flex flex-col min-h-screen text-gray-800 bg-gray-50">



    <main class="flex items-center justify-center flex-1 px-4 py-10">

        <div class="relative w-full max-w-[440px] mx-auto p-5">

            <div
                class="absolute inset-0 bg-gradient-to-br from-[#f3f0ff] via-[#faf9ff] to-[#f0eef9] pointer-events-none">
            </div>
            <div class="absolute w-[700px] h-[700px] bg-indigo-100/40 rounded-full top-[-300px] left-[-200px] blur-3xl">
            </div>
            <div
                class="absolute w-[500px] h-[500px] bg-amber-100/50 rounded-full bottom-[-250px] right-[-100px] blur-3xl">
            </div>

            <div class="relative z-10">
                <div class="flex flex-col items-center mb-8 text-center">
                    <div
                        class="flex items-center gap-2 px-5 py-2 mb-3 border rounded-full shadow-sm bg-white/80 border-white/70">
                        <span class="text-2xl">📬</span>
                        <span class="text-lg font-semibold tracking-tight text-[#2c2646]">Campaign<span
                                class="text-primary">Flow</span></span>
                    </div>
                    <h1 class="text-3xl font-light tracking-tight text-[#2e2a3c]">Email marketing<span
                            class="font-medium text-primary"> . log in</span></h1>
                    <p class="mt-2 text-sm tracking-wide text-[#6a6380]">intelligent outreach, simple dashboard</p>
                </div>

                <div
                    class="w-full p-8 transition-all duration-300 border bg-white/90 backdrop-blur-sm border-white/80 card-soft rounded-3xl">

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="space-y-2">
                            <label for="email"
                                class="font-medium tracking-wide text-[#4c4763] flex items-center gap-1.5">
                                <span>📧</span> Email
                            </label>
                            <div class="relative">
                                <input id="email" type="email" name="email" placeholder="Enter Your Email"
                                    value="{{ old('email') }}" required autofocus
                                    class="w-full bg-[#f5f2ff] border border-[#dfdaf2] rounded-2xl py-3.5 px-5 text-[#1a1730] placeholder:text-[#9f98c0] text-sm outline-none transition-all duration-200 focus:border-primary focus:ring-2 focus:ring-primary/15 hover:border-[#b7abdf]">
                                <div
                                    class="absolute right-4 top-2/3 -translate-y-1/2 w-5 h-5 bg-[#e4defa] rounded-full flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-primary"></div>
                                </div>
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <label for="password"
                                    class="font-medium tracking-wide text-[#4c4763] flex items-center gap-1.5">
                                    <span>🔐</span> password
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                        class="text-xs text-[#8982ab] hover:text-primary transition-colors underline-offset-2 underline decoration-[#d8d2ee]">forgot?</a>
                                @endif
                            </div>



                            <div class="relative">
                                <input id="password" type="password" name="password" required
                                    placeholder="Enter Your Password"
                                    class="w-full bg-[#f5f2ff] border border-[#dfdaf2] rounded-2xl py-3.5 px-5 text-[#1a1730] placeholder:text-[#9f98c0] text-sm outline-none transition-all duration-200 focus:border-primary focus:ring-2 focus:ring-primary/15 hover:border-[#b7abdf] tracking-widest">
                                <button type="button" onclick="togglePassword()"
                                    class="absolute right-4 top-2/3 -translate-y-1/2 text-xs text-[#b1a9cf]">
                                    <i class="fa-solid fa-eye text-primary" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input id="remember_me" type="checkbox" name="remember"
                                    class="w-4 h-4 rounded border-[#b7abd4] bg-white text-primary focus:ring-primary/30 transition-all accent-primary">
                                <span class="text-xs text-[#6a6380] group-hover:text-[#4a4465]">remember this
                                    device</span>
                            </label>
                        </div>

                        <button type="submit"
                            class="w-full mt-6 text-white font-semibold tracking-wide py-3.5 px-5 rounded-2xl shadow-lg shadow-primary/20 transition-all duration-200 hover:scale-[1.01] active:scale-[0.99] border border-white/20 flex items-center justify-center gap-3 group bg-gray-800">
                            <span>access dashboard</span> <span
                                class="text-lg transition-transform group-hover:translate-x-1">→</span> </button>
                    </form>

                </div>

                <div class="text-[#a8a1c0] text-[11px] flex justify-between mt-6 px-2">
                    <span>© 2025 · email marketing platform</span>
                    <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                        all
                        systems good</span>
                </div>
            </div>
        </div>



    </main>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function togglePassword() {
            const password = $('#password');
            const eyeIcon = $('#eyeIcon');

            if (password.attr('type') === 'password') {
                password.attr('type', 'text');
                eyeIcon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                password.attr('type', 'password');
                eyeIcon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        }
    </script>


</body>

</html>
