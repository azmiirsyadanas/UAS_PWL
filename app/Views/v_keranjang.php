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

<?php if (empty($cart)): ?>
    <!-- Keranjang Kosong -->
    <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">Keranjang Anda Kosong</h5>
            <p class="text-muted mb-4">Silakan pilih laptop terlebih dahulu dari halaman Produk.</p>
            <a href="<?= base_url('produk') ?>" class="btn btn-primary px-5">
                <i class="bi bi-laptop me-2"></i>Lihat Produk Laptop
            </a>
        </div>
    </div>

<?php else: ?>
    <div class="row g-4">

        <!-- Kolom Kiri: Daftar Item Keranjang -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body pt-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title p-0 m-0 fw-bold">
                            <i class="bi bi-cart3 text-primary me-2"></i>Keranjang Belanja
                        </h5>
                        <span class="badge bg-primary rounded-pill"><?= count($cart) ?> item</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th>Nama Laptop</th>
                                    <th width="90" class="text-center">Qty</th>
                                    <th width="160" class="text-end">Harga Satuan</th>
                                    <th width="160" class="text-end">Subtotal</th>
                                    <th width="80" class="text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $index => $item): ?>
                                    <tr>
                                        <td class="text-center text-muted"><?= $index + 1 ?></td>
                                        <td>
                                            <span class="fw-semibold text-dark"><?= esc($item['nama_barang']) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary rounded-pill"><?= $item['jumlah'] ?>x</span>
                                        </td>
                                        <td class="text-end text-muted">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                        <td class="text-end fw-semibold text-dark">Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <form action="<?= base_url('keranjang/hapus') ?>" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="index" value="<?= $index ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        <a href="<?= base_url('produk') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Tambah Produk Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Voucher & Ringkasan Biaya -->
        <div class="col-lg-4">

            <!-- Input Voucher -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body pt-3">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-ticket-perforated text-warning me-2"></i>Kode Voucher Promo
                    </h6>

                    <form action="<?= base_url('keranjang') ?>" method="GET">
                        <div class="input-group">
                            <input
                                type="text"
                                name="voucher_code"
                                class="form-control text-uppercase fw-semibold"
                                placeholder="Masukkan kode voucher"
                                value="<?= esc($voucher_code) ?>"
                            >
                            <button type="submit" class="btn btn-warning fw-semibold">
                                Terapkan
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 p-2 bg-light rounded small text-muted">
                        <div class="mb-1 fw-semibold text-dark">Voucher Tersedia:</div>
                        <div><code>PROMO2025</code> — Diskon <strong>10%</strong></div>
                        <div><code>PROMO2026</code> — Diskon <strong>15%</strong></div>
                        <div><code>AKHIRTAHUN</code> — Diskon <strong>25%</strong></div>
                    </div>

                    <?php if (!empty($voucher_code) && $diskon_voucher > 0): ?>
                        <div class="alert alert-success py-2 px-3 mt-3 mb-0 small d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Voucher <strong><?= esc(strtoupper($voucher_code)) ?></strong> berhasil diterapkan!
                        </div>
                    <?php elseif (!empty($voucher_code) && $diskon_voucher == 0): ?>
                        <div class="alert alert-danger py-2 px-3 mt-3 mb-0 small d-flex align-items-center">
                            <i class="bi bi-x-circle-fill me-2"></i>
                            Kode voucher tidak valid.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Ringkasan Biaya -->
            <div class="card shadow-sm border-0">
                <div class="card-body pt-3">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-receipt text-primary me-2"></i>Ringkasan Pembayaran
                    </h6>

                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Total Harga</span>
                            <span class="fw-semibold">Rp <?= number_format($total_harga, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Biaya Jasa</span>
                            <span class="text-danger">+ Rp <?= number_format($biaya_jasa, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Diskon Voucher</span>
                            <span class="text-success">- Rp <?= number_format($diskon_voucher, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Free Mouse 🖱️</span>
                            <span class="text-success">- Rp <?= number_format($free_mouse, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Subtotal (sebelum pajak)</span>
                            <span class="fw-semibold">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">
                                PPN <span class="badge bg-secondary rounded-pill ms-1" style="font-size:.65rem;">11%</span>
                            </span>
                            <span class="text-danger">+ Rp <?= number_format($ppn, 0, ',', '.') ?></span>
                        </li>
                        <li class="d-flex justify-content-between pt-3 pb-1">
                            <span class="fw-bold fs-6">Total Bayar <small class="text-muted fw-normal">(incl. PPN)</small></span>
                            <span class="fw-bold fs-5 text-primary">Rp <?= number_format($total_bayar, 0, ',', '.') ?></span>
                        </li>
                    </ul>

                    <?php if ($free_mouse > 0): ?>
                        <div class="alert alert-success py-2 mt-3 mb-3 small d-flex align-items-center">
                            <i class="bi bi-gift-fill me-2 fs-5"></i>
                            <span>Selamat! Anda mendapatkan <strong>Free Mouse Rp 150.000</strong>!</span>
                        </div>
                    <?php else: ?>
                        <div class="mt-3 mb-3"></div>
                    <?php endif; ?>

                    <a href="<?= base_url('checkout') ?>" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                        <i class="bi bi-credit-card-2-front me-2"></i>Checkout Sekarang
                    </a>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>