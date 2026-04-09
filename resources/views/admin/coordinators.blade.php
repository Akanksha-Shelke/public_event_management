@extends('admin.layout')

@php($pageTitle = 'Coordinators')
@php($currentPage = 'coordinators')

@section('content')
<section class="space-y-6">
    <div class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
        <div class="mb-5">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Coordinators</p>
            <h3 class="mt-2 text-2xl font-black text-slate-950">Coordinator directory</h3>
            <p class="mt-1 text-sm text-slate-600">Coordinators now self-register from the public site. Admins can view, edit, or remove existing records here.</p>
        </div>
        @if($coordinators->count() > 0)
            <div data-table-tools data-empty-message="No coordinators match your search." class="space-y-4">
                <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <input type="text" data-table-search placeholder="Search coordinators..." class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100 sm:max-w-sm">
                    <div class="flex items-center gap-3">
                        <select data-table-page-size class="rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100">
                            <option value="5">5 / page</option>
                            <option value="10">10 / page</option>
                            <option value="25">25 / page</option>
                        </select>
                        <span data-table-info class="text-sm font-semibold text-slate-500"></span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-slate-500">
                            <th data-sortable class="px-4 py-3 font-semibold">Name</th>
                            <th data-sortable class="px-4 py-3 font-semibold">Organization</th>
                            <th data-sortable data-sort-type="number" class="px-4 py-3 font-semibold">Phone</th>
                            <th data-sortable class="px-4 py-3 font-semibold">Email</th>
                            <th class="px-4 py-3 font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coordinators as $coordinator)
                            <tr class="border-b border-slate-100 last:border-0">
                                <td class="px-4 py-4 font-semibold text-slate-900">{{ $coordinator->coordinator_name }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $coordinator->organization_name }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $coordinator->phone_no }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $coordinator->email }}</td>
                                <td class="px-4 py-4 space-y-2">
                                    <a href="{{ route('admin.coordinators.edit', $coordinator) }}" class="inline-flex w-full justify-center rounded-full border border-cyan-200 bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-700 transition hover:border-cyan-300 hover:bg-cyan-100 hover:text-cyan-800">Edit</a>
                                    <form action="{{ route('admin.coordinators.destroy', $coordinator) }}" method="POST" onsubmit="return confirm('Delete this coordinator?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:border-red-300 hover:bg-red-100 hover:text-red-700">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
                <div data-table-pagination class="flex flex-wrap items-center justify-end gap-2"></div>
            </div>
        @else
            <p class="text-sm text-slate-500">No coordinators registered yet.</p>
        @endif
    </div>
</section>
@endsection
