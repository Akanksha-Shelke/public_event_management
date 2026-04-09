@extends('admin.layout')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-500">Team Overview</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-950">People running your events</h3>
                    <p class="mt-1 text-sm text-slate-600">Keep a clear roster of managers, coordinators, and support staff with their roles and contacts.</p>
                </div>
                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ $teamMembers->count() }} members</span>
            </div>

            <div class="mt-6 divide-y divide-slate-100 border border-slate-100 rounded-2xl">
                @forelse($teamMembers as $member)
                    <div class="flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-base font-semibold text-slate-900">{{ $member->name }}</p>
                                <p class="text-sm text-slate-600">{{ $member->role }}</p>
                                @if($member->responsibilities)
                                    <p class="mt-1 text-xs text-slate-500">{{ $member->responsibilities }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-sm text-slate-600">
                            @if($member->email)
                                <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1">{{ $member->email }}</span>
                            @endif
                            @if($member->phone)
                                <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1">{{ $member->phone }}</span>
                            @endif
                            <form action="{{ route('admin.teams.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove this team member?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-500 px-3 py-1 text-xs font-semibold text-white transition hover:bg-rose-600">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-6 text-sm text-slate-500">No team members yet. Add your first manager on the right.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-600">Add Team Member</p>
            <h4 class="mt-2 text-xl font-black text-slate-950">Invite someone to manage</h4>
            <p class="mt-1 text-sm text-slate-600">Assign roles like Event Lead, Operations, Support, or Logistics.</p>

            <form action="{{ route('admin.teams.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="role">Role</label>
                    <input type="text" id="role" name="role" placeholder="e.g. Event Lead, Logistics, Support" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" required>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email (optional)</label>
                        <input type="email" id="email" name="email" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700" for="phone">Phone (optional)</label>
                        <input type="text" id="phone" name="phone" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                    </div>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="responsibilities">Responsibilities</label>
                    <textarea id="responsibilities" name="responsibilities" rows="3" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" placeholder="Brief notes on what this team member handles"></textarea>
                </div>
                <button type="submit" class="w-full rounded-full bg-[linear-gradient(135deg,#0891b2_0%,#0f766e_100%)] px-6 py-3 text-sm font-semibold text-white shadow-[0_12px_30px_rgba(8,145,178,0.28)] transition hover:-translate-y-0.5 hover:shadow-[0_16px_36px_rgba(8,145,178,0.34)]">Add Team Member</button>
            </form>
        </section>
    </div>
@endsection
