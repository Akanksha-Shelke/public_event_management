<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full p-8 bg-purple-50 rounded-lg shadow-lg border border-purple-200">
            <h1 class="text-2xl font-bold text-center mb-6 bg-gradient-to-r from-purple-500 to-pink-500 bg-clip-text text-transparent">
                Admin Registration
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
            <form action="{{ route('admin.register.submit') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="organization_id" class="block text-purple-700">Organization ID</label>
                    <input type="text" id="organization_id" name="organization_id" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <div class="mb-4">
                    <label for="organization_name" class="block text-purple-700">Organization Name</label>
                    <input type="text" id="organization_name" name="organization_name" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-purple-700">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-purple-700">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-purple-700">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-3 py-2 border border-purple-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
                <button type="submit" class="w-full bg-purple-500 text-white py-2 rounded hover:bg-purple-600">Register</button>
            </form>
            <p class="text-center mt-4">
                <a href="{{ route('admin.login') }}" class="text-purple-600 hover:underline">Already have an account? Login</a>
            </p>
            <p class="text-center mt-2">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Back to Dashboard</a>
            </p>
        </div>
    </div>
</body>
</html>
