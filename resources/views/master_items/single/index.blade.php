@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Master Item</div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 150px;">Nama</th>
                            <td>{{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>{{$data->supplier}}</td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>{{$data->harga_beli}}</td>
                        </tr>
                        <tr>
                            <th>Laba</th>
                            <td>{{$data->laba}} %</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>
                                @if(isset($data->categories) && $data->categories->count() > 0)
                                    @foreach($data->categories as $category)
                                        <span class="badge bg-secondary me-1">{{$category->nama}}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">Tidak ada kategori</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Gambar</th>
                            <td>
                                @if($data->gambar)
                                    <img src="{{asset('storage/' . $data->gambar)}}" alt="Product Image" style="max-width: 300px; max-height: 300px; object-fit: cover;" class="img-thumbnail">
                                @else
                                    <span class="text-muted">No image available</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                    <a class="btn btn-info" href="{{url('master-items/form/edit')}}/{{$data->id}}">Edit</a>
                    <a class="btn btn-danger" href="{{url('master-items/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection