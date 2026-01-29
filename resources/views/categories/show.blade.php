@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
                <a href="{{url('categories/'.$category->id.'/print')}}" class="btn btn-primary">Download PDF</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <!-- Category Details -->
                    <table class="table table-bordered mb-4">
                        <tr>
                            <th style="width: 150px;">Kode</th>
                            <td>{{$category->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{$category->nama}}</td>
                        </tr>
                    </table>

                    <!-- Related Master Items -->
                    <h5>Master Items Terkait</h5>
                    @if($items->count() > 0)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Supplier</th>
                                <th>Harga Beli</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{$item->kode}}</td>
                                <td>{{$item->nama}}</td>
                                <td>{{$item->supplier}}</td>
                                <td>{{$item->harga_beli}}</td>
                                <td>
                                    <a href="{{url('master-items/view/'.$item->kode)}}" class="btn btn-primary btn-sm">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="alert alert-info">
                        Tidak ada master items yang terkait dengan kategori ini.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection
