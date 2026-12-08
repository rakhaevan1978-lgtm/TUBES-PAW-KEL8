<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
  <div class="sm:col-span-2">
    <label for="nama_layanan" class="block text-xs font-medium text-white/75 mb-2">Nama Layanan <span class="text-rose-400">*</span></label>
    <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $service->nama_layanan ?? '') }}" required placeholder="Contoh: Desain Logo Esports"
      class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
    @error('nama_layanan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="harga_standar" class="block text-xs font-medium text-white/75 mb-2">Harga Standar (Rp) <span class="text-rose-400">*</span></label>
    <input type="number" id="harga_standar" name="harga_standar" value="{{ old('harga_standar', isset($service) ? (int) $service->harga_standar : '') }}" required min="0" step="1000" placeholder="150000"
      class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
    @error('harga_standar') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="satuan" class="block text-xs font-medium text-white/75 mb-2">Satuan (Opsional)</label>
    <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $service->satuan ?? 'desain') }}" placeholder="desain / paket / logo"
      class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
    @error('satuan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="estimasi_hari" class="block text-xs font-medium text-white/75 mb-2">Estimasi Pengerjaan (Hari)</label>
    <input type="number" id="estimasi_hari" name="estimasi_hari" value="{{ old('estimasi_hari', $service->estimasi_hari ?? 3) }}" min="1" max="365"
      class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
    @error('estimasi_hari') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div>
    <label for="status" class="block text-xs font-medium text-white/75 mb-2">Status Layanan <span class="text-rose-400">*</span></label>
    <select id="status" name="status" required class="w-full rounded-2xl bg-[#0a1328] border border-white/15 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">
      <option value="aktif" @selected(old('status', $service->status ?? 'aktif') === 'aktif')>Aktif (Tampil di Form Publik)</option>
      <option value="nonaktif" @selected(old('status', $service->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
    </select>
    @error('status') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div class="sm:col-span-2">
    <label for="deskripsi" class="block text-xs font-medium text-white/75 mb-2">Deskripsi Layanan (Opsional)</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan cakupan layanan dan output file yang diterima klien..."
      class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]">{{ old('deskripsi', $service->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>

  <div class="sm:col-span-2">
    <label for="gambar" class="block text-xs font-medium text-white/75 mb-2">Gambar / Ikon Layanan (Opsional · Maks 2 MB)</label>
    <input type="file" id="gambar" name="gambar" accept="image/*"
      class="w-full px-4 py-2.5 rounded-2xl bg-[#050811]/90 border border-white/15 text-xs text-white/80 file:mr-4 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white/15 file:text-white hover:file:bg-white/25" />
    @error('gambar') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
  </div>
</div>