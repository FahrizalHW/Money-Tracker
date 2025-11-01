@extends('layouts.app')

@section('content')
<h2 class="text-xl font-semibold mb-4">Tambah Transaksi</h2>

<form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block mb-1 font-medium">Jenis</label>
        <select name="type" class="w-full border rounded p-2" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Kategori</label>
        <input type="text" name="category" class="w-full border rounded p-2" placeholder="Contoh: Makan, Transportasi" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Jumlah (Rp)</label>
        <input type="number" name="amount" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Tanggal</label>
        <input type="date" name="date" class="w-full border rounded p-2" required>
    </div>

    <div>
        <label class="block mb-1 font-medium">Catatan</label>
        <textarea name="note" rows="3" class="w-full border rounded p-2" placeholder="Opsional"></textarea>
    </div>

    <div class="flex justify-end space-x-2">
        <a href="{{ route('transactions.index') }}" class="bg-gray-300 px-4 py-2 rounded">Batal</a>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
    </div>
</form>
@endsection
