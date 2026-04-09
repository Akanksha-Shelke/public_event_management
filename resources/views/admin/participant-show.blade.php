@extends('admin.layout')

@php($pageTitle = 'Participant Details')
@php($currentPage = 'participants')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <section class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Participant Profile</p>
                <h3 class="mt-2 text-3xl font-black text-slate-950">{{ $participant->name }}</h3>
                <p class="mt-2 text-sm text-slate-500">Participant ID: {{ $participant->participant_id ?? 'N/A' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.participants.index') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-950">Back to Participants</a>
                <form action="{{ route('admin.participants.destroy', $participant) }}" method="POST" onsubmit="return confirm('Delete this participant?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-full bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-600">Delete Participant</button>
                </form>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Personal Details</p>
            <div class="mt-5 space-y-4 text-sm text-slate-700">
                <div class="rounded-2xl bg-sky-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Name</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->name }}</p>
                </div>
                <div class="rounded-2xl bg-sky-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Age</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->age ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl bg-sky-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Email</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->email }}</p>
                </div>
                <div class="rounded-2xl bg-sky-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Phone</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->phone }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Registration Details</p>
            <div class="mt-5 space-y-4 text-sm text-slate-700">
                <div class="rounded-2xl bg-emerald-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Organization</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->organization_name ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Assigned Event</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->event->name }}</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Event Type</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->event->type }}</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Event Date</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ \Illuminate\Support\Carbon::parse($participant->event->date)->format('d M Y') }}</p>
                </div>
                <div class="rounded-2xl bg-emerald-50 px-4 py-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Event Location</p>
                    <p class="mt-2 text-base font-semibold text-slate-950">{{ $participant->event->location }}</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection