@extends('admin.layout')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-500">Organizations</p>
                    <h3 class="mt-2 text-2xl font-black text-slate-950">Available for coordinators</h3>
                    <p class="mt-1 text-sm text-slate-600">IDs and names listed here appear in the coordinator registration dropdown.</p>
                </div>
                <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ $organizations->count() }} listed</span>
            </div>

            <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-100">
                <div data-table-tools data-empty-message="No organizations match your search." class="space-y-4">
                    <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <input type="text" data-table-search placeholder="Search organizations..." class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100 sm:max-w-sm">
                        <div class="flex items-center gap-3">
                            <select data-table-page-size class="rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                                <option value="5">5 / page</option>
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                            </select>
                            <span data-table-info class="text-sm font-semibold text-slate-500"></span>
                        </div>
                    </div>
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50 text-left text-slate-600">
                                <th data-sortable class="px-4 py-3 font-semibold">Org ID</th>
                                <th data-sortable class="px-4 py-3 font-semibold">Name</th>
                                <th data-sortable data-sort-type="number" class="px-4 py-3 font-semibold">Contact No</th>
                                <th data-sortable class="px-4 py-3 font-semibold">Email</th>
                                <th class="px-4 py-3 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($organizations as $organization)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $organization->org_id }}</td>
                                    <td class="px-4 py-3 text-slate-800">{{ $organization->name }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $organization->contact_phone ?? '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $organization->contact_email ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.organizations.destroy', $organization) }}" method="POST" onsubmit="return confirm('Remove this organization?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full bg-rose-500 px-3 py-1 text-xs font-semibold text-white transition hover:bg-rose-600">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr data-empty-row>
                                    <td colspan="5" class="px-4 py-6 text-sm text-slate-500">No organizations yet. Add one using the form on the right.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div data-table-pagination class="flex flex-wrap items-center justify-end gap-2"></div>
                </div>
            </div>
        </section>

        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-600">Add Organization</p>
            <h4 class="mt-2 text-xl font-black text-slate-950">Make it selectable</h4>
            <p class="mt-1 text-sm text-slate-600">Create an organization entry without issuing admin credentials.</p>

            <form action="{{ route('admin.organizations.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="org_id">Organization ID</label>
                    <input type="text" id="org_id" name="org_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" placeholder="e.g. ORG-001" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="name">Organization Name</label>
                    <input type="text" id="name" name="name" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="contact_phone">Contact No</label>
                    <input type="text" id="contact_phone" name="contact_phone" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100" placeholder="e.g. 9876543210">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="contact_email">Contact Email</label>
                    <input type="email" id="contact_email" name="contact_email" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-100">
                </div>
                <button type="submit" class="w-full rounded-full bg-[linear-gradient(135deg,#0891b2_0%,#0f766e_100%)] px-6 py-3 text-sm font-semibold text-white shadow-[0_12px_30px_rgba(8,145,178,0.28)] transition hover:-translate-y-0.5 hover:shadow-[0_16px_36px_rgba(8,145,178,0.34)]">Add Organization</button>
            </form>
        </section>
    </div>
@endsection
