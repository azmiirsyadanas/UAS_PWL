<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\PromoService;

class KeranjangController extends BaseController
{
    protected $promoService;

    public function __construct()
    {
        $this->promoService = new PromoService();
        helper(['form', 'url']);
    }

    public function index()
    {
        $session = session();
        $cart = $session->get('cart') ?: [];

        // Hitung total_harga dari keranjang belanja
        $total_harga = 0;
        foreach ($cart as $item) {
            $total_harga += $item['total'];
        }

        // Ambil kode voucher dari query parameter atau session (untuk checkout nanti)
        $voucher_code = $this->request->getGet('voucher_code') ?: $session->get('voucher_code') ?: '';
        
        // Simpan kode voucher di session agar tidak hilang saat refresh/action lain
        $session->set('voucher_code', $voucher_code);

        // Lakukan perhitungan menggunakan PromoService
        $promoData = $this->promoService->hitung_semua($total_harga, $voucher_code);

        $data = [
            'cart'           => $cart,
            'total_harga'    => $promoData['total_harga'],
            'biaya_jasa'     => $promoData['biaya_jasa'],
            'voucher_code'   => $promoData['voucher_code'],
            'diskon_voucher' => $promoData['diskon_voucher'],
            'free_mouse'     => $promoData['free_mouse'],
            'subtotal'       => $promoData['subtotal'],
            'ppn'            => $promoData['ppn'],
            'total_bayar'    => $promoData['total_bayar'],
            'hlm'            => 'Keranjang',
        ];

        return view('v_keranjang', $data);
    }

    public function tambah()
    {
        $session = session();

        // Ambil whitelist produk dari ProdukController (single source of truth)
        $produkValid = \App\Controllers\ProdukController::getWhitelist();

        // Validasi input dasar
        $rules = [
            'nama_barang' => 'required',
            'jumlah'      => 'required|integer|greater_than[0]',
            'harga'       => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/produk')->with('failed', 'Permintaan tidak valid.');
        }

        $nama_barang = $this->request->getPost('nama_barang');
        $jumlah      = (int) $this->request->getPost('jumlah');

        // Pastikan nama produk ada di whitelist
        if (!array_key_exists($nama_barang, $produkValid)) {
            return redirect()->to('/produk')->with('failed', 'Produk tidak valid.');
        }

        // Harga selalu dari server — tidak percaya nilai dari POST
        $harga = $produkValid[$nama_barang];
        $total = $jumlah * $harga;

        $cart   = $session->get('cart') ?: [];
        $cart[] = [
            'nama_barang' => $nama_barang,
            'jumlah'      => $jumlah,
            'harga'       => $harga,
            'total'       => $total
        ];

        $session->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', "{$nama_barang} (x{$jumlah}) berhasil ditambahkan ke keranjang!");
    }




    public function hapus()
    {
        $session = session();
        $index = $this->request->getPost('index');

        if ($index !== null) {
            $cart = $session->get('cart') ?: [];
            if (isset($cart[$index])) {
                unset($cart[$index]);
                // Re-index array agar index tetap berurutan
                $cart = array_values($cart);
                $session->set('cart', $cart);
                return redirect()->to('/keranjang')->with('success', 'Barang berhasil dihapus!');
            }
        }

        return redirect()->to('/keranjang')->with('failed', 'Gagal menghapus barang.');
    }
}
