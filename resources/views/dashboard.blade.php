<x-app-layout>
    <style>
      @keyframes fadeIn { 0% { opacity: 0; transform: translateY(10px); } 100% { opacity: 1; transform: translateY(0); } }
      .animate-fadeIn { animation: fadeIn 0.7s ease-out forwards; }
    </style>

    <x-slot name="header">
        <div class="bg-white/60 backdrop-blur-md shadow-sm rounded-xl px-4 py-3 flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">{{ __('Dashboard') }}</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.index') }}" class="hidden sm:inline-flex items-center rounded-xl bg-gradient-to-r from-orange-500 to-orange-300 px-3 py-1.5 text-white text-sm hover:scale-105 hover:shadow-md hover:shadow-orange-200 transition-all">Users</a>
                <a href="{{ route('admin.roles.index') }}" class="hidden sm:inline-flex items-center rounded-xl border border-orange-200 bg-white/70 px-3 py-1.5 text-sm text-gray-700 hover:text-orange-600 transition">Roles</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center rounded-xl border border-red-200 bg-white/70 px-3 py-1.5 text-sm text-red-600 hover:bg-red-50 transition">Logout</button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="min-h-[calc(100vh-6rem)] bg-gradient-to-br from-orange-400 via-pink-200 to-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
            <div class="flex gap-6">
                <aside class="hidden md:block w-56 shrink-0 -ml-4 sm:-ml-6 lg:-ml-8">
                    <nav class="rounded-2xl bg-white/70 backdrop-blur-md shadow-lg shadow-orange-100/50 border border-white/40 p-4 space-y-1 transition-all duration-700 opacity-0 animate-fadeIn">
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M6 20a6 6 0 0 1 12 0"/></svg>
                            <span class="text-sm font-medium">Users</span>
                        </a>
                        <a href="{{ route('admin.roles.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.roles.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4 2 7-6.5-4-6.5 4 2-7L2 9h7z"/></svg>
                            <span class="text-sm font-medium">Roles</span>
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
                            <span class="text-sm font-medium">Products</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
                            <span class="text-sm font-medium">Categories</span>
                        </a>
                        <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.customers.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="4"/><path d="M17 11v8m-4-4h8"/><path d="M2 21a7 7 0 0 1 14 0"/></svg>
                            <span class="text-sm font-medium">Customers</span>
                        </a>
                        <a href="{{ route('admin.suppliers.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.suppliers.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
                            <span class="text-sm font-medium">Suppliers</span>
                        </a>
                        <a href="{{ route('admin.sales.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.sales.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h18v6H3z"/><path d="M16 13a4 4 0 1 1-8 0"/></svg>
                            <span class="text-sm font-medium">Sales (POS)</span>
                        </a>
                        <a href="{{ route('admin.purchases.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.purchases.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2l3 7h8l3-7"/><path d="M6 9h14l-1 9H7z"/></svg>
                            <span class="text-sm font-medium">Purchases</span>
                        </a>
                        <a href="{{ route('admin.cash.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.cash.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="12" cy="12" r="2"/></svg>
                            <span class="text-sm font-medium">Cash</span>
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.transactions.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                            <span class="text-sm font-medium">Transactions</span>
                        </a>
                        <a href="{{ route('admin.stock-adjustments.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.stock-adjustments.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7h-9"/><path d="M14 17H4"/><path d="M20 17h-3"/><path d="M7 7H4"/></svg>
                            <span class="text-sm font-medium">Adjustments</span>
                        </a>
                        <a href="{{ route('admin.stock-opname.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.stock-opname.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h8M7 16h6"/></svg>
                            <span class="text-sm font-medium">Opname</span>
                        </a>
                        <a href="{{ route('admin.stock.activities') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.stock.activities') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h18"/><path d="M12 3v18"/></svg>
                            <span class="text-sm font-medium">Activities</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.reports.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h18v18H3z"/><path d="M7 13l3 3 7-7"/></svg>
                            <span class="text-sm font-medium">Reports</span>
                        </a>
                        <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-orange-50 text-gray-700 {{ request()->routeIs('admin.profile.*') ? 'bg-gradient-to-r from-orange-500 to-orange-300 text-white' : '' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a6.5 6.5 0 0 1 13 0"/></svg>
                            <span class="text-sm font-medium">Profile</span>
                        </a>
                    </nav>
                </aside>

                <main class="flex-1">
                    <div class="rounded-2xl bg-white/70 backdrop-blur-md shadow-lg shadow-orange-100/50 border border-white/40 p-6 sm:p-10 transition-all duration-700 opacity-0 animate-fadeIn">
                        <h3 class="text-2xl font-semibold text-gray-800">Welcome 👋</h3>
                        <p class="mt-2 text-sm text-gray-600">Use the quick links or sidebar to navigate.</p>
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center rounded-xl bg-gradient-to-r from-orange-500 to-orange-300 px-4 py-2 text-white text-sm font-medium hover:scale-105 hover:shadow-md hover:shadow-orange-200 transition-all">Open Users</a>
                            <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center rounded-xl border border-orange-200 bg-white/70 px-4 py-2 text-sm text-gray-700 hover:text-orange-600 transition">Open Roles</a>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <a href="{{ route('admin.users.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Users Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola pengguna: tambah, ubah, hapus, dan atur peran.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Users →</div>
                        </a>

                        <a href="{{ route('admin.roles.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Roles Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola peran/role: buat, ubah, hapus.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Roles →</div>
                        </a>

                        <a href="{{ route('admin.products.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Products Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola produk: tambah, ubah, hapus, dan filter per kategori.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Products →</div>
                        </a>

                        <a href="{{ route('admin.categories.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Categories Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola kategori: tambah, ubah, hapus.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Categories →</div>
                        </a>

                        <a href="{{ route('admin.customers.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Customers Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola pelanggan: tambah, ubah, hapus, dan cari.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Customers →</div>
                        </a>

                        <a href="{{ route('admin.suppliers.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Suppliers Management</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola pemasok: tambah, ubah, hapus, dan cari.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Suppliers →</div>
                        </a>

                        <a href="{{ route('admin.sales.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Sales (POS)</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola transaksi penjualan, keranjang, pembayaran, dan struk.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Sales →</div>
                        </a>

                        <a href="{{ route('admin.purchases.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Purchases</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola pembelian dari pemasok, item dan lampiran.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Purchases →</div>
                        </a>

                        <a href="{{ route('admin.cash.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Cash Drawers</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola kas dan saldo saat ini.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Cash →</div>
                        </a>

                        <a href="{{ route('admin.transactions.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Cash Transactions</div>
                            <p class="mt-2 text-sm text-gray-600">Catat pemasukan dan pengeluaran kas.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Transactions →</div>
                        </a>

                        <a href="{{ route('admin.stock-adjustments.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Stock Adjustments</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola perubahan stok manual beserta alasan.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Adjustments →</div>
                        </a>

                        <a href="{{ route('admin.stock-opname.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Stock Opname</div>
                            <p class="mt-2 text-sm text-gray-600">Cek fisik, bandingkan dengan sistem, dan lihat selisih.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Opname →</div>
                        </a>

                        <a href="{{ route('admin.stock.activities') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Stock Activities</div>
                            <p class="mt-2 text-sm text-gray-600">Ringkasan adjustment & opname dengan filter.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Activities →</div>
                        </a>

                        <a href="{{ route('admin.reports.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Reports</div>
                            <p class="mt-2 text-sm text-gray-600">Sales, Purchases, Profit & Loss, dan Log Histories.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Reports →</div>
                        </a>

                        <a href="{{ route('admin.profile.index') }}" class="block rounded-xl shadow-md bg-white/80 p-6 transition-transform hover:scale-[1.01]">
                            <div class="text-lg font-semibold text-gray-900">Profile & Social Media</div>
                            <p class="mt-2 text-sm text-gray-600">Kelola profil, branding, tampilan, dan akun sosial media.</p>
                            <div class="mt-4 inline-flex items-center text-orange-600">Go to Profile →</div>
                        </a>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
