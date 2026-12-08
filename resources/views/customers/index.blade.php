<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased pb-24">

    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header Utama -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-bold text-slate-900">Data Customer</h1>
                        <span id="total-badge" class="px-2.5 py-0.5 text-xs font-medium bg-slate-200 text-slate-700 rounded-full">0 customer</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-0.5">Klik dua kali pada sel tabel untuk edit cepat, atau gunakan tombol aksi</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Indikator Tersimpan (Muncul saat inline edit sukses) -->
                <span id="saved-indicator" class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 transition">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    Tersimpan
                </span>

                <button onclick="openCreateModal()"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm transition">
                    + Tambah Customer
                </button>
            </div>
        </div>

        <!-- Notifikasi Alert -->
        <div id="alert-box" class="hidden mb-4 p-4 rounded-xl text-sm flex justify-between items-center border">
            <span id="alert-message"></span>
            <button onclick="hideAlert()" class="font-bold text-lg leading-none ml-4">&times;</button>
        </div>

        <!-- Container Card Tabel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">

            <!-- Toolbar Pintar (Search & Filter Chips) -->
            <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3 bg-white">
                <!-- Kotak Pencarian Live -->
                <div class="relative w-full md:w-80">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="search-input" oninput="handleSearchInput()"
                        placeholder="Cari nama, email, atau no. HP..."
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition">
                </div>

                <!-- Chip Filter Status Alamat -->
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs text-slate-400 mr-1">Filter:</span>
                    <button onclick="setAddressFilter('all')" id="filter-all"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200 transition">
                        Semua
                    </button>
                    <button onclick="setAddressFilter('filled')" id="filter-filled"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        Alamat Lengkap
                    </button>
                    <button onclick="setAddressFilter('empty')" id="filter-empty"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition">
                        Tanpa Alamat
                    </button>
                </div>
            </div>

            <!-- Tabel Tanpa Garis Kotak (Clean Hierarchy) -->
            <div class="overflow-x-auto max-h-[600px]">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3.5 pl-5 pr-2 w-10">
                                <input type="checkbox" id="select-all-checkbox" onchange="toggleSelectAll(this)"
                                    class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                            </th>
                            <th onclick="toggleSort('name')" class="py-3.5 px-4 font-semibold cursor-pointer hover:text-slate-800 select-none">
                                <div class="flex items-center gap-1">
                                    <span>Customer</span>
                                    <span id="sort-icon-name" class="text-slate-400">↕</span>
                                </div>
                            </th>
                            <th onclick="toggleSort('email')" class="py-3.5 px-4 font-semibold cursor-pointer hover:text-slate-800 select-none">
                                <div class="flex items-center gap-1">
                                    <span>Email</span>
                                    <span id="sort-icon-email" class="text-slate-400">↕</span>
                                </div>
                            </th>
                            <th onclick="toggleSort('phone_number')" class="py-3.5 px-4 font-semibold cursor-pointer hover:text-slate-800 select-none">
                                <div class="flex items-center gap-1">
                                    <span>No. Telepon</span>
                                    <span id="sort-icon-phone_number" class="text-slate-400">↕</span>
                                </div>
                            </th>
                            <th class="py-3.5 px-4 font-semibold">Status & Alamat</th>
                            <th class="py-3.5 pr-5 pl-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customer-table-body" class="divide-y divide-slate-100 text-sm">
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination -->
            <div class="px-5 py-3.5 bg-slate-50/70 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <div id="pagination-info">Menampilkan 0 data</div>
                <div id="pagination-buttons" class="flex items-center gap-1"></div>
            </div>
        </div>
    </div>

    <!-- Floating Bulk Action Bar (Muncul saat >= 1 baris dicentang) -->
    <!-- Floating Bulk Action Bar (Glassmorphism) -->
    <div id="bulk-action-bar" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40 bg-white/65 backdrop-blur-xl text-slate-800 px-5 py-3 rounded-full border border-white/80 ring-1 ring-slate-900/10 shadow-[0_8px_32px_rgba(15,23,42,0.12)] flex items-center gap-4 transition-all">
        <span class="text-sm font-medium text-slate-800">
            <span id="selected-count" class="inline-flex items-center justify-center px-2.5 py-0.5 text-xs font-bold bg-indigo-600/90 text-white rounded-full shadow-xs mr-1.5">0</span>
            dipilih
        </span>
        <div class="h-4 w-px bg-slate-900/15"></div>
        <button onclick="openBulkDeleteModal()"
            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-semibold rounded-full shadow-xs transition">
            Hapus Terpilih
        </button>
        <button onclick="clearSelection()" class="text-xs font-medium text-slate-600 hover:text-slate-950 transition">
            Batal
        </button>
    </div>

    <!-- Modal Detail Customer (GET /api/customers/{id}) -->
    <div id="detail-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Detail Customer</h2>
                <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <div id="detail-content" class="space-y-3 text-sm">
                <p class="text-slate-400">Memuat detail...</p>
            </div>
            <div class="mt-6 flex justify-end">
                <button onclick="closeDetailModal()"
                    class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Customer -->
    <div id="form-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 id="modal-title" class="text-lg font-bold text-slate-900">Tambah Customer</h2>
                <button onclick="closeFormModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>

            <form id="customer-form" onsubmit="handleFormSubmit(event)" novalidate>
                <input type="hidden" id="customer-id">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama <span class="text-red-500">*</span></label>
                        <input type="text" id="name" required
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p id="error-name" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" required
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p id="error-email" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                        <input type="text" id="phone_number" required
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p id="error-phone_number" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <textarea id="address" rows="3"
                            class="w-full px-3.5 py-2 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                        <p id="error-address" class="hidden text-xs text-red-600 mt-1"></p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" onclick="closeFormModal()"
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus (Satuan & Massal) -->
    <div id="delete-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-sm w-full p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-2">Konfirmasi Hapus</h3>
            <p id="delete-modal-text" class="text-sm text-slate-600 mb-6"></p>
            <div class="flex justify-end gap-2">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 text-sm font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl">
                    Batal
                </button>
                <button onclick="confirmDelete()" id="btn-confirm-delete"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-xl">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/customers';
        let currentPage = 1;
        let customersCache = [];
        let selectedIds = new Set();
        let deleteTargetIds = [];
        let searchTimeout = null;
        let addressFilter = 'all';
        let sortBy = 'created_at';
        let sortDir = 'desc';

        const avatarColors = [
            'bg-indigo-100 text-indigo-700',
            'bg-emerald-100 text-emerald-700',
            'bg-amber-100 text-amber-700',
            'bg-rose-100 text-rose-700',
            'bg-sky-100 text-sky-700',
            'bg-purple-100 text-purple-700',
        ];

        document.addEventListener('DOMContentLoaded', () => {
            fetchCustomers(1);
        });

        // 1. FETCH LIST DENGAN SEARCH, FILTER, SORT & PAGINATION
        async function fetchCustomers(page = 1) {
            currentPage = page;
            const tbody = document.getElementById('customer-table-body');
            const search = document.getElementById('search-input').value.trim();

            const params = new URLSearchParams({
                page: page,
                sort_by: sortBy,
                sort_dir: sortDir,
            });
            if (search) params.append('search', search);
            if (addressFilter !== 'all') params.append('address_filter', addressFilter);

            try {
                const response = await fetch(`${API_URL}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();

                customersCache = result.data || [];
                document.getElementById('total-badge').textContent = `${result.meta.total} customer`;

                renderTable(customersCache);
                renderPagination(result.meta);
                syncSelectAllCheckbox();
            } catch (error) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-10 text-center text-red-500">Gagal memuat data dari API.</td></tr>';
            }
        }

        function renderTable(customers) {
            const tbody = document.getElementById('customer-table-body');

            if (!customers || customers.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-12 text-center text-slate-400">Tidak ada data customer yang cocok.</td></tr>';
                return;
            }

            tbody.innerHTML = customers.map((customer) => {
                const initials = getInitials(customer.name);
                const colorClass = avatarColors[customer.id % avatarColors.length];
                const isChecked = selectedIds.has(customer.id);
                const hasAddress = Boolean(customer.address && customer.address.trim() !== '');

                return `
                <tr class="hover:bg-slate-50/90 transition ${isChecked ? 'bg-indigo-50/40' : ''}">
                    <td class="py-3.5 pl-5 pr-2">
                        <input type="checkbox" ${isChecked ? 'checked' : ''} onchange="toggleRowSelect(${customer.id}, this.checked)"
                            class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                    </td>

                    <!-- Kolom Nama + Avatar Inisial (Bisa Double-Click Edit) -->
                    <td ondblclick="startInlineEdit(this, ${customer.id}, 'name')" title="Klik dua kali untuk edit nama"
                        class="py-3.5 px-4 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full ${colorClass} flex items-center justify-center text-xs font-bold shrink-0">
                                ${initials}
                            </div>
                            <span class="font-semibold text-slate-900">${escapeHtml(customer.name)}</span>
                        </div>
                    </td>

                    <!-- Kolom Email -->
                    <td class="py-3.5 px-4 text-slate-600">
                        ${escapeHtml(customer.email)}
                    </td>

                    <!-- Kolom No Telepon (Bisa Double-Click Edit) -->
                    <td ondblclick="startInlineEdit(this, ${customer.id}, 'phone_number')" title="Klik dua kali untuk edit nomor"
                        class="py-3.5 px-4 font-mono text-xs text-slate-700 cursor-pointer">
                        ${escapeHtml(customer.phone_number)}
                    </td>

                    <!-- Kolom Badge Status & Alamat (Bisa Double-Click Edit) -->
                    <td ondblclick="startInlineEdit(this, ${customer.id}, 'address')" title="Klik dua kali untuk edit alamat"
                        class="py-3.5 px-4 max-w-xs cursor-pointer">
                        ${hasAddress
                            ? `<div class="flex items-center gap-2">
                                   <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 shrink-0">
                                       <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Terisi
                                   </span>
                                   <span class="text-slate-600 truncate">${escapeHtml(customer.address)}</span>
                               </div>`
                            : `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700">
                                   <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Belum diisi
                               </span>`
                        }
                    </td>

                    <!-- Kolom Aksi -->
                    <td class="py-3.5 pr-5 pl-4 text-right space-x-1.5 whitespace-nowrap">
                        <button onclick="openDetailModal(${customer.id})"
                            class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                            Detail
                        </button>
                        <button onclick="openEditModal(${customer.id})"
                            class="px-2.5 py-1.5 text-xs font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition">
                            Edit
                        </button>
                        <button onclick="openSingleDeleteModal(${customer.id}, '${escapeHtml(customer.name)}')"
                            class="px-2.5 py-1.5 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition">
                            Hapus
                        </button>
                    </td>
                </tr>
                `;
            }).join('');
        }

        // 2. LIVE SEARCH, FILTER & SORT HANDLERS
        function handleSearchInput() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchCustomers(1);
            }, 300);
        }

        function setAddressFilter(filter) {
            addressFilter = filter;
            ['all', 'filled', 'empty'].forEach(key => {
                const btn = document.getElementById(`filter-${key}`);
                if (key === filter) {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200 transition';
                } else {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-medium bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 transition';
                }
            });
            fetchCustomers(1);
        }

        function toggleSort(column) {
            if (sortBy === column) {
                sortDir = sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                sortBy = column;
                sortDir = 'asc';
            }

            ['name', 'email', 'phone_number'].forEach(col => {
                const icon = document.getElementById(`sort-icon-${col}`);
                if (col === sortBy) {
                    icon.textContent = sortDir === 'asc' ? '↑' : '↓';
                    icon.className = 'text-indigo-600 font-bold';
                } else {
                    icon.textContent = '↕';
                    icon.className = 'text-slate-400';
                }
            });

            fetchCustomers(1);
        }

        // 3. MULTIPLE SELECTION & BULK DELETE
        function toggleRowSelect(id, checked) {
            if (checked) {
                selectedIds.add(id);
            } else {
                selectedIds.delete(id);
            }
            updateBulkBar();
            syncSelectAllCheckbox();
        }

        function toggleSelectAll(checkbox) {
            customersCache.forEach(c => {
                if (checkbox.checked) {
                    selectedIds.add(c.id);
                } else {
                    selectedIds.delete(c.id);
                }
            });
            renderTable(customersCache);
            updateBulkBar();
        }

        function syncSelectAllCheckbox() {
            const selectAll = document.getElementById('select-all-checkbox');
            if (customersCache.length === 0) {
                selectAll.checked = false;
                return;
            }
            selectAll.checked = customersCache.every(c => selectedIds.has(c.id));
        }

        function updateBulkBar() {
            const bar = document.getElementById('bulk-action-bar');
            const countEl = document.getElementById('selected-count');
            if (selectedIds.size > 0) {
                countEl.textContent = selectedIds.size;
                bar.classList.remove('hidden');
            } else {
                bar.classList.add('hidden');
            }
        }

        function clearSelection() {
            selectedIds.clear();
            renderTable(customersCache);
            updateBulkBar();
            syncSelectAllCheckbox();
        }

        // 4. INLINE DOUBLE-CLICK EDITING
        function startInlineEdit(td, id, field) {
            if (td.querySelector('input')) return;
            const customer = customersCache.find(c => c.id === id);
            if (!customer) return;

            const currentValue = customer[field] || '';
            const originalHtml = td.innerHTML;

            const input = document.createElement('input');
            input.type = 'text';
            input.value = currentValue;
            input.className = 'w-full px-2.5 py-1.5 text-sm border border-indigo-500 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/30';

            td.innerHTML = '';
            td.appendChild(input);
            input.focus();
            input.select();

            let handled = false;

            const cancelEdit = () => {
                if (handled) return;
                handled = true;
                td.innerHTML = originalHtml;
            };

            const commitEdit = async () => {
                if (handled) return;
                handled = true;
                const newValue = input.value.trim();

                if (newValue === currentValue) {
                    td.innerHTML = originalHtml;
                    return;
                }

                await saveInlineEdit(customer, field, newValue, td, originalHtml);
            };

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    commitEdit();
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    cancelEdit();
                }
            });

            input.addEventListener('blur', cancelEdit);
        }

        async function saveInlineEdit(customer, field, newValue, td, originalHtml) {
            const payload = {
                name: customer.name,
                email: customer.email,
                phone_number: customer.phone_number,
                address: customer.address || null,
                [field]: newValue === '' ? null : newValue,
            };

            try {
                const response = await fetch(`${API_URL}/${customer.id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();

                if (!response.ok) {
                    const errMsg = result.errors ? Object.values(result.errors)[0][0] : (result.message || 'Gagal memperbarui data');
                    showAlert(errMsg, 'error');
                    td.innerHTML = originalHtml;
                    return;
                }

                // Perbarui cache dan render ulang tabel
                const idx = customersCache.findIndex(c => c.id === customer.id);
                if (idx !== -1) customersCache[idx] = result.data;
                renderTable(customersCache);
                flashSavedIndicator();
            } catch (error) {
                showAlert('Terjadi kesalahan jaringan saat menyimpan.', 'error');
                td.innerHTML = originalHtml;
            }
        }

        function flashSavedIndicator() {
            const badge = document.getElementById('saved-indicator');
            badge.classList.remove('hidden');
            setTimeout(() => badge.classList.add('hidden'), 2200);
        }

        // 5. PAGINATION RENDERER
        function renderPagination(meta) {
            const info = document.getElementById('pagination-info');
            const buttons = document.getElementById('pagination-buttons');

            info.textContent = `Menampilkan ${meta.from || 0} - ${meta.to || 0} dari total ${meta.total} customer`;

            let html = '';
            html += `<button onclick="fetchCustomers(${meta.current_page - 1})" ${meta.current_page <= 1 ? 'disabled' : ''}
                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white disabled:opacity-40 hover:bg-slate-100 transition">Prev</button>`;

            for (let i = 1; i <= meta.last_page; i++) {
                const activeClass = i === meta.current_page
                    ? 'bg-indigo-600 text-white border-indigo-600 font-semibold'
                    : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100';
                html += `<button onclick="fetchCustomers(${i})" class="px-3 py-1.5 rounded-lg border ${activeClass} transition">${i}</button>`;
            }

            html += `<button onclick="fetchCustomers(${meta.current_page + 1})" ${meta.current_page >= meta.last_page ? 'disabled' : ''}
                class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white disabled:opacity-40 hover:bg-slate-100 transition">Next</button>`;

            buttons.innerHTML = html;
        }

        // 6. DETAIL MODAL (GET /api/customers/{id})
        async function openDetailModal(id) {
            const modal = document.getElementById('detail-modal');
            const content = document.getElementById('detail-content');
            content.innerHTML = '<p class="text-slate-400">Mengambil data dari API...</p>';
            modal.classList.remove('hidden');

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                const c = result.data;

                content.innerHTML = `
                    <div class="bg-slate-50 p-3.5 rounded-xl space-y-2.5">
                        <div><span class="text-xs text-slate-400 block">ID Customer</span><span class="font-mono font-semibold text-slate-800">#${c.id}</span></div>
                        <div><span class="text-xs text-slate-400 block">Nama Lengkap</span><span class="font-semibold text-slate-900">${escapeHtml(c.name)}</span></div>
                        <div><span class="text-xs text-slate-400 block">Email</span><span class="text-slate-700">${escapeHtml(c.email)}</span></div>
                        <div><span class="text-xs text-slate-400 block">Nomor Telepon</span><span class="font-mono text-slate-700">${escapeHtml(c.phone_number)}</span></div>
                        <div><span class="text-xs text-slate-400 block">Alamat</span><span class="text-slate-700">${c.address ? escapeHtml(c.address) : '-'}</span></div>
                        <div class="pt-2 border-t border-slate-200/70 flex justify-between text-xs text-slate-400">
                            <span>Dibuat: ${c.created_at || '-'}</span>
                            <span>Update: ${c.updated_at || '-'}</span>
                        </div>
                    </div>
                `;
            } catch (error) {
                content.innerHTML = '<p class="text-red-500">Gagal memuat detail customer.</p>';
            }
        }

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }

        // 7. CREATE & EDIT MODAL
        async function openEditModal(id) {
            resetForm();
            document.getElementById('modal-title').textContent = 'Edit Customer';
            document.getElementById('form-modal').classList.remove('hidden');

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await response.json();
                const customer = result.data;

                document.getElementById('customer-id').value = customer.id;
                document.getElementById('name').value = customer.name;
                document.getElementById('email').value = customer.email;
                document.getElementById('phone_number').value = customer.phone_number;
                document.getElementById('address').value = customer.address || '';
            } catch (error) {
                showAlert('Gagal mengambil detail customer.', 'error');
                closeFormModal();
            }
        }

        function openCreateModal() {
            resetForm();
            document.getElementById('modal-title').textContent = 'Tambah Customer';
            document.getElementById('form-modal').classList.remove('hidden');
        }

        function closeFormModal() {
            document.getElementById('form-modal').classList.add('hidden');
        }

        async function handleFormSubmit(event) {
            event.preventDefault();
            clearValidationErrors();

            const id = document.getElementById('customer-id').value;
            const isEdit = Boolean(id);
            const url = isEdit ? `${API_URL}/${id}` : API_URL;
            const method = isEdit ? 'PUT' : 'POST';

            const payload = {
                name: document.getElementById('name').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone_number: document.getElementById('phone_number').value.trim(),
                address: document.getElementById('address').value.trim() || null,
            };

            const btnSubmit = document.getElementById('btn-submit');
            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Menyimpan...';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const result = await response.json();

                if (response.status === 422) {
                    displayValidationErrors(result.errors);
                    return;
                }

                if (!response.ok) {
                    throw new Error(result.message || 'Terjadi kesalahan pada server.');
                }

                closeFormModal();
                showAlert(result.message || 'Data berhasil disimpan.', 'success');
                fetchCustomers(isEdit ? currentPage : 1);
            } catch (error) {
                showAlert(error.message, 'error');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan';
            }
        }

        // 8. DELETE SATUAN & MASSAL
        function openSingleDeleteModal(id, name) {
            deleteTargetIds = [id];
            document.getElementById('delete-modal-text').innerHTML =
                `Apakah Anda yakin ingin menghapus data <strong>${name}</strong>? Tindakan ini tidak dapat dibatalkan.`;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function openBulkDeleteModal() {
            deleteTargetIds = Array.from(selectedIds);
            document.getElementById('delete-modal-text').innerHTML =
                `Apakah Anda yakin ingin menghapus <strong>${deleteTargetIds.length} customer</strong> yang dipilih? Tindakan ini tidak dapat dibatalkan.`;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            deleteTargetIds = [];
            document.getElementById('delete-modal').classList.add('hidden');
        }

        async function confirmDelete() {
            if (deleteTargetIds.length === 0) return;

            const btnDelete = document.getElementById('btn-confirm-delete');
            btnDelete.disabled = true;
            btnDelete.textContent = 'Menghapus...';

            try {
                await Promise.all(deleteTargetIds.map(id =>
                    fetch(`${API_URL}/${id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    })
                ));

                const deletedCount = deleteTargetIds.length;
                deleteTargetIds.forEach(id => selectedIds.delete(id));

                closeDeleteModal();
                updateBulkBar();
                showAlert(
                    deletedCount > 1
                        ? `${deletedCount} customer berhasil dihapus.`
                        : 'Customer berhasil dihapus.',
                    'success'
                );
                fetchCustomers(currentPage);
            } catch (error) {
                showAlert('Gagal menghapus data customer.', 'error');
            } finally {
                btnDelete.disabled = false;
                btnDelete.textContent = 'Ya, Hapus';
            }
        }

        // HELPER FUNCTIONS
        function getInitials(name) {
            const parts = name.trim().split(/\s+/);
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
        }

        function resetForm() {
            document.getElementById('customer-form').reset();
            document.getElementById('customer-id').value = '';
            clearValidationErrors();
        }

        function clearValidationErrors() {
            ['name', 'email', 'phone_number', 'address'].forEach(field => {
                const el = document.getElementById(`error-${field}`);
                el.textContent = '';
                el.classList.add('hidden');
            });
        }

        function displayValidationErrors(errors) {
            Object.keys(errors).forEach(field => {
                const el = document.getElementById(`error-${field}`);
                if (el) {
                    el.textContent = errors[field][0];
                    el.classList.remove('hidden');
                }
            });
        }

        function showAlert(message, type = 'success') {
            const box = document.getElementById('alert-box');
            document.getElementById('alert-message').textContent = message;
            box.className = type === 'error'
                ? 'mb-4 p-4 rounded-xl text-sm flex justify-between items-center border bg-red-50 border-red-200 text-red-800'
                : 'mb-4 p-4 rounded-xl text-sm flex justify-between items-center border bg-emerald-50 border-emerald-200 text-emerald-800';
            box.classList.remove('hidden');
        }

        function hideAlert() {
            document.getElementById('alert-box').classList.add('hidden');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html> 