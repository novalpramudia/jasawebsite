<?php
/**
 * api/get-packages.php
 * Endpoint AJAX: mengembalikan daftar paket harga (JSON) berdasarkan service_id.
 * Dipakai oleh JavaScript di halaman dashboard/pesanan-baru.php.
 */
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$serviceId = (int) ($_GET['service_id'] ?? 0);

if (!$serviceId) {
    echo json_encode([]);
    exit;
}

$stmt = getDB()->prepare("SELECT id, package_name, price FROM pricing_packages WHERE service_id = ? ORDER BY price ASC");
$stmt->execute([$serviceId]);
$packages = $stmt->fetchAll();

$result = array_map(function ($p) {
    return [
        'id' => $p['id'],
        'package_name' => $p['package_name'],
        'price_formatted' => formatRupiah($p['price']),
    ];
}, $packages);

echo json_encode($result);
