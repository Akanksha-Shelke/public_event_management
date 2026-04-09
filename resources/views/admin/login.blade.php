<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-50">
    <!-- soft background accents to match hero page -->
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-24 top-12 h-72 w-72 rounded-full bg-emerald-500/25 blur-3xl"></div>
        <div class="absolute right-4 top-16 h-80 w-80 rounded-full bg-cyan-400/25 blur-[110px]"></div>
        <div class="absolute bottom-[-6rem] left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-purple-500/20 blur-[130px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#ffffff12,transparent_45%),radial-gradient(circle_at_bottom_right,#ffffff0f,transparent_40%)]"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center px-4 py-10">
        <div class="max-w-md w-full p-8 rounded-2xl bg-white/95 shadow-[0_24px_80px_rgba(0,0,0,0.35)] border border-white/20 backdrop-blur">
            <h1 class="text-2xl font-bold text-center mb-6 bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">
                Admin Login
            </h1>
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
              
                <div class="mb-4">
                    <label for="email" class="block text-purple-700">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-purple-700">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <button type="submit" class="w-full bg-purple-500 text-white py-2 rounded hover:bg-purple-600">Login</button>
            </form>
            <p class="text-center mt-2">
                <a href="{{ url('/') }}" class="text-gray-600 hover:underline">Back to Home</a>
            </p>
        </div>
    </div>
</body>
</html>
