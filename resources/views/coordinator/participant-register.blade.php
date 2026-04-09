<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participant Registration - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#ecfeff_0%,#f0fdf4_45%,#eff6ff_100%)] text-slate-900">
    <div class="mx-auto max-w-6xl px-6 py-10">
        <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
            <section class="rounded-[30px] border border-cyan-100 bg-slate-950 p-8 text-white shadow-[0_30px_90px_rgba(15,23,42,0.28)]">
                <p class="text-sm font-semibold uppercase tracking-[0.35em] text-cyan-300">Coordinator Workspace</p>
                <h1 class="mt-4 text-3xl font-black">Participant Registration</h1>
                <p class="mt-4 text-sm leading-7 text-slate-300">Register participants for currently active events from your organization.</p>

                <div class="mt-8 space-y-4">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Coordinator</p>
                        <p class="mt-2 text-lg font-semibold">{{ $coordinator->coordinator_name }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Organization</p>
                        <p class="mt-2 text-lg font-semibold">{{ $organization?->name ?? $coordinator->organization_name }}</p>
                        <p class="mt-1 text-sm text-slate-300">{{ $organization?->org_id ?? $coordinator->organization_reference }}</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Events</p>
                        <div class="mt-3 space-y-3">
                            @forelse($events as $event)
                                <div class="rounded-2xl border border-white/10 bg-black/10 px-4 py-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="font-semibold">{{ $event->name }}</p>
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $event->registration_status === 'Active' ? 'bg-emerald-400/15 text-emerald-200' : ($event->registration_status === 'Upcoming' ? 'bg-amber-400/15 text-amber-200' : 'bg-rose-400/15 text-rose-200') }}">{{ $event->registration_status }}</span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-300">Date: {{ \Illuminate\Support\Carbon::parse($event->date)->format('d M Y') }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-slate-300">No events available yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-[30px] border border-slate-200 bg-white p-8 shadow-[0_24px_80px_rgba(14,116,144,0.12)]">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-700">Register Entry</p>
                        <h2 class="mt-3 text-3xl font-black text-slate-950">Add Participant</h2>
                    </div>
                    <a href="{{ route('coordinator.dashboard') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-700">View Winners</a>
                </div>

                @if(session('success'))
                    <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('coordinator.register-participant') }}" method="POST" id="participant-form" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Organization</label>
                        <input type="text" value="{{ $organization?->name ?? $coordinator->organization_name }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-700" readonly>
                    </div>

                    <div>
                        <label for="event_id" class="mb-2 block text-sm font-semibold text-slate-700">Event Name</label>
                        <select id="event_id" name="event_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            <option value="">Select event</option>
                            @foreach($events as $event)
                                <option
                                    value="{{ $event->id }}"
                                    data-mode="{{ $event->participation_mode ?? 'solo' }}"
                                    data-limit="{{ $event->group_limit ?? 0 }}"
                                    data-status="{{ $event->registration_status }}"
                                    @selected(old('event_id') == $event->id)
                                >
                                    {{ $event->name }} - {{ $event->registration_status }}
                                </option>
                            @endforeach
                        </select>
                        <p id="event_status_hint" class="mt-2 text-xs text-slate-500">You can select any upcoming or active event.</p>
                    </div>

                    <div id="solo_fields">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Participant ID</label>
                                <input type="text" name="participant_id" value="{{ old('participant_id') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Participant Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Age</label>
                                <input type="number" name="age" value="{{ old('age') }}" min="5" max="100" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                        </div>
                    </div>

                    <div id="group_fields" class="hidden">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900">Group Members</h3>
                            <span id="group_limit_badge" class="rounded-full bg-cyan-100 px-3 py-1 text-xs font-semibold text-cyan-700"></span>
                        </div>
                        <div id="group_members" class="space-y-4"></div>
                    </div>

                    <button type="submit" class="w-full rounded-2xl bg-[linear-gradient(135deg,#0891b2_0%,#0f766e_100%)] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_16px_36px_rgba(8,145,178,0.24)] transition hover:-translate-y-0.5 hover:shadow-[0_20px_42px_rgba(8,145,178,0.32)]">Register Participant</button>
                </form>
            </section>
        </div>
    </div>

    <script>
        (function () {
            const eventSelect = document.getElementById('event_id');
            const soloFields = document.getElementById('solo_fields');
            const groupFields = document.getElementById('group_fields');
            const groupMembers = document.getElementById('group_members');
            const groupBadge = document.getElementById('group_limit_badge');
            const eventStatusHint = document.getElementById('event_status_hint');

            function memberBlock(index) {
                return `
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="mb-4 text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Member ${index}</p>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Participant ID</label>
                                <input type="text" name="participant_id[]" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Participant Name</label>
                                <input type="text" name="name[]" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Age</label>
                                <input type="number" name="age[]" min="5" max="100" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Phone</label>
                                <input type="text" name="phone[]" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                <input type="email" name="email[]" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                            </div>
                        </div>
                    </div>
                `;
            }

            function syncFieldState(container, enabled) {
                const fields = container.querySelectorAll('input, select, textarea');

                fields.forEach((field) => {
                    if (!Object.prototype.hasOwnProperty.call(field.dataset, 'baseRequired')) {
                        field.dataset.baseRequired = field.required ? '1' : '0';
                    }

                    if (enabled) {
                        field.disabled = false;
                        field.required = field.dataset.baseRequired === '1';
                    } else {
                        field.disabled = true;
                        field.required = false;
                    }
                });
            }

            function toggleMode() {
                const option = eventSelect.selectedOptions[0];
                const mode = option ? option.dataset.mode || 'solo' : 'solo';
                const limit = parseInt(option ? option.dataset.limit || '0' : '0', 10);
                const status = option ? option.dataset.status || 'Active' : '';

                if (status) {
                    eventStatusHint.textContent = `Selected event status: ${status}`;
                } else {
                    eventStatusHint.textContent = 'You can select any upcoming or active event.';
                }

                if (mode === 'group') {
                    soloFields.classList.add('hidden');
                    groupFields.classList.remove('hidden');
                    syncFieldState(soloFields, false);
                    groupMembers.innerHTML = '';
                    const count = limit > 0 ? limit : 1;
                    groupBadge.textContent = `${count} member${count > 1 ? 's' : ''} allowed`;
                    for (let i = 0; i < count; i++) {
                        groupMembers.insertAdjacentHTML('beforeend', memberBlock(i + 1));
                    }
                    syncFieldState(groupFields, true);
                } else {
                    soloFields.classList.remove('hidden');
                    groupFields.classList.add('hidden');
                    syncFieldState(soloFields, true);
                    syncFieldState(groupFields, false);
                    groupMembers.innerHTML = '';
                    groupBadge.textContent = '';
                }
            }

            eventSelect.addEventListener('change', toggleMode);
            toggleMode();
        })();
    </script>
</body>
</html>
