<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <!-- Card Utama Selamat Datang -->
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white shadow-sm border-0 mb-0">
            <div class="card-body py-4">
                <h4 class="fw-bold mb-1"><i class="bi bi-shop-window"></i> Selamat Datang di Toko Laptop E-Commerce</h4>
                <p class="mb-0 opacity-75">Kelola keranjang belanja laptop Anda, terapkan voucher promo akhir tahun, dan nikmati berbagai penawaran menarik!</p>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi -->
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body pt-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title p-0 m-0"><i class="bi bi-clock-history"></i> Riwayat Transaksi Penjualan</h5>
                    <a href="<?= base_url('keranjang') ?>" class="btn btn-primary btn-sm">
                        <i class="bi bi-cart3"></i> Ke Keranjang / Kasir
                    </a>
                </div>

                <?php if (empty($transactions)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-folder-x" style="font-size: 3rem;"></i>
                        <p class="mt-2 mb-0">Belum ada transaksi yang tercatat di database.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50" class="text-center">ID</th>
                                    <th width="150">Waktu</th>
                                    <th>Daftar Laptop</th>
                                    <th width="140" class="text-end">Total Harga</th>
                                    <th width="120" class="text-end">Biaya Jasa</th>
                                    <th width="120" class="text-center">Voucher</th>
                                    <th width="120" class="text-end">Diskon</th>
                                    <th width="120" class="text-end">Free Mouse</th>
                                    <th width="150" class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $tx): ?>
                                    <tr>
                                        <td class="text-center fw-semibold">#<?= $tx['id'] ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($tx['created_at'])) ?></td>
                                        <td>
                                            <ul class="list-unstyled mb-0 ps-0">
                                                <?php foreach ($tx['items'] as $item): ?>
                                                    <li>
                                                        <i class="bi bi-laptop text-primary me-1"></i>
                                                        <strong><?= esc($item['nama_barang']) ?></strong> 
                                                        <span class="badge bg-secondary ms-1">x<?= $item['jumlah'] ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </td>
                                        <td class="text-end">Rp <?= number_format($tx['total_harga'], 0, ',', '.') ?></td>
                                        <td class="text-end text-danger">+Rp <?= number_format($tx['biaya_jasa'], 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <?php if ($tx['voucher_code']): ?>
                                                <span class="badge bg-success font-monospace"><?= esc($tx['voucher_code']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-success">-Rp <?= number_format($tx['diskon_voucher'], 0, ',', '.') ?></td>
                                        <td class="text-end text-success">
                                            <?php if ($tx['free_mouse'] > 0): ?>
                                                -Rp <?= number_format($tx['free_mouse'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                Rp 0
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end fw-bold text-primary">Rp <?= number_format($tx['subtotal'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>