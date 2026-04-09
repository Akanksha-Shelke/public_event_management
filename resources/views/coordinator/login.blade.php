<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Login - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#fff7ed_0%,#ffedd5_45%,#fee2e2_100%)] text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md rounded-[28px] border border-orange-200/70 bg-white/90 p-8 shadow-[0_24px_80px_rgba(154,52,18,0.18)] backdrop-blur">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Coordinator Portal</p>
            <h1 class="mt-4 text-3xl font-black text-slate-900">Coordinator Login</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">Sign in to manage participants, review winners, and continue your event operations.</p>

            @if($errors->any())
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('coordinator.login.submit') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" id="password" name="password" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <button type="submit" class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-orange-600">Login</button>
            </form>

            <div class="mt-6 flex items-center justify-between text-sm">
                <a href="{{ route('coordinator.register') }}" class="font-semibold text-orange-700 hover:text-orange-900">New coordinator?</a>
                <a href="{{ url('/') }}" class="text-slate-500 hover:text-slate-800">Back to home</a>
            </div>
        </div>
    </div>
</body>
</html>
