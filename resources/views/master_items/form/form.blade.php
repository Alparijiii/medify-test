<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required  value="{{$item->nama ?? ''}}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required  value="{{$item->laba ?? ''}}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <optio @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group">
        <label>Gambar</label>
        @if($method == 'edit' && isset($item->gambar) && $item->gambar)
            <div class="mb-2">
                <small class="text-muted">Gambar saat ini:</small><br>
                <img src="{{asset('storage/' . $item->gambar)}}" alt="Current image" style="max-width: 150px; max-height: 150px;" class="img-thumbnail">
            </div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
            @if(isset($categories) && $categories->count() > 0)
                @foreach($categories as $category)
                    <div class="form-check">
                        <input type="checkbox" name="categories[]" value="{{$category->id}}" 
                               class="form-check-input" 
                               @if(isset($selectedCategories) && in_array($category->id, $selectedCategories)) checked @endif
                               id="category_{{$category->id}}">
                        <label class="form-check-label" for="category_{{$category->id}}">
                            {{$category->kode}} - {{$category->nama}}
                        </label>
                    </div>
                @endforeach
            @else
                <p class="text-muted">Tidak ada kategori tersedia</p>
            @endif
        </div>
        <small class="text-muted">Pilih satu atau lebih kategori</small>
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>