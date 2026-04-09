<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Admin Dashboard' }} - Public Event Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen overflow-hidden bg-sky-50 text-slate-900">
    @php
        $adminProfile = auth('admin')->user();
        $profileName = $adminProfile->organization_name ?? 'Admin';
        $profileEmail = $adminProfile->email ?? 'admin@example.com';
        $profileInitial = strtoupper(substr($profileName, 0, 1));
        $currentPage = $currentPage ?? 'overview';
    @endphp

    <div class="flex h-screen overflow-hidden">
        <aside class="hidden h-screen w-72 shrink-0 bg-[linear-gradient(180deg,#31465b_0%,#2b3f53_55%,#243748_100%)] text-white lg:flex lg:flex-col">
            <div class="border-b border-white/10 px-6 py-6">
                <p class="text-xs font-bold uppercase tracking-[0.35em] text-slate-200">Admin Panel</p>
                <h1 class="mt-3 text-2xl font-black">Event Management</h1>
                <p class="mt-2 text-sm leading-6 text-slate-300">Manage every part of the platform with a clear operational workflow.</p>
            </div>

            <nav class="flex-1 px-4 py-6">
                <p class="px-3 text-xs font-semibold uppercase tracking-[0.25em] text-slate-300/80">Navigation</p>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'overview' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Overview</span></a>
                    <a href="{{ route('admin.create-event') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'create-event' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Create Event</span></a>
                    <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'events' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Event History</span></a>
                    <a href="{{ route('admin.coordinators.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'coordinators' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Coordinators</span></a>
                    <a href="{{ route('admin.participants.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'participants' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Participants</span></a>
                    <a href="{{ route('admin.winners.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'winners' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Winners</span></a>
                    <a href="{{ route('admin.teams.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'teams' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Team</span></a>
                    <a href="{{ route('admin.organizations.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ $currentPage === 'organizations' ? 'bg-[#3a5168] text-white shadow-lg ring-1 ring-white/10' : 'text-slate-100 hover:bg-white/10' }}"><span>Organizations</span></a>
                </div>
            </nav>

            <div class="border-t border-white/10 px-6 py-5">
                <div class="rounded-3xl bg-white/10 p-4 backdrop-blur-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Signed in as</p>
                    <p class="mt-3 text-base font-bold text-white">{{ $profileName }}</p>
                    <p class="mt-1 text-sm text-slate-300">{{ $profileEmail }}</p>
                </div>
            </div>
        </aside>

        <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
            <header class="shrink-0 border-b border-sky-200 bg-white/90 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-6 py-4 lg:px-8">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.28em] text-cyan-700">Admin Workspace</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">{{ $pageTitle ?? 'Dashboard' }}</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="hidden items-center gap-3 rounded-full border border-sky-200 bg-sky-50 px-3 py-2 sm:flex">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-cyan-700 text-sm font-bold text-white">{{ $profileInitial }}</div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $profileName }}</p>
                                <p class="text-xs text-slate-500">{{ $profileEmail }}</p>
                            </div>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-full bg-rose-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-600">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="min-h-0 flex-1 overflow-y-auto px-6 py-8 lg:px-8">
                @if(session('success'))
                    <div class="mb-6 rounded-3xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-6 rounded-3xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-700">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tableBlocks = document.querySelectorAll('[data-table-tools]');

            tableBlocks.forEach(function (block) {
                const table = block.querySelector('table');
                const tbody = table?.querySelector('tbody');

                if (!table || !tbody) {
                    return;
                }

                const rows = Array.from(tbody.querySelectorAll('tr')).filter(function (row) {
                    return !row.hasAttribute('data-empty-row');
                });

                if (!rows.length) {
                    return;
                }

                const searchInput = block.querySelector('[data-table-search]');
                const pageSizeSelect = block.querySelector('[data-table-page-size]');
                const info = block.querySelector('[data-table-info]');
                const pagination = block.querySelector('[data-table-pagination]');
                const sortableHeaders = Array.from(table.querySelectorAll('th[data-sortable]'));
                const emptyMessage = block.dataset.emptyMessage || 'No records found.';

                let filteredRows = [...rows];
                let currentPage = 1;
                let pageSize = Number(pageSizeSelect?.value || 5);
                let sortColumn = null;
                let sortDirection = 'asc';

                const emptyRow = document.createElement('tr');
                emptyRow.setAttribute('data-generated-empty-row', 'true');
                emptyRow.innerHTML = '<td colspan="' + table.querySelectorAll('thead th').length + '" class="px-4 py-6 text-sm text-slate-500">' + emptyMessage + '</td>';

                function getCellValue(row, columnIndex) {
                    const cell = row.children[columnIndex];

                    if (!cell) {
                        return '';
                    }

                    return (cell.dataset.sortValue || cell.textContent || '').trim();
                }

                function normalizeValue(value, type) {
                    if (type === 'number') {
                        const numeric = Number(String(value).replace(/[^0-9.-]/g, ''));
                        return Number.isNaN(numeric) ? 0 : numeric;
                    }

                    if (type === 'date') {
                        const timestamp = Date.parse(value);
                        return Number.isNaN(timestamp) ? 0 : timestamp;
                    }

                    return String(value).toLowerCase();
                }

                function applyFilters() {
                    const searchTerm = (searchInput?.value || '').trim().toLowerCase();

                    filteredRows = rows.filter(function (row) {
                        return row.textContent.toLowerCase().includes(searchTerm);
                    });

                    if (sortColumn !== null) {
                        const header = sortableHeaders.find(function (item) {
                            return Number(item.dataset.columnIndex) === sortColumn;
                        });
                        const type = header?.dataset.sortType || 'text';

                        filteredRows.sort(function (a, b) {
                            const valueA = normalizeValue(getCellValue(a, sortColumn), type);
                            const valueB = normalizeValue(getCellValue(b, sortColumn), type);

                            if (valueA < valueB) {
                                return sortDirection === 'asc' ? -1 : 1;
                            }

                            if (valueA > valueB) {
                                return sortDirection === 'asc' ? 1 : -1;
                            }

                            return 0;
                        });
                    }

                    renderRows();
                }

                function renderRows() {
                    const totalRows = filteredRows.length;
                    const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));
                    currentPage = Math.min(currentPage, totalPages);

                    tbody.innerHTML = '';

                    if (!totalRows) {
                        tbody.appendChild(emptyRow);
                        if (info) {
                            info.textContent = '0 results';
                        }
                        renderPagination(totalPages);
                        return;
                    }

                    const start = (currentPage - 1) * pageSize;
                    const visibleRows = filteredRows.slice(start, start + pageSize);

                    visibleRows.forEach(function (row) {
                        tbody.appendChild(row);
                    });

                    if (info) {
                        info.textContent = 'Showing ' + (start + 1) + '-' + (start + visibleRows.length) + ' of ' + totalRows;
                    }

                    renderPagination(totalPages);
                }

                function renderPagination(totalPages) {
                    if (!pagination) {
                        return;
                    }

                    pagination.innerHTML = '';

                    const previousButton = document.createElement('button');
                    previousButton.type = 'button';
                    previousButton.textContent = 'Prev';
                    previousButton.className = 'rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-700 disabled:cursor-not-allowed disabled:opacity-50';
                    previousButton.disabled = currentPage === 1;
                    previousButton.addEventListener('click', function () {
                        currentPage -= 1;
                        renderRows();
                    });
                    pagination.appendChild(previousButton);

                    for (let page = 1; page <= totalPages; page += 1) {
                        const pageButton = document.createElement('button');
                        pageButton.type = 'button';
                        pageButton.textContent = String(page);
                        pageButton.className = page === currentPage
                            ? 'rounded-full bg-cyan-600 px-3 py-1.5 text-xs font-semibold text-white'
                            : 'rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-700';
                        pageButton.addEventListener('click', function () {
                            currentPage = page;
                            renderRows();
                        });
                        pagination.appendChild(pageButton);
                    }

                    const nextButton = document.createElement('button');
                    nextButton.type = 'button';
                    nextButton.textContent = 'Next';
                    nextButton.className = 'rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-cyan-300 hover:text-cyan-700 disabled:cursor-not-allowed disabled:opacity-50';
                    nextButton.disabled = currentPage === totalPages;
                    nextButton.addEventListener('click', function () {
                        currentPage += 1;
                        renderRows();
                    });
                    pagination.appendChild(nextButton);
                }

                sortableHeaders.forEach(function (header, index) {
                    header.dataset.columnIndex = header.dataset.columnIndex || String(index);
                    header.classList.add('cursor-pointer', 'select-none');

                    header.addEventListener('click', function () {
                        const clickedColumn = Number(header.dataset.columnIndex);

                        if (sortColumn === clickedColumn) {
                            sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                        } else {
                            sortColumn = clickedColumn;
                            sortDirection = 'asc';
                        }

                        sortableHeaders.forEach(function (item) {
                            const label = item.dataset.label || item.textContent.replace(/[▲▼]/g, '').trim();
                            item.dataset.label = label;
                            item.textContent = label;
                        });

                        const baseLabel = header.dataset.label || header.textContent.trim();
                        header.dataset.label = baseLabel;
                        header.textContent = baseLabel + (sortDirection === 'asc' ? ' ▲' : ' ▼');

                        applyFilters();
                    });
                });

                searchInput?.addEventListener('input', function () {
                    currentPage = 1;
                    applyFilters();
                });

                pageSizeSelect?.addEventListener('change', function () {
                    pageSize = Number(pageSizeSelect.value || 5);
                    currentPage = 1;
                    renderRows();
                });

                applyFilters();
            });
        });
    </script>
</body>
</html>
