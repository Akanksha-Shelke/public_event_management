<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-50">
    <!-- Soft glow background accents -->
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-32 top-10 h-72 w-72 rounded-full bg-emerald-500/30 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>
        <div class="absolute bottom-[-6rem] left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-purple-500/25 blur-[120px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#ffffff15,transparent_45%),radial-gradient(circle_at_bottom_right,#ffffff10,transparent_40%)]"></div>
    </div>

    <header class="relative mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-6 lg:px-10">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/10 backdrop-blur">
                <span class="text-lg font-black tracking-tight">PE</span>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.22em] text-slate-300">Public Event</p>
                <p class="text-sm font-semibold text-white">Management Platform</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 justify-end">
            <a href="{{ route('admin.login') }}" class="rounded-full bg-emerald-400 px-5 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-emerald-300">Admin Login</a>
            <a href="{{ route('admin.register') }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">Admin Register</a>
            <a href="{{ route('coordinator.login') }}" class="rounded-full bg-orange-400 px-4 py-2.5 text-sm font-semibold text-slate-900 transition hover:bg-orange-300">Coordinator Login</a>
            <a href="{{ route('coordinator.register') }}" class="rounded-full border border-orange-200/60 bg-orange-50/80 px-4 py-2.5 text-sm font-semibold text-orange-900 transition hover:border-orange-300 hover:bg-orange-100">Coordinator Register</a>
            <a href="{{ route('participant.winners') }}" class="rounded-full border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">View Winners</a>
        </div>
    </header>

    <main class="relative flex min-h-[calc(100vh-104px)] items-center px-6 pb-16 lg:px-10">
        <div class="mx-auto grid w-full max-w-6xl items-center gap-12 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="space-y-6 text-left">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200 ring-1 ring-white/10 backdrop-blur">Event Intelligence</p>
                <h1 class="text-4xl font-black leading-tight tracking-tight text-white lg:text-6xl">Welcome To Public Event Management</h1>
                <p class="max-w-xl text-lg text-slate-200/90">Coordinate teams, publish events, and monitor participants from a single admin cockpit. Modern security, clean workflows, and real-time oversight built-in.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.login') }}" class="rounded-full bg-emerald-400 px-6 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-emerald-500/30 transition hover:-translate-y-0.5 hover:bg-emerald-300">Start as Admin</a>
                    <a href="{{ route('admin.register') }}" class="rounded-full border border-white/25 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:border-white/50 hover:bg-white/10">Create Admin Account</a>
                    <a href="{{ route('coordinator.login') }}" class="rounded-full bg-orange-400 px-6 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-orange-500/30 transition hover:-translate-y-0.5 hover:bg-orange-300">Coordinator Login</a>
                    <a href="{{ route('coordinator.register') }}" class="rounded-full border border-orange-200/60 bg-orange-50/90 px-6 py-3 text-sm font-semibold text-orange-900 shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 hover:border-orange-300 hover:bg-orange-100">Coordinator Register</a>
                    <a href="{{ route('participant.winners') }}" class="rounded-full border border-white/25 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:border-white/50 hover:bg-white/10">See Winners</a>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -left-6 -top-6 h-16 w-16 rounded-3xl border border-white/10 bg-white/5 backdrop-blur"></div>
                <div class="absolute -right-4 bottom-4 h-14 w-14 rounded-2xl border border-white/10 bg-white/5 backdrop-blur"></div>
                <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-white/5 p-6 shadow-[0_30px_80px_-24px_rgba(0,0,0,0.5)] backdrop-blur">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-200/80">
                        <span>Live Overview</span>
                        <span class="rounded-full bg-emerald-400/90 px-3 py-1 text-[11px] font-bold text-slate-900">Secure</span>
                    </div>
                    <div class="mt-4 grid gap-4 text-slate-100">
                        <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                            <p class="text-sm text-slate-200/80">Upcoming Events</p>
                            <p class="text-3xl font-black text-white">12</p>
                            <div class="mt-2 h-1.5 rounded-full bg-white/10">
                                <div class="h-full w-4/6 rounded-full bg-emerald-400"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                                <p class="text-slate-200/70">Active Coordinators</p>
                                <p class="text-2xl font-bold text-white">34</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                                <p class="text-slate-200/70">Participants</p>
                                <p class="text-2xl font-bold text-white">420</p>
                            </div>
                        </div>
                        <div class="rounded-2xl bg-gradient-to-r from-emerald-400/90 to-cyan-400/90 p-4 text-slate-900 shadow-lg">
                            <p class="text-xs font-bold uppercase tracking-[0.18em]">Instant Access</p>
                            <p class="mt-2 text-lg font-black">Log in to publish your next event.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
