<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coordinator Register - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[linear-gradient(135deg,#fff7ed_0%,#ffedd5_45%,#fee2e2_100%)] text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="max-w-xl w-full rounded-[28px] border border-orange-200/70 bg-white/90 p-8 shadow-[0_24px_80px_rgba(154,52,18,0.18)] backdrop-blur">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-600">Coordinator Portal</p>
            <h1 class="mt-4 text-3xl font-black text-slate-900">Coordinator Registration</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">Create a coordinator account to register participants and manage event entries.</p>
            @if(session('success'))
                <div class="mt-6 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('coordinator.register.submit') }}" method="POST" class="mt-6 grid gap-5">
                @csrf
                <div>
                    <label for="coordinator_name" class="mb-2 block text-sm font-semibold text-slate-700">Coordinator Name</label>
                    <input type="text" id="coordinator_name" name="coordinator_name" value="{{ old('coordinator_name') }}" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <div>
                    <label for="organization_id" class="mb-2 block text-sm font-semibold text-slate-700">Organization</label>
                    @if($organizations->count())
                        <select id="organization_id" name="organization_id" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                            <option value="" disabled @selected(! old('organization_id'))>Select organization</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id ?? ($org->org_id ?? '') }}" @selected(old('organization_id') == ($org->id ?? ($org->org_id ?? '')))>{{ $org->org_id ?? 'ORG' }} - {{ $org->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-slate-500">Don't see yours? Ask an admin to add it under Admin -> Organizations.</p>
                    @else
                        <div class="rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 text-sm text-orange-800">
                            No organizations in list right now. Enter your organization details manually.
                        </div>
                        <div class="mt-4">
                            <label for="organization_name" class="mb-2 block text-sm font-semibold text-slate-700">Organization Name</label>
                            <input type="text" id="organization_name" name="organization_name" value="{{ old('organization_name') }}" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                        </div>
                    @endif
                </div>
                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
                    <select id="status" name="status" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                        <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                        <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div>
                    <label for="phone_no" class="mb-2 block text-sm font-semibold text-slate-700">Contact No (10 digits)</label>
                    <input type="text" id="phone_no" name="phone_no" value="{{ old('phone_no') }}" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <input type="password" id="password" name="password" class="w-full rounded-2xl border border-orange-200 bg-orange-50/60 px-4 py-3 outline-none transition focus:border-orange-400 focus:bg-white" required>
                </div>
                <button type="submit" class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-orange-600">Register</button>
            </form>

            <div class="mt-6 flex items-center justify-between text-sm">
                <a href="{{ route('coordinator.login') }}" class="font-semibold text-orange-700 hover:text-orange-900">Already have an account?</a>
                <a href="{{ url('/') }}" class="text-slate-500 hover:text-slate-800">Back to home</a>
            </div>
        </div>
    </div>
</body>
</html>
