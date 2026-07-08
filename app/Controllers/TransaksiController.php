<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;
use App\Services\PromoService;

class TransaksiController extends BaseController
{
    protected $transactionModel;
    protected $transactionItemModel;
    protected $promoService;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->transactionItemModel = new TransactionItemModel();
        $this->promoService = new PromoService();
        helper(['url', 'form']);
    }

    public function index()
    {
        return redirect()->to('/keranjang');
    }

    /**
     * Tampilkan halaman form checkout dengan detail pesanan & ringkasan.
     */
    public function form()
    {
        $session = session();
        $cart = $session->get('cart') ?: [];

        if (empty($cart)) {
            return redirect()->to('/keranjang')->with('failed', 'Keranjang belanja Anda kosong.');
        }

        // Hitung total_harga dari keranjang
        $total_harga = 0;
        foreach ($cart as $item) {
            $total_harga += $item['total'];
        }

        $voucher_code = $session->get('voucher_code') ?: '';
        $promoData    = $this->promoService->hitung_semua($total_harga, $voucher_code);

        // Daftar kelurahan Semarang (contoh representatif)
        $kelurahan_list = [
            'BARUSARI, SEMARANG SELATAN, SEMARANG',
            'BULUSTALAN, SEMARANG SELATAN, SEMARANG',
            'LAMPER KIDUL, SEMARANG SELATAN, SEMARANG',
            'LAMPER LOR, SEMARANG SELATAN, SEMARANG',
            'LAMPER TENGAH, SEMARANG SELATAN, SEMARANG',
            'MUGASSARI, SEMARANG SELATAN, SEMARANG',
            'PLEBURAN, SEMARANG SELATAN, SEMARANG',
            'RANDUSARI, SEMARANG SELATAN, SEMARANG',
            'WONOTINGAL, SEMARANG SELATAN, SEMARANG',
            'BANGUNHARJO, SEMARANG TENGAH, SEMARANG',
            'BRUMBUNGAN, SEMARANG TENGAH, SEMARANG',
            'GABAHAN, SEMARANG TENGAH, SEMARANG',
            'JAGALAN, SEMARANG TENGAH, SEMARANG',
            'KARANGKIDUL, SEMARANG TENGAH, SEMARANG',
            'KAUMAN, SEMARANG TENGAH, SEMARANG',
            'KRANGGAN, SEMARANG TENGAH, SEMARANG',
            'MIROTO, SEMARANG TENGAH, SEMARANG',
            'PEKUNDEN, SEMARANG TENGAH, SEMARANG',
            'PENDRIKAN KIDUL, SEMARANG TENGAH, SEMARANG',
            'PENDRIKAN LOR, SEMARANG TENGAH, SEMARANG',
            'SEKAYU, SEMARANG TENGAH, SEMARANG',
            'BANYUMANIK, BANYUMANIK, SEMARANG',
            'GEDAWANG, BANYUMANIK, SEMARANG',
            'JABUNGAN, BANYUMANIK, SEMARANG',
            'NGESREP, BANYUMANIK, SEMARANG',
            'PADANGSARI, BANYUMANIK, SEMARANG',
            'PEDALANGAN, BANYUMANIK, SEMARANG',
            'PUDAKPAYUNG, BANYUMANIK, SEMARANG',
            'SRONDOL KULON, BANYUMANIK, SEMARANG',
            'SRONDOL WETAN, BANYUMANIK, SEMARANG',
            'SUMURBOTO, BANYUMANIK, SEMARANG',
            'TINJOMOYO, BANYUMANIK, SEMARANG',
            'BULUSAN, TEMBALANG, SEMARANG',
            'JANGLI, TEMBALANG, SEMARANG',
            'KEDUNGMUNDU, TEMBALANG, SEMARANG',
            'KRAMAS, TEMBALANG, SEMARANG',
            'MANGUNHARJO, TEMBALANG, SEMARANG',
            'METESEH, TEMBALANG, SEMARANG',
            'ROWOSARI, TEMBALANG, SEMARANG',
            'SAMBIROTO, TEMBALANG, SEMARANG',
            'SENDANGGUWO, TEMBALANG, SEMARANG',
            'SENDANGMULYO, TEMBALANG, SEMARANG',
            'TEMBALANG, TEMBALANG, SEMARANG',
            'TANDANG, TEMBALANG, SEMARANG',
            'KALIWIRU, CANDISARI, SEMARANG',
            'KARANGANYAR GUNUNG, CANDISARI, SEMARANG',
            'JATINGALEH, CANDISARI, SEMARANG',
            'JOMBLANG, CANDISARI, SEMARANG',
            'CANDI, CANDISARI, SEMARANG',
            'WONOTINGAL, CANDISARI, SEMARANG',
            'TEGALSARI, CANDISARI, SEMARANG',
        ];
        sort($kelurahan_list);

        // Daftar layanan pengiriman
        $layanan_list = [
            'JNE Regular (REG) : estimasi 2-3 hari'  => 15000,
            'JNE City Courier (CTCYES) : estimasi 1 day' => 11000,
            'JNT Express : estimasi 2-3 hari'         => 12000,
            'SiCepat HALU : estimasi 1-2 hari'        => 13000,
            'AnterAja : estimasi 2-3 hari'             => 10000,
            'Gosend Same Day : estimasi hari ini'      => 25000,
        ];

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
            'kelurahan_list' => $kelurahan_list,
            'layanan_list'   => $layanan_list,
            'hlm'            => 'Checkout',
        ];

        return view('v_checkout', $data);
    }

    /**
     * Proses form checkout dan simpan ke database.
     */
    public function checkout()
    {
        $session = session();
        $cart = $session->get('cart') ?: [];

        if (empty($cart)) {
            return redirect()->to('/keranjang')->with('failed', 'Gagal checkout! Keranjang belanja Anda kosong.');
        }

        // Validasi input form
        $rules = [
            'nama'               => 'required|min_length[3]|max_length[100]',
            'alamat'             => 'required|min_length[5]|max_length[255]',
            'kelurahan'          => 'required',
            'layanan_pengiriman' => 'required',
            'ongkir'             => 'required|numeric|greater_than_equal_to[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/checkout')->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil data form
        $nama               = trim($this->request->getPost('nama'));
        $alamat             = trim($this->request->getPost('alamat'));
        $kelurahan          = $this->request->getPost('kelurahan');
        $layanan_pengiriman = $this->request->getPost('layanan_pengiriman');
        $ongkir             = (float) $this->request->getPost('ongkir');

        // Hitung total_harga dari cart (tidak percaya data POST)
        $total_harga = 0;
        foreach ($cart as $item) {
            $total_harga += $item['total'];
        }

        // Ambil voucher dari session, hitung promo
        $voucher_code = $session->get('voucher_code') ?: '';
        $promoData    = $this->promoService->hitung_semua($total_harga, $voucher_code);

        // Total bayar sudah termasuk ongkir
        $grand_total = $promoData['total_bayar'] + $ongkir;

        // Mulai database transaction
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Simpan ke tabel transactions
        $transactionData = [
            'nama'               => $nama,
            'alamat'             => $alamat,
            'kelurahan'          => $kelurahan,
            'layanan_pengiriman' => $layanan_pengiriman,
            'ongkir'             => $ongkir,
            'total_harga'        => $promoData['total_harga'],
            'biaya_jasa'         => $promoData['biaya_jasa'],
            'ppn'                => $promoData['ppn'],
            'voucher_code'       => !empty($promoData['voucher_code']) ? $promoData['voucher_code'] : null,
            'diskon_voucher'     => $promoData['diskon_voucher'],
            'free_mouse'         => $promoData['free_mouse'],
            'subtotal'           => $promoData['subtotal'],
            'total_bayar'        => $grand_total,
            'created_at'         => date('Y-m-d H:i:s'),
        ];

        $this->transactionModel->insert($transactionData);
        $transactionId = $this->transactionModel->getInsertID();

        // 2. Simpan setiap item ke tabel transaction_items
        foreach ($cart as $item) {
            $this->transactionItemModel->insert([
                'transaction_id' => $transactionId,
                'nama_barang'    => $item['nama_barang'],
                'jumlah'         => $item['jumlah'],
                'harga'          => $item['harga'],
                'total'          => $item['total'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/checkout')->with('failed', 'Terjadi kesalahan sistem saat memproses checkout.');
        }

        // Hapus cart & voucher dari session
        $session->remove('cart');
        $session->remove('voucher_code');

        return redirect()->to('/checkout/sukses')->with('success_transaction_id', $transactionId);
    }

    public function sukses()
    {
        $session = session();
        $transactionId = $session->getFlashdata('success_transaction_id');

        if (!$transactionId) {
            return redirect()->to('/');
        }

        $transaction = $this->transactionModel->find($transactionId);
        $items = $this->transactionItemModel->where('transaction_id', $transactionId)->findAll();

        $data = [
            'transaction' => $transaction,
            'items'       => $items,
        ];

        return view('v_checkout_success', $data);
    }
}
