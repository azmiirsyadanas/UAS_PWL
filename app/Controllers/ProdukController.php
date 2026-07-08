<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class ProdukController extends BaseController
{
    /**
     * Daftar produk elektronik yang dijual di toko.
     * Data ini dapat dipindahkan ke database/model di masa depan.
     */
    private $produkList = [
        // =========== LAPTOP ===========
        [
            'id'          => 1,
            'nama'        => 'Lenovo IdeaPad',
            'kategori'    => 'Laptop',
            'spesifikasi' => 'Intel Core i3 | 8GB RAM | 512GB SSD | Windows 11',
            'harga'       => 6299000,
            'gambar'      => 'lenovo_laptop.png',
            'badge'       => null,
            'icon'        => 'bi-laptop',
            'warna'       => '#4e73df',
        ],
        [
            'id'          => 2,
            'nama'        => 'ASUS Vivobook',
            'kategori'    => 'Laptop',
            'spesifikasi' => 'AMD Ryzen 5 | 8GB RAM | 512GB SSD | Windows 11',
            'harga'       => 6899000,
            'gambar'      => 'vivobook_laptop.png',
            'badge'       => 'Best Seller',
            'icon'        => 'bi-laptop',
            'warna'       => '#1cc88a',
        ],
        [
            'id'          => 3,
            'nama'        => 'ASUS TUF Gaming',
            'kategori'    => 'Laptop',
            'spesifikasi' => 'Intel Core i5 | RTX 3050 | 16GB RAM | 512GB SSD',
            'harga'       => 10899000,
            'gambar'      => 'asus_tuf_laptop.png',
            'badge'       => 'Gaming',
            'icon'        => 'bi-controller',
            'warna'       => '#e74a3b',
        ],
        // =========== MOUSE ===========
        [
            'id'          => 4,
            'nama'        => 'Logitech MX Master 3',
            'kategori'    => 'Mouse',
            'spesifikasi' => 'Wireless 2.4GHz | 4000 DPI | Ergonomic | USB-C Charging',
            'harga'       => 1350000,
            'gambar'      => 'logitech_mouse.png',
            'badge'       => null,
            'icon'        => 'bi-mouse2',
            'warna'       => '#36b9cc',
        ],
        [
            'id'          => 5,
            'nama'        => 'Razer DeathAdder V3',
            'kategori'    => 'Mouse',
            'spesifikasi' => 'Wired | 30000 DPI | Optical Sensor | RGB Lighting',
            'harga'       => 850000,
            'gambar'      => null,
            'badge'       => 'Gaming',
            'icon'        => 'bi-mouse2',
            'warna'       => '#00c851',
        ],
        // =========== KEYBOARD ===========
        [
            'id'          => 6,
            'nama'        => 'Rexus Daxa M71',
            'kategori'    => 'Keyboard',
            'spesifikasi' => 'Mechanical TKL | RGB | Blue Switch | USB Wired',
            'harga'       => 750000,
            'gambar'      => 'mechanical_keyboard.png',
            'badge'       => null,
            'icon'        => 'bi-keyboard',
            'warna'       => '#6f42c1',
        ],
        [
            'id'          => 7,
            'nama'        => 'Logitech K380',
            'kategori'    => 'Keyboard',
            'spesifikasi' => 'Bluetooth Multi-Device | Compact | Silent Keys | Mac/Win',
            'harga'       => 450000,
            'gambar'      => null,
            'badge'       => null,
            'icon'        => 'bi-keyboard',
            'warna'       => '#fd7e14',
        ],
        // =========== HEADSET ===========
        [
            'id'          => 8,
            'nama'        => 'HyperX Cloud II',
            'kategori'    => 'Headset',
            'spesifikasi' => '7.1 Virtual Surround | 53mm Driver | Noise Canceling Mic',
            'harga'       => 1200000,
            'gambar'      => 'gaming_headset.png',
            'badge'       => 'Gaming',
            'icon'        => 'bi-headset',
            'warna'       => '#e74a3b',
        ],
        // =========== MONITOR ===========
        [
            'id'          => 9,
            'nama'        => 'LG 24MK430H Monitor',
            'kategori'    => 'Monitor',
            'spesifikasi' => '24 inch | Full HD 1080p | IPS | 75Hz | AMD FreeSync',
            'harga'       => 2750000,
            'gambar'      => 'monitor_lg.png',
            'badge'       => null,
            'icon'        => 'bi-display',
            'warna'       => '#4e73df',
        ],
        // =========== WEBCAM ===========
        [
            'id'          => 10,
            'nama'        => 'Logitech C920 HD Webcam',
            'kategori'    => 'Webcam',
            'spesifikasi' => 'Full HD 1080p | 30fps | Stereo Audio | Plug & Play',
            'harga'       => 1450000,
            'gambar'      => null,
            'badge'       => null,
            'icon'        => 'bi-camera-video',
            'warna'       => '#1cc88a',
        ],
    ];

    public function index()
    {
        // Kelompokkan produk berdasarkan kategori
        $grouped = [];
        foreach ($this->produkList as $p) {
            $grouped[$p['kategori']][] = $p;
        }

        $data = [
            'produkList' => $this->produkList,
            'grouped'    => $grouped,
            'hlm'        => 'Produk',
        ];

        return view('v_produk', $data);
    }

    /**
     * Kembalikan array nama => harga untuk validasi di KeranjangController.
     * Menggunakan static method agar bisa dipanggil tanpa instansiasi.
     */
    public static function getWhitelist(): array
    {
        return [
            'Lenovo IdeaPad'         => 6299000,
            'ASUS Vivobook'          => 6899000,
            'ASUS TUF Gaming'        => 10899000,
            'Logitech MX Master 3'   => 1350000,
            'Razer DeathAdder V3'    => 850000,
            'Rexus Daxa M71'         => 750000,
            'Logitech K380'          => 450000,
            'HyperX Cloud II'        => 1200000,
            'LG 24MK430H Monitor'    => 2750000,
            'Logitech C920 HD Webcam'=> 1450000,
        ];
    }
}
