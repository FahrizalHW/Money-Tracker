@extends('layouts.app')

@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-semibold">Daftar Transaksi</h2>
    <a href="{{ route('transactions.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Tambah</a>
</div>

<table class="w-full text-left border-collapse">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="p-2">Tanggal</th>
            <th class="p-2">Jenis</th>
            <th class="p-2">Kategori</th>
            <th class="p-2">Jumlah</th>
            <th class="p-2">Catatan</th>
            <th class="p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($transactions as $t)
        <tr class="border-b">
            <td class="p-2">{{ $t->date }}</td>
            <td class="p-2">{{ ucfirst($t->type) }}</td>
            <td class="p-2">{{ $t->category }}</td>
            <td class="p-2">Rp {{ number_format($t->amount, 0, ',', '.') }}</td>
            <td class="p-2">{{ $t->note }}</td>
            <td class="p-2">
                <a href="{{ route('transactions.edit', $t) }}" class="text-blue-600">Edit</a> |
                <form action="{{ route('transactions.destroy', $t) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus?')" class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
