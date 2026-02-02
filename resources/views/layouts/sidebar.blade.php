<aside class="fixed top-0 left-0 h-screen w-64 bg-white shadow-md hidden md:flex flex-col">

    <!-- Logo -->
    <div class="p-6 font-bold text-xl text-blue-600 border-b">
        ABSENSI FP
    </div>

    <!-- Menu (scroll hanya jika menu panjang) -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-4 text-sm">

        <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">
            Dashboard
        </a>

        <div>
            <p class="px-4 text-xs text-gray-400 uppercase mb-2">Master Data</p>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Karyawan</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Divisi</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Jabatan</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Jadwal Kerja</a>
        </div>

        <div>
            <p class="px-4 text-xs text-gray-400 uppercase mb-2">Absensi Fingerprint</p>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Absensi Masuk</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Absensi Pulang</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Riwayat Absensi</a>
        </div>

        <div>
            <p class="px-4 text-xs text-gray-400 uppercase mb-2">Izin & Cuti</p>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Pengajuan Izin</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Pengajuan Cuti</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Persetujuan</a>
        </div>

        <div>
            <p class="px-4 text-xs text-gray-400 uppercase mb-2">Laporan</p>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Laporan Harian</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Laporan Bulanan</a>
        </div>

        <div>
            <p class="px-4 text-xs text-gray-400 uppercase mb-2">Pengaturan</p>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">User</a>
            <a href="{{ route('rbac.index') }}" class="block px-4 py-2 rounded hover:bg-blue-50">Role & Permission</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">Pengaturan Sistem</a>
            <a href="#" class="block px-4 py-2 rounded hover:bg-blue-50">tessss</a>
        </div>

    </nav>

</aside>
