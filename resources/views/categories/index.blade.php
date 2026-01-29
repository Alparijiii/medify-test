@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('categories/create')}}" class="btn btn-secondary">+ Kategori Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Kategori</div>

                <div class="card-body">
                    <form method="GET" action="{{url('categories')}}" class="mb-3">
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="text" name="kode" placeholder="Kode..." value="{{request('kode')}}" class="form-control w-100">
                            </div>

                            <div class="col-md-5">
                                <input type="text" name="nama" placeholder="Nama..." value="{{request('nama')}}" class="form-control w-100">
                            </div>

                            <div class="col-md-2">
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th style="width: 15%">Kode</th> 
                                <th style="width: 55%">Nama</th>
                                <th style="width: 30%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{$category->kode}}</td>
                                <td>{{$category->nama}}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{url('categories/'.$category->id)}}" class="btn btn-primary btn-sm flex-fill">View</a>
                                        <a href="{{url('categories/'.$category->id.'/edit')}}" class="btn btn-info btn-sm flex-fill">Edit</a>
                                        <a href="{{url('categories/'.$category->id.'/delete')}}" class="btn btn-danger btn-sm flex-fill" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-3">Tidak ada data kategori</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
