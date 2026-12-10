<div class="mb-3">
    <label for="user_id" class="form-label">Peminjam</label>
    <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
        <option value="">-- Pilih anggota --</option>
        @foreach ($anggota as $item)
            <option value="{{ $item->id }}" @selected(old('user_id', $peminjaman->user_id) == $item->id)>
                {{ $item->name }} ({{ $item->email }})
            </option>
        @endforeach
    </select>
    @error('user_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="buku_id" class="form-label">Buku</label>
    <select id="buku_id" name="buku_id" class="form-select @error('buku_id') is-invalid @enderror">
        <option value="">-- Pilih buku --</option>
        @foreach ($buku as $item)
            <option value="{{ $item->id }}" @selected(old('buku_id', $peminjaman->buku_id) == $item->id)>
                {{ $item->judul_buku }} (stok: {{ $item->stok_tersedia }})
            </option>
        @endforeach
    </select>
    @error('buku_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Buku dengan stok habis tidak ditampilkan.</div>
</div>

<div class="mb-4">
    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
        value="{{ old('tanggal_pinjam', $peminjaman->tanggal_peminjaman?->toDateString() ?? now()->toDateString()) }}"
        max="{{ now()->toDateString() }}"
        class="form-control @error('tanggal_pinjam') is-invalid @enderror">
    @error('tanggal_pinjam')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">
        Batas kembali otomatis {{ config('perpustakaan.lama_pinjam') }} hari setelah tanggal pinjam.
    </div>
</div>
