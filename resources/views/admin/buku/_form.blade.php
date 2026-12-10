<div class="row g-3 mb-4">
    <div class="col-md-8">
        <label for="judul_buku" class="form-label">Judul Buku</label>
        <input type="text" id="judul_buku" name="judul_buku"
            value="{{ old('judul_buku', $buku->judul_buku) }}"
            class="form-control @error('judul_buku') is-invalid @enderror">
        @error('judul_buku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $buku->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" id="penulis" name="penulis"
            value="{{ old('penulis', $buku->penulis) }}"
            class="form-control @error('penulis') is-invalid @enderror">
        @error('penulis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="penerbit" class="form-label">Penerbit <span class="op-7">(opsional)</span></label>
        <input type="text" id="penerbit" name="penerbit"
            value="{{ old('penerbit', $buku->penerbit) }}"
            class="form-control @error('penerbit') is-invalid @enderror">
        @error('penerbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="op-7">(opsional)</span></label>
        <input type="number" id="tahun_terbit" name="tahun_terbit"
            value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
            class="form-control @error('tahun_terbit') is-invalid @enderror">
        @error('tahun_terbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok_total" class="form-label">Stok Total</label>
        <input type="number" id="stok_total" name="stok_total" min="0"
            value="{{ old('stok_total', $buku->stok_total ?? 0) }}"
            class="form-control @error('stok_total') is-invalid @enderror">
        @error('stok_total')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($buku->exists)
            <div class="form-text">Stok tersedia saat ini: {{ $buku->stok_tersedia }}. Dihitung otomatis.</div>
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi <span class="op-7">(opsional)</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="cover" class="form-label">Cover <span class="op-7">(opsional, JPG/PNG/WEBP maks 2 MB)</span></label>
        <input type="file" id="cover" name="cover" accept="image/png,image/jpeg,image/webp"
            class="form-control @error('cover') is-invalid @enderror">
        @error('cover')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($buku->exists)
            <img src="{{ $buku->cover_url }}" alt="Cover {{ $buku->judul_buku }}"
                class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
</div>