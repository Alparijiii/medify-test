@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                @if($category == null)
                    <div class="card-header">Buat Kategori Baru</div>
                    <form method="POST" action="{{url('categories')}}">
                @else
                    <div class="card-header">Edit Kategori</div>
                    <form method="POST" action="{{url('categories/'.$category->id.'/update')}}">
                @endif
                    @csrf
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger p-2">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group mb-3">
                            <label>Nama Kategori</label>
                            <input type="text" class="form-control" name="nama" required 
                                value="{{ old('nama', $category->nama ?? '') }}" placeholder="Masukkan nama kategori">
                        </div>

                        <div class="form-group mb-3">
                            <label>Kode</label>
                            @if($category)
                                <input type="text" class="form-control" value="{{$category->kode}}" disabled>
                                <small class="text-muted text-italic">*Kode kategori permanen dan tidak dapat diubah.</small>
                            @else
                                <input type="text" class="form-control" placeholder="[Otomatis Generate]" disabled>
                                <small class="text-info">*Kode akan dibuat otomatis oleh sistem setelah disimpan.</small>
                            @endif
                        </div>

                        <button class="btn btn-primary mt-3">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection