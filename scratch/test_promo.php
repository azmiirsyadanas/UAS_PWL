<?php
require_once __DIR__ . '/../app/Services/PromoService.php';

use App\Services\PromoService;

$promoService = new PromoService();

$testCases = [
    [
        'id' => 1,
        'title' => 'Kasus 1 (1x Lenovo)',
        'total' => 6299000.0,
        'voucher' => '',
        'expected' => [
            'biaya_jasa' => 62990.0,
            'diskon' => 0.0,
            'free_mouse' => 0.0,
            'subtotal' => 6361990.0
        ]
    ],
    [
        'id' => 2,
        'title' => 'Kasus 2 (2x Vivobook)',
        'total' => 13798000.0,
        'voucher' => 'PROMO2025',
        'expected' => [
            'biaya_jasa' => 275960.0,
            'diskon' => 1379800.0,
            'free_mouse' => 0.0,
            'subtotal' => 12694160.0
        ]
    ],
    [
        'id' => 3,
        'title' => 'Kasus 3 (2x ASUS TUF)',
        'total' => 21798000.0,
        'voucher' => 'AKHIRTAHUN',
        'expected' => [
            'biaya_jasa' => 435960.0,
            'diskon' => 5449500.0,
            'free_mouse' => 150000.0,
            'subtotal' => 16634460.0
        ]
    ],
    [
        'id' => 4,
        'title' => 'Kasus 4 (TUF + Vivobook)',
        'total' => 17798000.0,
        'voucher' => 'PROMO2026',
        'expected' => [
            'biaya_jasa' => 355960.0,
            'diskon' => 2669700.0,
            'free_mouse' => 150000.0,
            'subtotal' => 15334260.0
        ]
    ],
    [
        'id' => 5,
        'title' => 'Kasus 5 (1x ASUS TUF)',
        'total' => 10899000.0,
        'voucher' => 'KODESALAH',
        'expected' => [
            'biaya_jasa' => 108990.0,
            'diskon' => 0.0,
            'free_mouse' => 0.0,
            'subtotal' => 11007990.0
        ]
    ]
];

$failed = false;

echo "=== RUNNING PROMO SERVICE TEST CASES ===\n\n";

foreach ($testCases as $tc) {
    $res = $promoService->hitung_semua($tc['total'], $tc['voucher']);
    
    echo "Testing: {$tc['title']}\n";
    echo "  Total Harga    : Rp " . number_format($tc['total'], 0, ',', '.') . "\n";
    echo "  Voucher        : " . ($tc['voucher'] ?: '-') . "\n";
    
    $passed = true;
    
    // Check Biaya Jasa
    if (abs($res['biaya_jasa'] - $tc['expected']['biaya_jasa']) > 0.01) {
        echo "  [FAIL] Biaya Jasa: Expected " . $tc['expected']['biaya_jasa'] . " but got " . $res['biaya_jasa'] . "\n";
        $passed = false;
    } else {
        echo "  [PASS] Biaya Jasa: Rp " . number_format($res['biaya_jasa'], 0, ',', '.') . "\n";
    }
    
    // Check Diskon
    if (abs($res['diskon_voucher'] - $tc['expected']['diskon']) > 0.01) {
        echo "  [FAIL] Diskon: Expected " . $tc['expected']['diskon'] . " but got " . $res['diskon_voucher'] . "\n";
        $passed = false;
    } else {
        echo "  [PASS] Diskon: Rp " . number_format($res['diskon_voucher'], 0, ',', '.') . "\n";
    }
    
    // Check Free Mouse
    if (abs($res['free_mouse'] - $tc['expected']['free_mouse']) > 0.01) {
        echo "  [FAIL] Free Mouse: Expected " . $tc['expected']['free_mouse'] . " but got " . $res['free_mouse'] . "\n";
        $passed = false;
    } else {
        echo "  [PASS] Free Mouse: Rp " . number_format($res['free_mouse'], 0, ',', '.') . "\n";
    }
    
    // Check Subtotal
    if (abs($res['subtotal'] - $tc['expected']['subtotal']) > 0.01) {
        echo "  [FAIL] Subtotal: Expected " . $tc['expected']['subtotal'] . " but got " . $res['subtotal'] . "\n";
        $passed = false;
    } else {
        echo "  [PASS] Subtotal: Rp " . number_format($res['subtotal'], 0, ',', '.') . "\n";
    }
    
    if (!$passed) {
        $failed = true;
    }
    echo "\n";
}

if ($failed) {
    echo "RESULT: Some tests FAILED!\n";
    exit(1);
} else {
    echo "RESULT: All 5 Test Cases PASSED successfully!\n";
    exit(0);
}
