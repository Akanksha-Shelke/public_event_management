<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participant Registration - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-50">
    <!-- background glows -->
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-emerald-500/25 blur-3xl"></div>
        <div class="absolute right-0 top-20 h-80 w-80 rounded-full bg-cyan-400/25 blur-[110px]"></div>
        <div class="absolute bottom-[-6rem] left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-purple-500/20 blur-[130px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,#ffffff12,transparent_45%),radial-gradient(circle_at_bottom_right,#ffffff0f,transparent_40%)]"></div>
    </div>

    <div class="relative mx-auto flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-2xl rounded-3xl border border-white/15 bg-white/5 p-8 shadow-[0_28px_90px_rgba(0,0,0,0.45)] backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-emerald-200">Participant Portal</p>
                    <h1 class="mt-1 text-3xl font-black text-white">Register for an Event</h1>
                    <p class="mt-2 text-sm text-slate-200/80">Choose your event, share your details, and secure your spot.</p>
                </div>
                <a href="{{ url('/') }}" class="rounded-full border border-white/20 px-4 py-2 text-xs font-semibold text-white/90 transition hover:border-white/40 hover:bg-white/10">Back Home</a>
            </div>

            @if(session('success'))
                <div class="mt-6 rounded-2xl border border-emerald-300/60 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mt-6 rounded-2xl border border-red-300/60 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('participant.register.submit') }}" method="POST" class="mt-8 grid gap-5 md:grid-cols-2">
                @csrf
                <div class="md:col-span-2">
                    <label for="participant_id" class="mb-2 block text-sm font-semibold text-slate-200">Participant ID</label>
                    <input type="text" id="participant_id" name="participant_id" value="{{ old('participant_id') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-200">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div>
                    <label for="age" class="mb-2 block text-sm font-semibold text-slate-200">Age</label>
                    <input type="number" id="age" name="age" min="5" max="100" value="{{ old('age') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div>
                    <label for="organization_name" class="mb-2 block text-sm font-semibold text-slate-200">School / College / Organization</label>
                    <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-200">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-200">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                </div>

                <div class="md:col-span-2">
                    <label for="event_id" class="mb-2 block text-sm font-semibold text-slate-200">Select Event</label>
                    <select id="event_id" name="event_id" class="w-full rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white outline-none transition focus:border-emerald-400 focus:bg-white/15" required>
                        <option value="" class="text-slate-900">Choose an event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" class="text-slate-900" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->name }} — {{ \Illuminate\Support\Carbon::parse($event->date)->toFormattedDateString() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex justify-between items-center pt-2">
                    <p class="text-xs text-slate-300">Your details are shared only with the event administrator.</p>
                    <button type="submit" class="rounded-full bg-emerald-400 px-6 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-emerald-500/30 transition hover:-translate-y-0.5 hover:bg-emerald-300">Register Now</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
