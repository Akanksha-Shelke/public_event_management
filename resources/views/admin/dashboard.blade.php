@extends('admin.layout')

@php
    $pageTitle = 'Overview';
    $currentPage = 'overview';
@endphp

@section('content')
    <section class="mb-8">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[28px] bg-gradient-to-br from-cyan-600 to-teal-600 p-6 text-white shadow-[0_20px_60px_rgba(8,145,178,0.25)]">
                <p class="text-sm font-semibold text-cyan-100">Total Events</p>
                <p class="mt-3 text-4xl font-black">{{ $events->count() }}</p>
                <p class="mt-2 text-sm text-cyan-50/85">Active events under your organization.</p>
            </div>
            <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
                <p class="text-sm font-semibold text-violet-700">Coordinators</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $coordinators->count() }}</p>
                <p class="mt-2 text-sm text-slate-500">Registered coordinators available.</p>
            </div>
            <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
                <p class="text-sm font-semibold text-amber-700">Participants</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $participants->count() }}</p>
                <p class="mt-2 text-sm text-slate-500">Participants assigned to your events.</p>
            </div>
            <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
                <p class="text-sm font-semibold text-rose-700">Winners</p>
                <p class="mt-3 text-4xl font-black text-slate-950">{{ $winners->count() }}</p>
                <p class="mt-2 text-sm text-slate-500">Declared results across all events.</p>
            </div>
        </div>
    </section>

@endsection
