@extends('admin.layout')

@php($pageTitle = 'Event History')
@php($currentPage = 'events')

@section('content')
<section class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
    <div class="mb-5">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Event History</p>
        <h3 class="mt-2 text-2xl font-black text-slate-950">All managed events</h3>
    </div>
    @if($events->count() > 0)
        <div data-table-tools data-empty-message="No events match your search." class="space-y-4">
            <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <input type="text" data-table-search placeholder="Search events..." class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100 sm:max-w-sm">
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
                        <th data-sortable class="px-4 py-3 font-semibold">Type</th>
                        <th data-sortable class="px-4 py-3 font-semibold">Category</th>
                        <th data-sortable class="px-4 py-3 font-semibold">Location</th>
                        <th data-sortable data-sort-type="date" class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $event->name }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ ucfirst($event->type) }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ ucfirst($event->category) }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $event->location }}</td>
                            <td data-sort-value="{{ $event->date }}" class="px-4 py-4 text-slate-600">{{ \Illuminate\Support\Carbon::parse($event->date)->format('d M Y') }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-full border border-sky-200 bg-sky-50 px-4 py-2 text-xs font-semibold text-sky-700 transition hover:border-sky-300 hover:bg-sky-100">Edit</a>
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event? Participants and winners linked to it will also be removed.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:border-red-300 hover:bg-red-100 hover:text-red-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            <div data-table-pagination class="flex flex-wrap items-center justify-end gap-2"></div>
        </div>
    @else
        <p class="text-sm text-slate-500">No events created yet.</p>
    @endif
</section>
@endsection
