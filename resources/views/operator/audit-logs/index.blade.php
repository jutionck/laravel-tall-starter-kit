@extends('layouts.app')

@section('content')
    <x-ui.page-header title="Audit Log" description="Riwayat aktivitas penting pengguna pada sistem.">
        <x-slot name="breadcrumbs">
            <li class="inline-flex items-center">
                <a href="{{ route('operator.dashboard') }}"
                    class="inline-flex items-center hover:text-primary-600 transition-colors">
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 md:ml-2 font-medium text-gray-800">Audit Log</span>
                </div>
            </li>
        </x-slot>
    </x-ui.page-header>

    {{-- Quick Filter Buttons --}}
    <div class="mb-4 flex flex-wrap items-center gap-2" id="quick-filter-bar">
        <span class="text-sm font-medium text-gray-500">Aksi Cepat:</span>
        @php
            $quickFilters = [
                '24h' => '24 Jam',
                '7d' => '7 Hari',
                '30d' => '30 Hari',
                '90d' => '3 Bulan',
            ];
        @endphp
        @foreach ($quickFilters as $key => $label)
            <button type="button" data-period="{{ $key }}"
                class="quick-filter-btn inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold border transition-colors
                    {{ ($activePeriod ?? '') === $key
                        ? 'bg-primary-600 border-primary-600 text-white shadow-sm'
                        : 'bg-white border-gray-300 text-gray-600 hover:bg-primary-50 hover:border-primary-400 hover:text-primary-700' }}">
                {{ $label }}
            </button>
        @endforeach

        <button type="button" id="clear-period-btn"
            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 transition-colors
                {{ empty($activePeriod) ? 'hidden' : '' }}">
            ✕ Hapus Filter Waktu
        </button>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6">
        <form id="audit-filter-form" method="GET" class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
            <input type="hidden" id="period-input" name="period" value="{{ $activePeriod ?? '' }}">
            <input type="hidden" id="per-page-input" name="per_page" value="{{ $filters['per_page'] ?? 20 }}">
            <div>
                <x-ui.select id="action" name="action" label="Aksi" variant="form" :options="$actionOptions"
                    placeholder="Semua Aksi" :value="(string) ($filters['action'] ?? '')" />
            </div>

            <div>
                <x-ui.select id="user_id" name="user_id" label="Pengguna" variant="form" :options="$userOptions"
                    placeholder="Semua Pengguna" :value="(int) ($filters['user_id'] ?? 0) > 0 ? (string) ($filters['user_id'] ?? '') : ''" />
            </div>

            <div>
                <label for="date_from" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <div class="relative mt-1.5">
                    <input type="text" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                        placeholder="dd/mm/yyyy" autocomplete="off" data-flatpickr readonly
                        class="block w-full rounded-xl border border-gray-300 px-3 py-2.5 pr-10 text-sm cursor-pointer focus:border-primary-500 focus:ring-primary-500/20">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="date_to" class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <div class="relative mt-1.5">
                    <input type="text" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                        placeholder="dd/mm/yyyy" autocomplete="off" data-flatpickr readonly
                        class="block w-full rounded-xl border border-gray-300 px-3 py-2.5 pr-10 text-sm cursor-pointer focus:border-primary-500 focus:ring-primary-500/20">
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label for="search" class="block text-sm font-medium text-gray-700">Pencarian</label>
                <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}"
                    placeholder="Deskripsi / entity / aksi"
                    class="mt-1.5 block w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm focus:border-primary-500 focus:ring-primary-500/20">
            </div>

            <div class="md:col-span-2 lg:col-span-5 flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center rounded-lg border border-primary-600 bg-primary-600 px-4 py-2 text-sm font-medium text-white hover:bg-primary-700">
                    Terapkan Filter
                </button>
                <button type="button" id="reset-btn"
                    class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </button>

                <span id="filter-loading" class="hidden ml-2 flex items-center gap-1.5 text-sm text-gray-500">
                    <svg class="h-4 w-4 animate-spin text-primary-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                    </svg>
                    Memuat...
                </span>
            </div>
        </form>
    </div>

    <div class="mt-6 rounded-2xl border border-gray-200 bg-white overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <div x-data="{ perPage: '{{ $filters['per_page'] ?? 20 }}' }" x-init="$watch('perPage', val => {
                const el = document.getElementById('per-page-input');
                if (el) {
                    el.value = val;
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                }
            })">
                <x-ui.per-page-control :value="(string) ($filters['per_page'] ?? 20)" x-model="perPage" />
            </div>
            <p class="text-sm text-gray-500">
                Total: <span id="audit-total-count" class="font-semibold text-gray-700">{{ $logs->total() }}</span> data
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Waktu
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Pengguna</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Entity
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">IP
                        </th>
                    </tr>
                </thead>
                <tbody id="audit-table-body" class="divide-y divide-gray-100 bg-white">
                    @include('operator.audit-logs._table', ['logs' => $logs])
                </tbody>
            </table>
        </div>

        <div id="audit-pagination" class="border-t border-gray-100 px-4 py-3">
            {{ $logs->links() }}
        </div>
    </div>

    <script>
        (function() {
            const form = document.getElementById('audit-filter-form');
            const tbody = document.getElementById('audit-table-body');
            const paginationEl = document.getElementById('audit-pagination');
            const loading = document.getElementById('filter-loading');
            const periodInput = document.getElementById('period-input');
            const clearBtn = document.getElementById('clear-period-btn');
            const resetBtn = document.getElementById('reset-btn');
            const quickBtns = document.querySelectorAll('.quick-filter-btn');
            const baseUrl = '{{ route('operator.audit-logs.index') }}';

            let debounceTimer = null;
            let currentController = null;

            function getParams() {
                return new URLSearchParams(new FormData(form));
            }

            function setActivePeriod(period) {
                periodInput.value = period;
                quickBtns.forEach(btn => {
                    const active = btn.dataset.period === period;
                    btn.classList.toggle('bg-primary-600', active);
                    btn.classList.toggle('border-primary-600', active);
                    btn.classList.toggle('text-white', active);
                    btn.classList.toggle('shadow-sm', active);
                    btn.classList.toggle('bg-white', !active);
                    btn.classList.toggle('border-gray-300', !active);
                    btn.classList.toggle('text-gray-600', !active);
                });
                clearBtn.classList.toggle('hidden', !period);
            }

            async function fetchData(params) {
                if (currentController) currentController.abort();
                currentController = new AbortController();

                loading.classList.remove('hidden');

                try {
                    const url = baseUrl + '?' + params.toString();
                    const res = await fetch(url, {
                        signal: currentController.signal,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!res.ok) return;
                    const data = await res.json();

                    tbody.innerHTML = data.table;
                    paginationEl.innerHTML = data.pagination;

                    const totalEl = document.getElementById('audit-total-count');
                    if (totalEl) totalEl.textContent = data.total;

                    bindPaginationLinks();

                    history.replaceState(null, '', url);
                } catch (e) {
                    if (e.name !== 'AbortError') console.error(e);
                } finally {
                    loading.classList.add('hidden');
                }
            }

            function applyFilter(extraDelay = 0) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    const params = getParams();
                    params.delete('page');
                    fetchData(params);
                }, extraDelay);
            }

            function bindPaginationLinks() {
                paginationEl.querySelectorAll('a[href]').forEach(a => {
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        const paginationUrl = new URL(this.href);
                        const params = new URLSearchParams(new FormData(form));
                        const page = paginationUrl.searchParams.get('page');
                        if (page) {
                            params.set('page', page);
                        } else {
                            params.delete('page');
                        }
                        fetchData(params);
                    });
                });
            }

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                applyFilter(0);
            });
            const searchInput = document.getElementById('search');
            if (searchInput) {
                searchInput.addEventListener('input', () => applyFilter(400));
            }

            const perPageHidden = document.getElementById('per-page-input');
            if (perPageHidden) {
                perPageHidden.addEventListener('change', () => applyFilter(0));
            }

            ['action', 'user_id'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.addEventListener('change', () => applyFilter(0));
            });
            ['date_from', 'date_to'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('change', () => applyFilter(0));
                    const obs = new MutationObserver(() => applyFilter(200));
                    obs.observe(el, {
                        attributes: true,
                        attributeFilter: ['value']
                    });
                }
            });

            quickBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const period = this.dataset.period;
                    const current = periodInput.value;
                    const newPeriod = current === period ? '' : period;
                    setActivePeriod(newPeriod);
                    applyFilter(0);
                });
            });

            clearBtn.addEventListener('click', function() {
                setActivePeriod('');
                applyFilter(0);
            });

            resetBtn.addEventListener('click', function() {
                form.reset();
                setActivePeriod('');

                ['action', 'user_id'].forEach(id => {
                    const btn = document.getElementById(id);
                    const alpine = btn?.closest('[x-data]');
                    if (alpine && alpine._x_dataStack) {
                        alpine._x_dataStack[0].value = '';
                    }
                });

                if (perPageHidden) perPageHidden.value = '20';
                const perPageWrapper = document.querySelector('[x-data*="perPage"]');
                if (perPageWrapper && perPageWrapper._x_dataStack) {
                    perPageWrapper._x_dataStack[0].perPage = '20';
                }

                ['date_from', 'date_to'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });

                applyFilter(0);
            });

            bindPaginationLinks();
        })();
    </script>
@endsection
