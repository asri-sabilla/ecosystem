<aside class="w-64 hidden md:flex flex-col bg-white shadow-lg">

    <div class="p-6">

        <h1 class="font-bold text-2xl text-green-900">
            EcoSystem
        </h1>

    </div>

    <nav class="flex-1">

        <a href="{{ route('admin.dashboard') }}"
           class="block px-6 py-3">
            Dashboard
        </a>

        <a href="{{ route('admin.produk') }}"
           class="block px-6 py-3">
            Products
        </a>

        <a href="{{ route('admin.order') }}"
           class="block px-6 py-3">
            Orders
        </a>

        <a href="{{ route('admin.karyawan') }}" class="block px-6 py-3">Karyawan</a>

        <a href="{{ route('admin.waste') }}"
           class="block px-6 py-3">
            Waste Management
        </a>

        <a href="{{ route('admin.analytics') }}"
           class="block px-6 py-3 bg-green-100">
            Analytics
        </a>

        <a href="{{ route('admin.report') }}"
           class="block px-6 py-3">
            Reports
        </a>

    </nav>

</aside>
