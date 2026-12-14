@extends('layouts.app', ['title' => 'Data peralatan'])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">Data peralatan</h1><p class="text-secondary mb-0">Kelola inventaris laboratorium.</p></div><a class="btn btn-dark" href="{{ route('peralatan.create') }}">Tambah peralatan</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Kode</th><th>Nama peralatan</th><th>Kategori</th><th>Stok</th><th>Kondisi</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($peralatan as $alat)<tr><td>{{ $alat->kode_alat }}</td><td class="fw-medium">{{ $alat->nama_alat }}</td><td>{{ $alat->kategori }}</td><td>{{ $alat->stok }}</td><td>{{ ucfirst(str_replace('_',' ',$alat->kondisi)) }}</td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('peralatan.edit',$alat) }}">Ubah</a> <form class="d-inline" method="post" action="{{ route('peralatan.destroy',$alat) }}" onsubmit="return confirm('Hapus peralatan ini?')">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="text-center text-secondary py-4">Belum ada peralatan.</td></tr>@endforelse
</tbody></table></div><div class="card-body">{{ $peralatan->links() }}</div></div>
@endsection
