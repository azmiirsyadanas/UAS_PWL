<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('failed')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i>
        <?= session()->getFlashdata('failed') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Banner Promo -->
<div class="alert border-0 mb-4 py-3 px-4 d-flex align-items-center gap-3"
     style="background: linear-gradient(135deg,#4e73df22,#1cc88a22); border-left: 4px solid #4e73df !important;">
    <i class="bi bi-stars fs-2 text-warning flex-shrink-0"></i>
    <div>
        <div class="fw-bold text-dark mb-1">🎉 Promo Akhir Tahun — Free Mouse!</div>
        <div class="small text-muted">
            Belanja total <strong>lebih dari Rp 15.000.000</strong> dan dapatkan
            <strong>Free Mouse senilai Rp 150.000</strong>.
            Gunakan voucher <code class="text-danger fw-bold">PROMO2025</code>,
            <code class="text-danger fw-bold">PROMO2026</code>, atau
            <code class="text-danger fw-bold">AKHIRTAHUN</code> di halaman keranjang.
        </div>
    </div>
    <a href="<?= base_url('keranjang') ?>" class="btn btn-sm btn-primary ms-auto flex-shrink-0 px-3 shadow-sm">
        <i class="bi bi-cart3 me-1"></i>Lihat Keranjang
    </a>
</div>

<?php foreach ($grouped as $kategori => $items): ?>
    <!-- ====== KATEGORI: <?= esc($kategori) ?> ====== -->
    <div class="mb-2 mt-4 d-flex align-items-center gap-2">
        <?php
            $kategoriIcon = [
                'Laptop'   => 'bi-laptop text-primary',
                'Mouse'    => 'bi-mouse2 text-success',
                'Keyboard' => 'bi-keyboard text-purple',
                'Headset'  => 'bi-headset text-danger',
                'Monitor'  => 'bi-display text-info',
                'Webcam'   => 'bi-camera-video text-warning',
            ];
            $iconClass = $kategoriIcon[$kategori] ?? 'bi-box text-secondary';
        ?>
        <i class="bi <?= $iconClass ?> fs-5"></i>
        <h5 class="fw-bold mb-0 text-dark"><?= esc($kategori) ?></h5>
        <span class="badge bg-secondary rounded-pill"><?= count($items) ?> produk</span>
        <hr class="flex-grow-1 ms-2 my-0 opacity-25">
    </div>

    <div class="row g-3 mb-2">
        <?php foreach ($items as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm overflow-hidden position-relative">

                    <!-- Badge pojok kanan atas -->
                    <?php if ($p['badge']): ?>
                        <span class="position-absolute top-0 end-0 m-2 badge text-white shadow-sm"
                              style="background:<?= esc($p['warna']) ?>;font-size:.72rem;">
                            <?= esc($p['badge']) ?>
                        </span>
                    <?php endif; ?>

                    <!-- Gambar / Icon fallback -->
                    <div class="card-img-top d-flex align-items-center justify-content-center"
                         style="height:160px;background:linear-gradient(135deg,<?= esc($p['warna']) ?>22,<?= esc($p['warna']) ?>11);">
                        <?php if ($p['gambar'] && file_exists(FCPATH . 'NiceAdmin/assets/img/' . $p['gambar'])): ?>
                            <img src="<?= base_url('NiceAdmin/assets/img/' . $p['gambar']) ?>"
                                 alt="<?= esc($p['nama']) ?>"
                                 style="max-height:140px;max-width:100%;object-fit:contain;">
                        <?php else: ?>
                            <i class="bi <?= esc($p['icon']) ?>" style="font-size:5rem;color:<?= esc($p['warna']) ?>;opacity:.6;"></i>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column py-3">
                        <!-- Kategori pill kecil -->
                        <span class="badge rounded-pill mb-2 align-self-start"
                              style="background:<?= esc($p['warna']) ?>22;color:<?= esc($p['warna']) ?>;font-size:.7rem;">
                            <?= esc($p['kategori']) ?>
                        </span>

                        <h6 class="fw-bold text-dark mb-1"><?= esc($p['nama']) ?></h6>
                        <p class="text-muted small mb-2 lh-sm"><?= esc($p['spesifikasi']) ?></p>

                        <!-- Indikator promo free mouse -->
                        <?php if ($p['harga'] > 15000000): ?>
                            <span class="badge bg-success py-1 px-2 mb-2 align-self-start small">
                                <i class="bi bi-gift-fill me-1"></i>Beli 1 → Free Mouse!
                            </span>
                        <?php elseif ($p['harga'] * 2 >= 15000000): ?>
                            <span class="badge bg-warning text-dark py-1 px-2 mb-2 align-self-start small">
                                <i class="bi bi-gift me-1"></i>Beli 2 → Free Mouse!
                            </span>
                        <?php endif; ?>

                        <p class="fw-bold fs-6 text-primary mt-auto mb-3">
                            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                        </p>

                        <form action="<?= base_url('keranjang/tambah') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="nama_barang" value="<?= esc($p['nama']) ?>">
                            <input type="hidden" name="harga"       value="<?= $p['harga'] ?>">

                            <div class="row g-2 align-items-center">
                                <div class="col-5">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light border-0 text-muted">
                                            <i class="bi bi-123"></i>
                                        </span>
                                        <input type="number" name="jumlah"
                                               class="form-control form-control-sm border-0 bg-light text-center"
                                               value="1" min="1" max="10" required>
                                    </div>
                                </div>
                                <div class="col-7">
                                    <button type="submit"
                                            class="btn btn-sm w-100 text-white shadow-sm fw-semibold"
                                            style="background:<?= esc($p['warna']) ?>;">
                                        <i class="bi bi-cart-plus me-1"></i>Tambah
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<!-- CTA bawah -->
<div class="mt-4 p-4 rounded shadow-sm d-flex justify-content-between align-items-center"
     style="background: linear-gradient(135deg, #4e73df, #224abe);">
    <div class="text-white">
        <h6 class="fw-bold mb-1"><i class="bi bi-cart3 me-2"></i>Sudah pilih produk?</h6>
        <p class="mb-0 small opacity-75">Pergi ke keranjang untuk menerapkan voucher promo &amp; checkout.</p>
    </div>
    <a href="<?= base_url('keranjang') ?>"
       class="btn btn-light text-primary fw-bold px-4 ms-3 flex-shrink-0 shadow">
        <i class="bi bi-bag-check me-1"></i>Lihat Keranjang
    </a>
</div>

<?= $this->endSection() ?>