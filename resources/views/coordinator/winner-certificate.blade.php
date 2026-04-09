<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $winner->participant->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .certificate-shell {
                box-shadow: none !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#eef6ff] px-4 py-8 text-slate-900">
    @php
        $event = $winner->event;
        $participant = $winner->participant;
        $adminName = $event->admin->organization_name ?? 'Organization';
    @endphp

    <div class="no-print mx-auto mb-6 flex max-w-6xl items-center justify-between">
        <a href="{{ route('coordinator.dashboard') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-cyan-300 hover:text-cyan-700">Back to Winners</a>
        <div class="flex items-center gap-3">
            <a href="{{ route('coordinator.winners.certificate.download', $winner) }}" class="rounded-full bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">Download Certificate (PDF)</a>
            <button onclick="window.print()" class="rounded-full bg-cyan-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-700">Print Certificate</button>
        </div>
    </div>

    <div class="certificate-shell mx-auto max-w-6xl rounded-[34px] bg-[linear-gradient(135deg,#0f2f66_0%,#1f4d90_50%,#0b2858_100%)] p-5 shadow-[0_30px_90px_rgba(15,47,102,0.35)]">
        <div class="relative overflow-hidden rounded-[28px] border-[10px] border-[#d7ae4b] bg-white px-8 py-10 sm:px-14 sm:py-14">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute inset-4 rounded-[22px] border border-[#d7ae4b]/60"></div>
                <div class="absolute left-0 top-0 h-40 w-40 rounded-br-[120px] border-b-[10px] border-r-[10px] border-[#f0cc73]"></div>
                <div class="absolute right-0 top-0 h-40 w-40 rounded-bl-[120px] border-b-[10px] border-l-[10px] border-[#f0cc73]"></div>
                <div class="absolute bottom-0 left-0 h-40 w-40 rounded-tr-[120px] border-r-[10px] border-t-[10px] border-[#f0cc73]"></div>
                <div class="absolute bottom-0 right-0 h-40 w-40 rounded-tl-[120px] border-l-[10px] border-t-[10px] border-[#f0cc73]"></div>
            </div>

            <div class="relative text-center">
                <p class="text-[clamp(2.5rem,7vw,6rem)] font-serif font-bold tracking-[0.04em] text-[#15376f]">CERTIFICATE</p>
                <p class="mt-2 text-[clamp(1.2rem,3vw,2.2rem)] font-serif font-semibold uppercase tracking-[0.2em] text-[#c79b3f]">Of Achievement</p>

                <div class="mx-auto mt-5 h-px w-40 bg-[#d7ae4b]"></div>

                <p class="mt-10 text-sm font-semibold uppercase tracking-[0.45em] text-[#b48e42] sm:text-base">This Is Presented To</p>
                <p class="mt-6 font-serif text-[clamp(2.5rem,7vw,5.5rem)] italic leading-none text-[#09193f]">{{ $participant->name }}</p>

                <div class="mx-auto mt-5 h-px w-full max-w-3xl bg-[#bdb6aa]"></div>

                <p class="mt-8 text-xl italic text-slate-700 sm:text-2xl">For outstanding performance in</p>
                <p class="mt-4 font-serif text-[clamp(2rem,5vw,3.75rem)] font-semibold text-[#c79b3f]">{{ $event->name }}</p>

                <div class="mx-auto mt-5 h-px w-full max-w-2xl bg-[#d6d1c7]"></div>

                <p class="mt-5 text-lg text-[#24436f] sm:text-2xl">
                    {{ \Illuminate\Support\Carbon::parse($event->date)->format('d F Y') }}
                    @if($event->location)
                        <span class="px-3 text-[#b48e42]">|</span>
                        {{ $event->location }}
                    @endif
                </p>

                <div class="mx-auto mt-12 grid max-w-3xl gap-6 sm:grid-cols-2">
                    <div class="rounded-[24px] border border-[#dec281] bg-[#fffaf0] px-6 py-5 text-left">
                        <p class="text-xs font-bold uppercase tracking-[0.35em] text-[#a57b2d]">Grade</p>
                        <div class="mt-4 border-b-2 border-[#bda16d] pb-2 text-2xl font-semibold text-[#102a55]">
                            {{ $winner->result }}
                        </div>
                    </div>
                    <div class="rounded-[24px] border border-[#dec281] bg-[#fffaf0] px-6 py-5 text-left">
                        <p class="text-xs font-bold uppercase tracking-[0.35em] text-[#a57b2d]">Rank</p>
                        <div class="mt-4 border-b-2 border-[#bda16d] pb-2 text-2xl font-semibold text-[#102a55]">
                            {{ $winner->rank }}
                        </div>
                    </div>
                </div>

                <div class="mt-14 grid gap-10 sm:grid-cols-2 sm:text-left">
                    <div class="flex flex-col items-center sm:items-start">
                        <div class="w-60 border-b-2 border-slate-400"></div>
                        <p class="mt-3 font-serif text-3xl italic text-[#15376f]">Signature</p>
                        <p class="mt-1 text-lg text-slate-700">Event Director</p>
                    </div>
                    <div class="flex flex-col items-center sm:items-end">
                        <div class="w-60 border-b-2 border-slate-400"></div>
                        <p class="mt-3 font-serif text-3xl italic text-[#15376f]">Signature</p>
                        <p class="mt-1 text-lg text-slate-700">{{ $adminName }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
