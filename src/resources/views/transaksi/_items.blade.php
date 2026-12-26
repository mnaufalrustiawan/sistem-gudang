<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Barang</span>
        <button type="button" class="btn btn-sm btn-success" id="tambah-baris">+ Tambah Baris</button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th style="width: 180px">Jumlah</th>
                    <th style="width: 90px"></th>
                </tr>
            </thead>
            <tbody id="baris-barang">
                @foreach ($items as $i => $item)
                    @include('transaksi._baris', ['i' => $i, 'item' => $item])
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@error('items')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

{{-- cetakan baris kosong, disalin oleh JavaScript saat tombol "+ Tambah Baris" diklik --}}
<template id="template-baris">
    @include('transaksi._baris', ['i' => '__INDEX__', 'item' => []])
</template>

<script>
    (function () {
        const tbody = document.getElementById('baris-barang');
        const cetakan = document.getElementById('template-baris').innerHTML;
        let index = {{ empty($items) ? 0 : max(array_keys($items)) + 1 }};

        document.getElementById('tambah-baris').addEventListener('click', function () {
            tbody.insertAdjacentHTML('beforeend', cetakan.replaceAll('__INDEX__', index++));
        });

        tbody.addEventListener('click', function (e) {
            if (!e.target.classList.contains('hapus-baris')) return;

            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal harus ada satu barang.');
            }
        });
    })();
</script>