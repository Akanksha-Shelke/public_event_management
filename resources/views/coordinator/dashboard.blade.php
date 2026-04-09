<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Dashboard - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="min-h-screen bg-green-50">
        <header class="bg-green-600 text-white p-4">
            <div class="max-w-4xl mx-auto flex justify-between items-center">
                <h1 class="text-2xl font-bold">Coordinator Dashboard</h1>
                <div class="flex space-x-4">
                    <a href="{{ route('coordinator.participant-register') }}" class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-600">Register Participant</a>
                </div>
            </div>
        </header>
        <div class="max-w-4xl mx-auto p-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Winners Section -->
            <div class="bg-white p-6 rounded-lg shadow-lg border border-green-200">
                <h2 class="text-xl font-semibold text-green-800 mb-4">Event Winners</h2>
                @if($winners->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-green-100">
                                    <th class="px-4 py-2 text-left">Participant Name</th>
                                    <th class="px-4 py-2 text-left">Event Name</th>
                                    <th class="px-4 py-2 text-left">Result</th>
                                    <th class="px-4 py-2 text-left">Certificate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($winners as $winner)
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $winner->participant->name }}</td>
                                        <td class="px-4 py-2">{{ $winner->event->name }}</td>
                                        <td class="px-4 py-2">{{ $winner->result }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('coordinator.winners.certificate', $winner) }}" target="_blank" class="inline-flex rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
                                                View Certificate
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600">No winners declared yet. Winners will be announced by the admin.</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
