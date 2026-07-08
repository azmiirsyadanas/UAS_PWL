<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('errors') || session()->getFlashdata('failed')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php if (session()->getFlashdata('failed')): ?>
            <?= session()->getFlashdata('failed') ?>
        <?php else: ?>
            <strong>Mohon lengkapi data berikut:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('checkout') ?>" method="POST" id="formCheckout">
    <?= csrf_field() ?>

    <div class="row g-4">

        <!-- ===== KOLOM KIRI: Detail Pesanan ===== -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">
                        <i class="bi bi-person-lines-fill text-primary me-2"></i>Detail Pesanan
                    </h5>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            value="<?= old('nama') ?>"
                            required
                        >
                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="alamat"
                            name="alamat"
                            class="form-control"
                            placeholder="Nama jalan, nomor rumah, RT/RW"
                            value="<?= old('alamat') ?>"
                            required
                        >
                    </div>

                    <!-- Kelurahan -->
                    <div class="mb-3">
                        <label for="kelurahan" class="form-label fw-semibold">Kelurahan <span class="text-danger">*</span></label>
                        <select id="kelurahan" name="kelurahan" class="form-select" required>
                            <option value="" disabled <?= old('kelurahan') ? '' : 'selected' ?>>-- Pilih Kelurahan --</option>
                            <?php foreach ($kelurahan_list as $kel): ?>
                                <option value="<?= esc($kel) ?>" <?= old('kelurahan') === $kel ? 'selected' : '' ?>>
                                    <?= esc($kel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Layanan Pengiriman -->
                    <div class="mb-3">
                        <label for="layanan_pengiriman" class="form-label fw-semibold">Layanan Pengiriman <span class="text-danger">*</span></label>
                        <select id="layanan_pengiriman" name="layanan_pengiriman" class="form-select" required onchange="updateOngkir(this)">
                            <option value="" disabled <?= old('layanan_pengiriman') ? '' : 'selected' ?>>-- Pilih Layanan --</option>
                            <?php foreach ($layanan_list as $label => $biaya): ?>
                                <option
                                    value="<?= esc($label) ?>"
                                    data-ongkir="<?= $biaya ?>"
                                    <?= old('layanan_pengiriman') === $label ? 'selected' : '' ?>
                                >
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Ongkir -->
                    <div class="mb-3">
                        <label for="ongkir" class="form-label fw-semibold">Ongkir</label>
                        <div class="input-group">
                            <span class="input-group-text text-muted">Rp</span>
                            <input
                                type="number"
                                id="ongkir"
                                name="ongkir"
                                class="form-control"
                                value="<?= old('ongkir', 0) ?>"
                                min="0"
                                readonly
                            >
                        </div>
                        <div class="form-text text-muted">Otomatis terisi saat memilih layanan pengiriman.</div>
                    </div>

                    <!-- Kode Voucher (tampilan saja, sudah diterapkan dari keranjang) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Voucher</label>
                        <input
                            type="text"
                            class="form-control text-uppercase fw-semibold <?= !empty($voucher_code) && $diskon_voucher > 0 ? 'is-valid' : '' ?>"
                            value="<?= esc($voucher_code) ?>"
                            readonly
                        >
                        <?php if (!empty($voucher_code) && $diskon_voucher > 0): ?>
                            <div class="valid-feedback d-block">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Voucher <strong><?= esc(strtoupper($voucher_code)) ?></strong> aktif — hemat
                                <strong>Rp <?= number_format($diskon_voucher, 0, ',', '.') ?></strong>
                            </div>
                        <?php elseif (empty($voucher_code)): ?>
                            <div class="form-text text-muted">
                                Belum ada voucher. <a href="<?= base_url('keranjang') ?>">Terapkan dari keranjang</a>.
                            </div>
                        <?php endif; ?>
                        <div class="form-text text-muted mt-1">
                            Tersedia: <code>PROMO2025</code> (10%), <code>PROMO2026</code> (15%), <code>AKHIRTAHUN</code> (25%)
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="<?= base_url('keranjang') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary fw-bold flex-grow-1">
                            <i class="bi bi-bag-check-fill me-2"></i>Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== KOLOM KANAN: Ringkasan Pesanan ===== -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-4">
                        <i class="bi bi-receipt text-primary me-2"></i>Ringkasan Pesanan
                    </h5>

                    <!-- Tabel item -->
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Sub Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($item['nama_barang']) ?></td>
                                        <td class="text-end text-muted small">IDR <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                        <td class="text-center"><?= $item['jumlah'] ?></td>
                                        <td class="text-end fw-semibold">IDR <?= number_format($item['total'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Rincian biaya -->
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-semibold">IDR <?= number_format($total_harga, 0, ',', '.') ?></span>
                        </li>

                        <?php if ($diskon_voucher > 0): ?>
                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-danger">Diskon Voucher</span>
                            <span class="text-danger fw-semibold">-IDR <?= number_format($diskon_voucher, 0, ',', '.') ?>
                                <?php
                                    $pct = '';
                                    if (!empty($voucher_code)) {
                                        switch (strtoupper(trim($voucher_code))) {
                                            case 'PROMO2025': $pct = '(10%)'; break;
                                            case 'PROMO2026': $pct = '(15%)'; break;
                                            case 'AKHIRTAHUN': $pct = '(25%)'; break;
                                        }
                                    }
                                    echo $pct ? "<small class='text-muted'>$pct</small>" : '';
                                ?>
                            </span>
                        </li>
                        <?php endif; ?>

                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-muted">Biaya Jasa</span>
                            <span class="fw-semibold">IDR <?= number_format($biaya_jasa, 0, ',', '.') ?></span>
                        </li>

                        <?php if ($free_mouse > 0): ?>
                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-success">Free Mouse 🖱️</span>
                            <span class="text-success fw-semibold">-IDR <?= number_format($free_mouse, 0, ',', '.') ?></span>
                        </li>
                        <?php endif; ?>

                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-muted">
                                Subtotal (+Jasa<?= $diskon_voucher > 0 ? '-Voucher' : '' ?><?= $free_mouse > 0 ? '-Free Mouse' : '' ?>)
                            </span>
                            <span class="fw-semibold">IDR <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </li>

                        <li class="d-flex justify-content-between py-2 border-top">
                            <span class="text-muted">PPN <span class="badge bg-secondary rounded-pill ms-1" style="font-size:.65rem;">11%</span></span>
                            <span class="fw-semibold">IDR <?= number_format($ppn, 0, ',', '.') ?></span>
                        </li>

                        <li class="d-flex justify-content-between py-2 border-top" id="row-ongkir">
                            <span class="text-muted">Ongkir</span>
                            <span class="fw-semibold" id="display-ongkir">IDR 0</span>
                        </li>

                        <li class="d-flex justify-content-between py-3 border-top border-2">
                            <span class="fw-bold fs-6">Grand Total <small class="text-muted fw-normal">(incl. Ongkir)</small></span>
                            <span class="fw-bold fs-5 text-primary" id="display-grand-total">
                                IDR <?= number_format($total_bayar, 0, ',', '.') ?>
                            </span>
                        </li>
                    </ul>

                    <?php if ($free_mouse > 0): ?>
                        <div class="alert alert-success py-2 mt-2 mb-0 small d-flex align-items-center">
                            <i class="bi bi-gift-fill me-2 fs-5"></i>
                            <span>Selamat! Anda mendapatkan <strong>Free Mouse Rp 150.000</strong>!</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div><!-- end row -->
</form>

<script>
    // Base total_bayar tanpa ongkir (dari server)
    const baseTotalBayar = <?= $total_bayar ?>;

    function formatIDR(number) {
        return 'IDR ' + Math.round(number).toLocaleString('id-ID');
    }

    function updateOngkir(selectEl) {
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const ongkir = parseFloat(selectedOption.dataset.ongkir) || 0;

        // Isi field ongkir
        document.getElementById('ongkir').value = ongkir;

        // Update display ringkasan
        document.getElementById('display-ongkir').textContent = formatIDR(ongkir);
        document.getElementById('display-grand-total').textContent = formatIDR(baseTotalBayar + ongkir);
    }

    // Inisialisasi jika ada nilai old() saat validasi gagal
    document.addEventListener('DOMContentLoaded', function () {
        const selectLayanan = document.getElementById('layanan_pengiriman');
        if (selectLayanan.value) {
            updateOngkir(selectLayanan);
        }
    });
</script>

<?= $this->endSection() ?>
