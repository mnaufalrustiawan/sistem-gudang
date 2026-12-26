<tr>
    <td>
        <select name="items[{{ $i }}][id_barang]"
                class="form-select @error("items.$i.id_barang") is-invalid @enderror">
            <option value="">-- Pilih barang --</option>
            @foreach ($daftarBarang as $b)
                <option value="{{ $b->id_barang }}" @selected(($item['id_barang'] ?? null) == $b->id_barang)>
                    {{ $b->nama }}
                </option>
            @endforeach
        </select>
        @error("items.$i.id_barang")
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td>
        <input type="number" min="1" name="items[{{ $i }}][jumlah]" value="{{ $item['jumlah'] ?? '' }}"
               class="form-control @error("items.$i.jumlah") is-invalid @enderror">
        @error("items.$i.jumlah")
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </td>
    <td class="text-end">
        <button type="button" class="btn btn-sm btn-outline-danger hapus-baris">Hapus</button>
    </td>
</tr>