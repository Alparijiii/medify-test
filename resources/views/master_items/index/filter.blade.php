<div id="filter-container" class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span id="loading-filter" class="text-primary small" style="display: none;">
            <span class="spinner-border spinner-border-sm"></span> Loading...
        </span>
    </div>
    
    <div class="row g-2 align-items-end"> {{-- align-items-end biar sejajar sama kotak input --}}
        
        <div class="col-md-3">
            <div class="form-group">
                <label class="small fw-bold">Kode</label>
                <input type="text" class="form-control" id="filter-kode" placeholder="Kode...">
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="form-group">
                <label class="small fw-bold">Nama</label>
                <input type="text" class="form-control" id="filter-nama" placeholder="Nama item...">
            </div>
        </div>

        <div class="col-md-2">
            <div class="form-group">
                <label class="small fw-bold">Harga Min</label>
                <input type="number" class="form-control" id="filter-harga-min" placeholder="0">
            </div>
        </div>

        <div class="col-md-2">
            <div class="form-group">
                <label class="small fw-bold">Harga Max</label>
                <input type="number" class="form-control" id="filter-harga-max" placeholder="0">
            </div>
        </div>
        
        <div class="col-md-2">
            <button class="btn btn-primary w-100 btn-get-data">
                Filter
            </button>
        </div>
    </div>
</div>