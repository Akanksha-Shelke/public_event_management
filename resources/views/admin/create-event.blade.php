@extends('admin.layout')

@php
    $isEditing = isset($event);
    $pageTitle = $isEditing ? 'Edit Event' : 'Create Event';
    $currentPage = $isEditing ? 'events' : 'create-event';
    $typeOptions = ['Public', 'School', 'College', 'Corporate', 'Community', 'Private'];
    $categoryOptions = ['Solo', 'Group', 'Cultural', 'Technical', 'Sports', 'Debate', 'Music', 'Dance'];
    $selectedType = old('type', $event->type ?? '');
    $selectedCategory = old('category', $event->category ?? '');
    $selectedParticipation = old('participation_mode', $event->participation_mode ?? 'solo');
@endphp

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="relative overflow-hidden rounded-[38px] bg-white shadow-[0_24px_80px_rgba(14,116,144,0.14)] ring-1 ring-sky-200">
            <div class="absolute -right-12 top-0 h-44 w-44 rounded-full bg-cyan-200/50 blur-3xl"></div>
            <div class="absolute left-8 top-20 h-28 w-28 rounded-full bg-emerald-200/35 blur-3xl"></div>

            <div class="relative border-b border-sky-100 bg-[linear-gradient(135deg,#f0f9ff_0%,#ecfeff_42%,#f8fafc_100%)] px-8 py-9">
                <p class="inline-flex rounded-full border border-cyan-200 bg-white/90 px-4 py-2 text-xs font-bold uppercase tracking-[0.3em] text-cyan-700">{{ $isEditing ? 'Event Update' : 'Event Setup' }}</p>
                <h3 class="mt-4 text-3xl font-black leading-tight text-slate-950">{{ $isEditing ? 'Edit an existing event record' : 'Create a complete event record' }}</h3>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">{{ $isEditing ? 'Update the event details and keep the coordinator registration pipeline in sync.' : 'Add the essential details once and publish the event directly for coordinator use.' }}</p>
            </div>

            <form action="{{ $isEditing ? route('admin.events.update', $event) : route('admin.store-event') }}" method="POST" class="relative p-8">
                @csrf
                @if($isEditing)
                    @method('PUT')
                @endif

                <div class="grid gap-6">
                    <section class="rounded-[30px] border border-sky-100 bg-[linear-gradient(180deg,#f8fdff_0%,#eef9ff_100%)] p-6 shadow-sm">
                        <div class="mb-5 flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-600 text-sm font-black text-white">01</div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.25em] text-cyan-700">Basic Details</p>
                                <h4 class="mt-2 text-xl font-black text-slate-950">Identity of the event</h4>
                            </div>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Event Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $event->name ?? '') }}" placeholder="e.g. Inter College Talent Fest 2026" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                                <p class="mt-2 text-xs text-slate-500">Use a clear name that coordinators and participants will recognize quickly.</p>
                            </div>

                            <div>
                                <label for="type" class="mb-2 block text-sm font-semibold text-slate-700">Type</label>
                                <select id="type" name="type" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                                    <option value="" disabled {{ $selectedType === '' ? 'selected' : '' }}>Select event type</option>
                                    @foreach($typeOptions as $option)
                                        <option value="{{ $option }}" {{ $selectedType === $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                    @if($selectedType && !in_array($selectedType, $typeOptions))
                                        <option value="{{ $selectedType }}" selected>{{ $selectedType }} (current)</option>
                                    @endif
                                </select>
                                <p class="mt-2 text-xs text-slate-500">Pick the audience/institution type for this event.</p>
                            </div>

                            <div>
                                <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Category</label>
                                <select id="category" name="category" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                                    <option value="" disabled {{ $selectedCategory === '' ? 'selected' : '' }}>Select category</option>
                                    @foreach($categoryOptions as $option)
                                        <option value="{{ $option }}" {{ $selectedCategory === $option ? 'selected' : '' }}>{{ $option }}</option>
                                    @endforeach
                                    @if($selectedCategory && !in_array($selectedCategory, $categoryOptions))
                                        <option value="{{ $selectedCategory }}" selected>{{ $selectedCategory }} (current)</option>
                                    @endif
                                </select>
                                <p class="mt-2 text-xs text-slate-500">Examples: Group Dance, Solo Debate, Singing Competition.</p>
                            </div>

                            <div>
                                <label for="participation_mode" class="mb-2 block text-sm font-semibold text-slate-700">Participation Mode</label>
                                <select id="participation_mode" name="participation_mode" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                                    <option value="solo" {{ $selectedParticipation === 'solo' ? 'selected' : '' }}>Solo (one participant per entry)</option>
                                    <option value="group" {{ $selectedParticipation === 'group' ? 'selected' : '' }}>Group (multiple participants per entry)</option>
                                </select>
                                <p class="mt-2 text-xs text-slate-500">Solo shows one participant form to coordinators; Group enables multi-member entry.</p>
                            </div>

                            <div id="group_limit_wrap" class="{{ $selectedParticipation === 'group' ? '' : 'hidden' }}">
                                <label for="group_limit" class="mb-2 block text-sm font-semibold text-slate-700">Group Member Limit</label>
                                <input type="number" id="group_limit" name="group_limit" min="1" value="{{ old('group_limit', $event->group_limit ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" {{ $selectedParticipation === 'group' ? 'required' : '' }}>
                                <p class="mt-2 text-xs text-slate-500">Number of members allowed per group entry.</p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[30px] border border-emerald-100 bg-[linear-gradient(180deg,#f4fffb_0%,#ecfdf5_100%)] p-6 shadow-sm">
                        <div class="mb-5 flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-sm font-black text-white">02</div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-700">Schedule & Venue</p>
                                <h4 class="mt-2 text-xl font-black text-slate-950">Where and when it happens</h4>
                            </div>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div>
                                <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">Location</label>
                                <input type="text" id="location" name="location" value="{{ old('location', $event->location ?? '') }}" placeholder="e.g. City Hall Auditorium" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100" required>
                                <p class="mt-2 text-xs text-slate-500">Mention the exact venue or hosting campus.</p>
                            </div>

                            <div>
                                <label for="date" class="mb-2 block text-sm font-semibold text-slate-700">Event Date</label>
                                <input type="date" id="date" name="date" value="{{ old('date', isset($event) ? \Illuminate\Support\Carbon::parse($event->date)->format('Y-m-d') : '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100" required>
                                <p class="mt-2 text-xs text-slate-500">{{ $isEditing ? 'Update the event date whenever the schedule changes.' : 'Only future dates are allowed for new events.' }}</p>
                            </div>

                            <div>
                                <label for="registration_start_date" class="mb-2 block text-sm font-semibold text-slate-700">Registration Start</label>
                                <input type="date" id="registration_start_date" name="registration_start_date" value="{{ old('registration_start_date', isset($event) && $event->registration_start_date ? \Illuminate\Support\Carbon::parse($event->registration_start_date)->format('Y-m-d') : '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100" required>
                            </div>

                            <div>
                                <label for="registration_end_date" class="mb-2 block text-sm font-semibold text-slate-700">Registration End</label>
                                <input type="date" id="registration_end_date" name="registration_end_date" value="{{ old('registration_end_date', isset($event) && $event->registration_end_date ? \Illuminate\Support\Carbon::parse($event->registration_end_date)->format('Y-m-d') : '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3.5 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100" required>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="mt-8 flex flex-col gap-4 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Coordinator-ready publishing</p>
                        <p class="mt-1 text-sm text-slate-500">After submission, the event is immediately available in coordinator participant registration.</p>
                    </div>
                    <button type="submit" class="rounded-full bg-[linear-gradient(135deg,#0891b2_0%,#0f766e_100%)] px-6 py-3.5 text-sm font-semibold text-white shadow-[0_12px_30px_rgba(8,145,178,0.28)] transition hover:translate-y-[-1px] hover:shadow-[0_16px_36px_rgba(8,145,178,0.34)]">{{ $isEditing ? 'Update Event' : 'Create Event' }}</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const modeSelect = document.getElementById('participation_mode');
            const groupWrap = document.getElementById('group_limit_wrap');
            const groupInput = document.getElementById('group_limit');
            function toggleGroupLimit() {
                if (modeSelect.value === 'group') {
                    groupWrap.classList.remove('hidden');
                    groupInput.required = true;
                } else {
                    groupWrap.classList.add('hidden');
                    groupInput.required = false;
                    groupInput.value = '';
                }
            }
            modeSelect?.addEventListener('change', toggleGroupLimit);
            toggleGroupLimit();
        })();
    </script>
@endsection
