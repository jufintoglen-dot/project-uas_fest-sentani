<?= $this->extend('layout/template') ?>
<?= $this->section('judul') ?>Pemesanan Tiket Baru<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<?php
$oldIds = (array) old('jenis_tiket_id', ['']);
$oldJml = (array) old('jumlah', [1]);
$opsi = static function (array $pilihan, $dipilih): string {
    $h = '<option value="">-- pilih tiket --</option>';
    $grup = '';
    foreach ($pilihan as $p) {
        $g = $p['kode_acara'] . ' · ' . $p['nama_acara'] . ' (' . tanggal_indo($p['tanggal']) . ')';
        if ($g !== $grup) {
            if ($grup !== '') { $h .= '</optgroup>'; }
            $h .= '<optgroup label="' . esc($g, 'attr') . '">';
            $grup = $g;
        }
        $label = $p['nama_tiket'] . ' – ' . ((float) $p['harga'] == 0 ? 'Gratis' : rupiah($p['harga'])) . ' (sisa ' . (int) $p['sisa'] . ')';
        $h .= '<option value="' . (int) $p['id'] . '" data-harga="' . (float) $p['harga'] . '" data-sisa="' . (int) $p['sisa'] . '"'
            . ((string) $dipilih === (string) $p['id'] ? ' selected' : '') . '>' . esc($label) . '</option>';
    }

    return $h . ($grup !== '' ? '</optgroup>' : '');
};
?>
<form action="<?= site_url('pemesanan/store') ?>" method="post" id="formPesan">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Data pengunjung</div><div class="card-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="nama_pengunjung">Nama pengunjung</label>
                    <input type="text" class="form-control" id="nama_pengunjung" name="nama_pengunjung" maxlength="100" value="<?= esc(old('nama_pengunjung')) ?>" required></div>
                <div class="col-md-6"><label class="form-label" for="no_hp">Nomor HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="20" placeholder="0812xxxxxxx" value="<?= esc(old('no_hp')) ?>" required></div>
                <div class="col-12"><label class="form-label" for="asal_daerah">Asal daerah (opsional)</label>
                    <input type="text" class="form-control" id="asal_daerah" name="asal_daerah" maxlength="80" value="<?= esc(old('asal_daerah')) ?>"></div>
            </div></div></div>

            <div class="card shadow-sm"><div class="card-header bg-white d-flex justify-content-between align-items-center fw-semibold">
                <span>Tiket yang dipesan <small class="text-muted fw-normal">(maks. <?= (int) $maks ?> tiket per pemesanan)</small></span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="tambahBaris"><i class="bi bi-plus-lg"></i> Tambah baris</button></div>
                <div class="card-body" id="barisTiket">
                    <?php foreach ($oldIds as $i => $idSel): ?>
                        <div class="row g-2 mb-2 baris align-items-center">
                            <div class="col-8"><select name="jenis_tiket_id[]" class="form-select pilih-tiket"><?= $opsi($pilihan, $idSel) ?></select></div>
                            <div class="col-3"><input type="number" name="jumlah[]" class="form-control jumlah" min="1" max="<?= (int) $maks ?>" value="<?= esc($oldJml[$i] ?? 1) ?>"></div>
                            <div class="col-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-baris"><i class="bi bi-x-lg"></i></button></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if (! $pilihan): ?><div class="card-footer text-danger small">Tidak ada tiket yang dapat dijual saat ini.</div><?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Pembayaran</div><div class="card-body">
                <div class="d-flex justify-content-between fs-5 mb-2"><span>Estimasi total</span><strong id="estTotal">Rp 0</strong></div>
                <div class="mb-3"><label class="form-label" for="metode">Metode bayar</label>
                    <select class="form-select" id="metode" name="metode">
                        <?php foreach (['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= old('metode', 'tunai') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="mb-3" id="grupBayar"><label class="form-label" for="jumlah_bayar">Uang diterima (Rp)</label>
                    <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" min="0" value="<?= esc(old('jumlah_bayar')) ?>"></div>
                <div class="d-flex justify-content-between mb-3" id="grupKembali"><span>Kembalian</span><strong id="estKembali">Rp 0</strong></div>
                <div class="alert alert-info small py-2">Total resmi dihitung ulang di server dari harga pada basis data. Pembayaran non-tunai dianggap lunas sesuai total.</div>
                <button type="submit" class="btn btn-accent w-100"><i class="bi bi-check2-circle"></i> Simpan dan Terbitkan Tiket</button>
            </div></div>
        </div>
    </div>
</form>

<template id="tplBaris">
    <div class="row g-2 mb-2 baris align-items-center">
        <div class="col-8"><select name="jenis_tiket_id[]" class="form-select pilih-tiket"><?= $opsi($pilihan, '') ?></select></div>
        <div class="col-3"><input type="number" name="jumlah[]" class="form-control jumlah" min="1" max="<?= (int) $maks ?>" value="1"></div>
        <div class="col-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger hapus-baris"><i class="bi bi-x-lg"></i></button></div>
    </div>
</template>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script>
(function () {
    const wadah = document.getElementById('barisTiket');
    const tpl = document.getElementById('tplBaris');
    const fmt = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function hitung() {
        let total = 0;
        wadah.querySelectorAll('.baris').forEach(b => {
            const opt = b.querySelector('.pilih-tiket').selectedOptions[0];
            const jml = parseInt(b.querySelector('.jumlah').value, 10) || 0;
            if (opt && opt.dataset.harga) { total += parseFloat(opt.dataset.harga) * jml; }
        });
        const tunai = document.getElementById('metode').value === 'tunai';
        document.getElementById('grupBayar').style.display = tunai ? '' : 'none';
        document.getElementById('grupKembali').style.display = tunai ? '' : 'none';
        const bayar = parseFloat(document.getElementById('jumlah_bayar').value) || 0;
        document.getElementById('estTotal').textContent = fmt(total);
        document.getElementById('estKembali').textContent = fmt(Math.max(0, bayar - total));
    }

    document.getElementById('tambahBaris').addEventListener('click', () => {
        wadah.appendChild(tpl.content.cloneNode(true));
        hitung();
    });
    wadah.addEventListener('click', e => {
        const tombol = e.target.closest('.hapus-baris');
        if (tombol && wadah.querySelectorAll('.baris').length > 1) { tombol.closest('.baris').remove(); hitung(); }
    });
    document.getElementById('formPesan').addEventListener('input', hitung);
    document.getElementById('formPesan').addEventListener('change', hitung);
    hitung();
})();
</script>
<?= $this->endSection() ?>
