<?php

namespace App\Services;

class PromoService
{
    /** PPN Indonesia = 11% */
    const TARIF_PPN = 0.11;

    /**
     * Hitung biaya jasa berdasarkan total harga.
     * <= Rp 11.000.000 → 1% | > Rp 11.000.000 → 2%
     */
    public function hitung_biaya_jasa(float $total_harga): float
    {
        return ($total_harga <= 11000000)
            ? $total_harga * 0.01
            : $total_harga * 0.02;
    }

    /**
     * Hitung diskon voucher dari total harga pembelian.
     * PROMO2025 → 10% | PROMO2026 → 15% | AKHIRTAHUN → 25%
     */
    public function hitung_diskon_voucher(float $total_harga, ?string $voucher_code): float
    {
        if (empty($voucher_code)) {
            return 0.0;
        }

        switch (strtoupper(trim($voucher_code))) {
            case 'PROMO2025':   return $total_harga * 0.10;
            case 'PROMO2026':   return $total_harga * 0.15;
            case 'AKHIRTAHUN':  return $total_harga * 0.25;
            default:            return 0.0;
        }
    }

    /**
     * Hitung nilai free mouse.
     * total_harga > Rp 15.000.000 → free mouse Rp 150.000
     */
    public function hitung_free_mouse(float $total_harga): float
    {
        return ($total_harga > 15000000) ? 150000.0 : 0.0;
    }

    /**
     * Hitung subtotal sebelum PPN.
     * subtotal = total_harga + biaya_jasa - diskon_voucher - free_mouse
     */
    public function hitung_subtotal(float $total_harga, float $biaya_jasa, float $diskon_voucher, float $free_mouse): float
    {
        return $total_harga + $biaya_jasa - $diskon_voucher - $free_mouse;
    }

    /**
     * Hitung PPN 11% dari subtotal (setelah diskon & biaya jasa).
     */
    public function hitung_ppn(float $subtotal): float
    {
        return $subtotal * self::TARIF_PPN;
    }

    /**
     * Hitung total bayar akhir = subtotal + PPN.
     */
    public function hitung_total_bayar(float $subtotal, float $ppn): float
    {
        return $subtotal + $ppn;
    }

    /**
     * Fungsi utama: hitung semua komponen biaya sekaligus.
     *
     * Urutan kalkulasi:
     *   1. total_harga    = jumlah harga barang di keranjang
     *   2. biaya_jasa     = 1% atau 2% dari total_harga
     *   3. diskon_voucher = % dari total_harga sesuai kode voucher
     *   4. free_mouse     = Rp 150.000 jika total_harga > 15jt
     *   5. subtotal       = total_harga + biaya_jasa - diskon - free_mouse
     *   6. ppn            = 11% × subtotal
     *   7. total_bayar    = subtotal + ppn
     */
    public function hitung_semua(float $total_harga, ?string $voucher_code): array
    {
        $biaya_jasa     = $this->hitung_biaya_jasa($total_harga);
        $diskon_voucher = $this->hitung_diskon_voucher($total_harga, $voucher_code);
        $free_mouse     = $this->hitung_free_mouse($total_harga);
        $subtotal       = $this->hitung_subtotal($total_harga, $biaya_jasa, $diskon_voucher, $free_mouse);
        $ppn            = $this->hitung_ppn($subtotal);
        $total_bayar    = $this->hitung_total_bayar($subtotal, $ppn);

        return [
            'total_harga'    => $total_harga,
            'biaya_jasa'     => $biaya_jasa,
            'voucher_code'   => $voucher_code,
            'diskon_voucher' => $diskon_voucher,
            'free_mouse'     => $free_mouse,
            'subtotal'       => $subtotal,
            'ppn'            => $ppn,
            'total_bayar'    => $total_bayar,
        ];
    }
}
