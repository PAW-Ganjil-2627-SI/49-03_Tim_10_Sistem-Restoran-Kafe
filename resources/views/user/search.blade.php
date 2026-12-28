<div class="resto-toolbar">
    @if(request()->routeIs('suppliers.index'))
        <form method="GET" action="{{ route('suppliers.index') }}" class="input-group input-group-sm" role="search">
            <input class="form-control" type="search" name="cari" placeholder="Cari nama supplier..." maxlength="255" aria-label="Nama supplier" value="{{ $cari }}">
            <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search me-1"></i>Cari</button>
        </form>
        @if(filled($cari))
            <a href="{{ route('suppliers.index') }}" class="small">Tampilkan semua</a>
        @endif
    @else
        @php
            $placeholder = match(request()->route()->getName()) {
                'menu.index' => 'Cari menu atau kategori',
                'meja.index' => 'Cari meja, lokasi, atau status',
                'staff.index' => 'Cari nama depan atau jabatan',
                default => 'Cari informasi',
            };
        @endphp
        <div class="input-group input-group-sm" role="search" id="viewer-search" hidden>
            <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input class="form-control" type="search" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
        </div>
    @endif
</div>
