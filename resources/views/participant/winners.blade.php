<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Winners - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-50">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-emerald-500/25 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-80 w-80 rounded-full bg-cyan-400/25 blur-[110px]"></div>
        <div class="absolute bottom-[-6rem] left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-purple-500/20 blur-[130px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#ffffff12,transparent_45%),radial-gradient(circle_at_bottom_right,#ffffff0f,transparent_40%)]"></div>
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
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/20">Home</a>
        </div>
    </header>

    <main class="relative mx-auto w-full max-w-5xl px-6 pb-16 lg:px-10">
        <div class="rounded-[30px] border border-white/15 bg-white/5 p-8 shadow-[0_28px_80px_rgba(0,0,0,0.45)] backdrop-blur">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-200">Winners Board</p>
                    <h1 class="mt-2 text-3xl font-black text-white">See who won each event</h1>
                    <p class="mt-1 text-sm text-slate-200/80">Check your event and confirm winners instantly.</p>
                </div>
                <span class="rounded-full bg-emerald-400/90 px-4 py-1 text-xs font-bold text-slate-900 shadow-lg shadow-emerald-500/30">{{ $winners->count() }} total records</span>
            </div>

            <div class="mt-6 space-y-3">
                @forelse($winners as $winner)
                    <div class="flex flex-col gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 text-slate-50 shadow-sm backdrop-blur sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">
                                {{ strtoupper(substr($winner->participant->name ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-base font-semibold text-white">{{ $winner->participant->name ?? 'Participant' }}</p>
                                <p class="text-sm text-emerald-200">{{ $winner->event->name ?? 'Event' }}</p>
                                <p class="text-xs text-slate-300">Result: {{ $winner->result }}</p>
                            </div>
                        </div>
                        <div class="text-right text-sm text-slate-200/80">
                            @if($winner->event && $winner->event->date)
                                <p>{{ \Illuminate\Support\Carbon::parse($winner->event->date)->toFormattedDateString() }}</p>
                            @endif
                            @if($winner->event && $winner->event->location)
                                <p class="text-xs text-slate-400">{{ $winner->event->location }}</p>
                            @endif
                            <a href="{{ route('participant.winners.certificate.download', $winner) }}" class="mt-2 inline-flex rounded-full bg-emerald-500 px-4 py-1.5 text-xs font-semibold text-slate-900 transition hover:bg-emerald-400">
                                Download Certificate
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-slate-200">No winners declared yet. Check back after events conclude.</div>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>
