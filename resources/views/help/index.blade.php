<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Bantuan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Panduan Penggunaan Sistem Frozeria</h3>

                <div class="space-y-4 text-sm text-gray-700">
                    <div>
                        <p class="font-medium text-gray-900">1. Dashboard - Daftar Barang</p>
                        <p class="mt-1">Halaman utama menampilkan seluruh daftar barang beserta informasi stok. Gunakan kolom pencarian untuk mencari barang berdasarkan nama, atau gunakan dropdown kategori untuk memfilter barang berdasarkan kategori tertentu.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">2. Menambah Barang Baru</p>
                        <p class="mt-1">Klik tombol "Tambah Barang" di halaman utama. Isi formulir dengan nama barang, kategori, jumlah stok, harga, deskripsi, dan foto barang. Klik "Simpan" untuk menyimpan data.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">3. Memperbarui Stok Barang</p>
                        <p class="mt-1">Klik tombol "Edit" pada baris barang yang ingin diperbarui. Ubah jumlah stok sesuai kondisi terkini, lalu klik "Perbarui" untuk menyimpan perubahan.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">4. Melihat Detail Barang</p>
                        <p class="mt-1">Klik tombol "Detail" pada baris barang untuk melihat informasi lengkap termasuk foto barang.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">5. Menghapus Barang</p>
                        <p class="mt-1">Klik tombol "Hapus" pada baris barang. Sistem akan menampilkan dialog konfirmasi. Klik "Ya, Hapus" untuk menghapus data, atau "Batal" untuk membatalkan.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">6. Manajemen Kategori</p>
                        <p class="mt-1">Buka menu "Kategori" untuk mengelola daftar kategori makanan beku. Anda dapat menambah, mengubah, atau menghapus kategori dari halaman ini.</p>
                    </div>

                    <div>
                        <p class="font-medium text-gray-900">7. Indikator Stok</p>
                        <ul class="mt-1 list-disc list-inside space-y-1">
                            <li>Angka stok berwarna <span class="text-red-600 font-medium">merah</span>: stok habis (0)</li>
                            <li>Angka stok berwarna <span class="text-yellow-600 font-medium">kuning</span>: stok menipis (kurang dari 20)</li>
                            <li>Angka stok berwarna hitam: stok normal</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Developer</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-gray-500">Nama</p>
                        <p class="font-medium text-gray-900">Reza Arya Wijaya</p>
                    </div>
                    <div>
                        <p class="text-gray-500">NIM</p>
                        <p class="font-medium text-gray-900">2241720252</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Kelas</p>
                        <p class="font-medium text-gray-900">TI-4E</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Alamat</p>
                        <p class="font-medium text-gray-900">Jl. Jengkol No.6</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Nomor Telepon</p>
                        <p class="font-medium text-gray-900">081372761123</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">wijayarezaarya23@gmail.com</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
