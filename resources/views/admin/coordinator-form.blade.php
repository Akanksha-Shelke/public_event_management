@extends('admin.layout')

@php
    $pageTitle = $pageTitle ?? 'Edit Coordinator';
    $currentPage = $currentPage ?? 'coordinators';
@endphp

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.28em] text-cyan-700">Coordinator</p>
                <h3 class="mt-2 text-2xl font-black text-slate-950">Update coordinator details</h3>
                <p class="mt-1 text-sm text-slate-500">Adjust contact info or reset credentials. Leave the password empty to keep it unchanged.</p>
            </div>
            <a href="{{ route('admin.coordinators.index') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">← Back</a>
        </div>

        <div class="rounded-[32px] bg-white p-8 shadow-sm ring-1 ring-sky-200">
            <form id="coordinator-update-form" action="{{ route('admin.coordinators.update', $coordinator) }}" method="POST" class="grid gap-5 md:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label for="coordinator_name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                    <input type="text" id="coordinator_name" name="coordinator_name" value="{{ old('coordinator_name', $coordinator->coordinator_name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                </div>
                <div>
                    <label for="organization_name" class="mb-2 block text-sm font-semibold text-slate-700">Organization</label>
                    <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name', $coordinator->organization_name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                </div>
                <div>
                    <label for="organization_reference" class="mb-2 block text-sm font-semibold text-slate-700">Organization reference</label>
                    <input type="text" id="organization_reference" name="organization_reference" value="{{ old('organization_reference', $coordinator->organization_reference) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                </div>
                <div>
                    <label for="phone_no" class="mb-2 block text-sm font-semibold text-slate-700">Phone</label>
                    <input type="text" id="phone_no" name="phone_no" value="{{ old('phone_no', $coordinator->phone_no) }}" pattern="\d{10}" maxlength="10" inputmode="numeric" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $coordinator->email) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100" required>
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">New password</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current password" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                </div>

                <div class="md:col-span-2 mt-2 flex justify-end">
                    <button type="submit" class="rounded-full bg-[linear-gradient(135deg,#0891b2_0%,#0f766e_100%)] px-6 py-3 text-sm font-semibold text-white shadow-[0_12px_30px_rgba(8,145,178,0.28)] transition hover:translate-y-[-1px] hover:shadow-[0_16px_36px_rgba(8,145,178,0.34)]">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
