<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm">
    <div class="card-body py-4">

        <!-- Header sukses -->
        <div class="text-center mb-4">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 mb-3"
                 style="width:80px;height:80px;">
                <i class="bi bi-check-circle-fill text-success" style="font-size:2.8rem;"></i>
            </div>
            <h4 class="fw-bold text-success mb-1">Checkout Berhasil!</h4>
            <p class="text-muted mb-0">Transaksi Anda telah berhasil diproses dan disimpan.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <!-- Info transaksi -->
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body py-3 px-4">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="bi bi-receipt me-2"></i>Rincian Transaksi
                        </h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted" width="170">ID Transaksi</td>
                                <td class="fw-semibold">: #<?= str_pad($transaction['id'], 6, '0', STR_PAD_LEFT) ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Waktu Transaksi</td>
                                <td>: <?= date('d M Y, H:i', strtotime($transaction['created_at'])) ?> WIB</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td>: <span class="badge bg-success">✓ Lunas (Paid)</span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Daftar barang -->
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body py-3 px-4">
                        <h6 class="fw-bold text-secondary mb-3">
                            <i class="bi bi-bag me-2"></i>Barang yang Dibeli
                        </h6>
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-white">
                                <tr class="border-bottom">
                                    <th class="fw-semibold text-muted small">Produk</th>
                                    <th class="text-center fw-semibold text-muted small">Qty</th>
                                    <th class="text-end fw-semibold text-muted small">Harga</th>
                                    <th class="text-end fw-semibold text-muted small">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= esc($item['nama_barang']) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary rounded-pill"><?= $item['jumlah'] ?>x</span>
                                        </td>
                                        <td class="text-end text-muted small">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                        <td class="text-end fw-semibold">Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Ringkasan biaya + PPN -->
                <div class="card border-0 bg-light mb-3">
                    <div class="card-body py-3 px-4">
                        <h6 class="fw-bold text-secondary mb-3">
                            <i class="bi bi-cash-coin me-2"></i>Ringkasan Biaya
                        </h6>

                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted">Total Harga Barang</td>
                                <td class="text-end">Rp <?= number_format($transaction['total_harga'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Biaya Jasa</td>
                                <td class="text-end text-danger">+ Rp <?= number_format($transaction['biaya_jasa'], 0, ',', '.') ?></td>
                            </tr>

                            <?php if ($transaction['voucher_code']): ?>
                                <tr>
                                    <td class="text-muted">
                                        Diskon Voucher
                                        <span class="badge bg-success ms-1 small"><?= esc($transaction['voucher_code']) ?></span>
                                    </td>
                                    <td class="text-end text-success">- Rp <?= number_format($transaction['diskon_voucher'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endif; ?>

                            <?php if ($transaction['free_mouse'] > 0): ?>
                                <tr>
                                    <td class="text-muted">Free Mouse Promo 🖱️</td>
                                    <td class="text-end text-success">- Rp <?= number_format($transaction['free_mouse'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endif; ?>

                            <!-- Subtotal sebelum PPN -->
                            <tr class="border-top">
                                <td class="text-muted pt-2">Subtotal (sebelum pajak)</td>
                                <td class="text-end pt-2 fw-semibold">Rp <?= number_format($transaction['subtotal'], 0, ',', '.') ?></td>
                            </tr>

                            <!-- PPN 11% -->
                            <tr>
                                <td>
                                    <span class="text-muted">PPN</span>
                                    <span class="badge bg-warning text-dark rounded-pill ms-1" style="font-size:.65rem;">11%</span>
                                </td>
                                <td class="text-end text-danger">
                                    + Rp <?= number_format($transaction['ppn'] ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>

                            <!-- Total Bayar Akhir -->
                            <tr class="border-top">
                                <td class="fw-bold fs-6 pt-2">
                                    Total Bayar
                                    <small class="text-muted fw-normal">(incl. PPN 11%)</small>
                                </td>
                                <td class="text-end text-primary fw-bold fs-5 pt-2">
                                    Rp <?= number_format($transaction['total_bayar'] ?? ($transaction['subtotal'] + ($transaction['ppn'] ?? 0)), 0, ',', '.') ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Alert free mouse -->
                <?php if ($transaction['free_mouse'] > 0): ?>
                    <div class="alert alert-success d-flex align-items-center py-3 mb-3">
                        <i class="bi bi-gift-fill me-3 fs-4 flex-shrink-0"></i>
                        <div>
                            <strong>Selamat!</strong> Anda mendapatkan
                            <strong>1x Mouse gratis senilai Rp 150.000</strong>
                            karena total belanja melebihi Rp 15.000.000.
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tombol aksi -->
                <div class="d-flex gap-2 justify-content-center mt-2">
                    <a href="<?= base_url('produk') ?>" class="btn btn-outline-primary px-4">
                        <i class="bi bi-bag me-1"></i>Belanja Lagi
                    </a>
                    <a href="<?= base_url() ?>" class="btn btn-primary px-4">
                        <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
