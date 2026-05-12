<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Detail Barang</h2>
            <div class="flex gap-2">
                <a href="{{ route('items.edit', $item) }}" class="px-4 py-2 text-sm font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600">Edit</a>
                <button @click="confirm('{{ route('items.destroy', $item) }}')" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700">Hapus</button>
                <a href="{{ route('items.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($item->photo)
                    <img src="{{ Storage::url($item->photo) }}" alt="{{ $item->name }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-100 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">Tidak ada foto</span>
                    </div>
                @endif

                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-medium">Nama Barang</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $item->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-medium">Kategori</p>
                        <p class="text-gray-800">{{ $item->category->name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-medium">Stok</p>
                            <p class="text-gray-800 {{ $item->stock === 0 ? 'text-red-600 font-semibold' : ($item->stock < 20 ? 'text-yellow-600 font-semibold' : '') }}">
                                {{ $item->stock }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-medium">Harga</p>
                            <p class="text-gray-800">{{ $item->price !== null ? 'Rp ' . number_format($item->price, 0, ',', '.') : '-' }}</p>
                        </div>
                    </div>
                    @if($item->description)
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-medium">Deskripsi</p>
                            <p class="text-gray-800 whitespace-pre-line">{{ $item->description }}</p>
                        </div>
                    @endif
                    <div class="text-xs text-gray-400 pt-2 border-t border-gray-100">
                        Ditambahkan: {{ $item->created_at->format('d M Y H:i') }} &bull; Diperbarui: {{ $item->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
