@extends('admin.layout')

@php($pageTitle = 'Winners')
@php($currentPage = 'winners')

@section('content')
<section class="rounded-[32px] bg-white p-6 shadow-sm ring-1 ring-sky-200">
    <div class="mb-5">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Winners</p>
        <h3 class="mt-2 text-2xl font-black text-slate-950">Results and winner declaration</h3>
    </div>

    @if($winners->count() > 0)
        <div data-table-tools data-empty-message="No winners match your search." class="space-y-4">
            <div class="flex flex-col gap-3 rounded-2xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <input type="text" data-table-search placeholder="Search winners..." class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100 sm:max-w-sm">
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
                        <th data-sortable class="px-4 py-3 font-semibold">Participant</th>
                        <th data-sortable class="px-4 py-3 font-semibold">Event</th>
                        <th data-sortable class="px-4 py-3 font-semibold">Result</th>
                        <th data-sortable data-sort-type="number" class="px-4 py-3 font-semibold">Rank</th>
                        <th class="px-4 py-3 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($winners as $winner)
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="px-4 py-4 font-semibold text-slate-900">{{ $winner->participant->name }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $winner->event->name }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $winner->result }}</td>
                            <td class="px-4 py-4 text-slate-600">{{ $winner->rank ?? '-' }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.winners.certificate', $winner) }}" target="_blank" class="rounded-full border border-cyan-200 bg-cyan-50 px-4 py-2 text-xs font-semibold text-cyan-700 transition hover:border-cyan-300 hover:bg-cyan-100">Certificate</a>
                                    <form action="{{ route('admin.winners.destroy', $winner) }}" method="POST" onsubmit="return confirm('Delete this winner record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:border-red-300 hover:bg-red-100 hover:text-red-700">Delete Winner</button>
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
        <p class="text-sm text-slate-500">No winners declared yet.</p>
    @endif

    <div class="mt-8 rounded-[28px] bg-sky-50 p-6 ring-1 ring-sky-200">
        <h4 class="text-lg font-bold text-slate-950">Declare Winner</h4>
        <form action="{{ route('admin.declare-winner') }}" method="POST" class="mt-5">
            @csrf
            <div class="grid gap-4 lg:grid-cols-4">
                <div>
                    <label for="event_id" class="mb-2 block text-sm font-semibold text-slate-700">Event</label>
                    <select id="event_id" name="event_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-cyan-500" required>
                        <option value="">Select Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="participant_id" class="mb-2 block text-sm font-semibold text-slate-700">Participant</label>
                    <select id="participant_id" name="participant_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-cyan-500 disabled:bg-slate-100 disabled:text-slate-400" required>
                        <option value="">Select Event First</option>
                        @foreach($participants as $participant)
                            <option value="{{ $participant->id }}" data-event-id="{{ $participant->event_id }}" {{ old('participant_id') == $participant->id ? 'selected' : '' }} hidden>{{ $participant->name }} ({{ $participant->event->name }})</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-slate-500">Only participants registered in the selected event will be shown.</p>
                </div>
                <div>
                    <label for="result" class="mb-2 block text-sm font-semibold text-slate-700">Result</label>
                    <select id="result" name="result" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-cyan-500" required>
                        <option value="">Select Grade</option>
                        <option value="Grade A" {{ old('result') === 'Grade A' ? 'selected' : '' }}>Grade A</option>
                        <option value="Grade B" {{ old('result') === 'Grade B' ? 'selected' : '' }}>Grade B</option>
                        <option value="Grade C" {{ old('result') === 'Grade C' ? 'selected' : '' }}>Grade C</option>
                        <option value="Grade D" {{ old('result') === 'Grade D' ? 'selected' : '' }}>Grade D</option>
                        <option value="Grade E" {{ old('result') === 'Grade E' ? 'selected' : '' }}>Grade E</option>
                        <option value="Grade F" {{ old('result') === 'Grade F' ? 'selected' : '' }}>Grade F</option>
                    </select>
                </div>
                <div>
                    <label for="rank" class="mb-2 block text-sm font-semibold text-slate-700">Rank</label>
                    <input type="number" id="rank" name="rank" value="{{ old('rank') }}" min="1" max="999" placeholder="e.g. 1" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-cyan-500" required>
                </div>
            </div>
            <button type="submit" class="mt-5 rounded-full bg-cyan-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Declare Winner</button>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const eventSelect = document.getElementById('event_id');
        const participantSelect = document.getElementById('participant_id');
        const participantOptions = Array.from(participantSelect.querySelectorAll('option[data-event-id]'));
        const placeholderOption = participantSelect.querySelector('option[value=""]');
        const oldParticipantId = @json(old('participant_id'));

        function filterParticipants() {
            const selectedEventId = eventSelect.value;

            participantSelect.value = '';
            participantSelect.disabled = !selectedEventId;

            if (!selectedEventId) {
                placeholderOption.textContent = 'Select Event First';
                participantOptions.forEach(function (option) {
                    option.hidden = true;
                });
                return;
            }

            let hasVisibleParticipant = false;

            participantOptions.forEach(function (option) {
                const matchesEvent = option.dataset.eventId === selectedEventId;
                option.hidden = !matchesEvent;
                if (matchesEvent) {
                    hasVisibleParticipant = true;
                }
            });

            placeholderOption.textContent = hasVisibleParticipant ? 'Select Participant' : 'No Participants Available';

            if (oldParticipantId) {
                const matchingOption = participantOptions.find(function (option) {
                    return option.value === String(oldParticipantId) && option.dataset.eventId === selectedEventId;
                });

                if (matchingOption) {
                    participantSelect.value = matchingOption.value;
                }
            }
        }

        eventSelect.addEventListener('change', filterParticipants);
        filterParticipants();
    });
</script>
@endsection
