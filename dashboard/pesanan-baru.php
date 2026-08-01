<?php
/**
 * dashboard/pesanan-baru.php - Form pembuatan pesanan website baru
 */
require_once __DIR__ . '/../config/config.php';
requireLogin();

$user = currentUser();
$pageTitle = 'Buat Pesanan Baru - ' . APP_NAME;

$services = getDB()->query("SELECT * FROM services WHERE is_active = 1 ORDER BY name ASC")->fetchAll();

// Pra-isi layanan/paket jika datang dari halaman detail layanan (?service=slug&package=id)
$preselectedService = cleanInput($_GET['service'] ?? '');
$preselectedPackage = (int) ($_GET['package'] ?? 0);

$errors = [];

// ---------------------------------------------------------
// Proses submit form pesanan
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $errors[] = 'Sesi tidak valid, silakan coba lagi.';
    }

    $fullName    = cleanInput($_POST['full_name'] ?? '');
    $email       = cleanInput($_POST['email'] ?? '');
    $whatsapp    = cleanInput($_POST['whatsapp'] ?? '');
    $serviceId   = (int) ($_POST['service_id'] ?? 0);
    $packageId   = !empty($_POST['package_id']) ? (int) $_POST['package_id'] : null;
    $requirement = cleanInput($_POST['requirement'] ?? '');

    if (!$fullName) $errors[] = 'Nama wajib diisi.';
    if (!isValidEmail($email)) $errors[] = 'Format email tidak valid.';
    if (!$whatsapp) $errors[] = 'Nomor WhatsApp wajib diisi.';
    if (!$serviceId) $errors[] = 'Jenis website wajib dipilih.';
    if (!$requirement) $errors[] = 'Deskripsi kebutuhan wajib diisi.';

    $attachmentFile = null;
    if (!empty($_FILES['attachment']['name'])) {
        $uploadResult = handleFileUpload($_FILES['attachment']);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['error'];
        } else {
            $attachmentFile = $uploadResult['filename'];
        }
    }

    if (!$errors) {
        try {
            $pdo = getDB();
            $pdo->beginTransaction();

            $orderCode = generateOrderCode();

            // Ambil harga dari paket (jika dipilih) atau harga mulai dari layanan
            $totalPrice = 0;
            if ($packageId) {
                $stmtPrice = $pdo->prepare("SELECT price FROM pricing_packages WHERE id = ?");
                $stmtPrice->execute([$packageId]);
                $totalPrice = (float) $stmtPrice->fetchColumn();
            } else {
                $stmtPrice = $pdo->prepare("SELECT price_start FROM services WHERE id = ?");
                $stmtPrice->execute([$serviceId]);
                $totalPrice = (float) $stmtPrice->fetchColumn();
            }

            $stmt = $pdo->prepare("
                INSERT INTO orders (order_code, user_id, service_id, package_id, full_name, email, whatsapp, requirement, attachment_file, total_price)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$orderCode, $user['id'], $serviceId, $packageId, $fullName, $email, $whatsapp, $requirement, $attachmentFile, $totalPrice]);
            $orderId = (int) $pdo->lastInsertId();

            // Catat riwayat status awal
            $pdo->prepare("INSERT INTO order_status_logs (order_id, status, note) VALUES (?, 'menunggu', 'Pesanan dibuat oleh pelanggan')")
                ->execute([$orderId]);

            // Buat invoice terkait (unpaid)
            $invoiceCode = generateInvoiceCode();
            $tax = round($totalPrice * 0.11, 2); // contoh PPN 11%
            $total = $totalPrice + $tax;
            $pdo->prepare("
                INSERT INTO invoices (invoice_code, order_id, user_id, amount, tax, total, due_date)
                VALUES (?, ?, ?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY))
            ")->execute([$invoiceCode, $orderId, $user['id'], $totalPrice, $tax, $total]);

            $pdo->commit();

            setFlash('success', 'Pesanan berhasil dibuat dengan kode ' . $orderCode . '.');
            header('Location: ' . APP_URL . '/dashboard/status-pesanan.php?code=' . urlencode($orderCode));
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log('Order creation error: ' . $e->getMessage());
            $errors[] = 'Terjadi kesalahan sistem, silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/../components/head.php'; ?>
</head>
<body class="bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 font-sans transition-colors">
    <?php include __DIR__ . '/../components/loader.php'; ?>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    <?php include __DIR__ . '/../components/alert.php'; ?>

    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-8">Buat Pesanan Baru</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <?php include __DIR__ . '/../components/dashboard-sidebar.php'; ?>

                <div class="flex-1 bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl p-6 sm:p-8">
                    <?php if ($errors): ?>
                        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded-xl text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data" id="order-form" class="space-y-5">
                        <?= csrfField() ?>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap</label>
                                <input type="text" name="full_name" required value="<?= e($_POST['full_name'] ?? $user['name']) ?>"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email</label>
                                <input type="email" name="email" required value="<?= e($_POST['email'] ?? $user['email']) ?>"
                                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="whatsapp" required placeholder="08xxxxxxxxxx" value="<?= e($_POST['whatsapp'] ?? $user['phone'] ?? '') ?>"
                                   class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Jenis Website</label>
                                <select name="service_id" id="service_id" required
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="">Pilih Jenis Website</option>
                                    <?php foreach ($services as $s): ?>
                                        <option value="<?= $s['id'] ?>" data-slug="<?= e($s['slug']) ?>" <?= $preselectedService === $s['slug'] ? 'selected' : '' ?>>
                                            <?= e($s['name']) ?> (mulai <?= formatRupiah($s['price_start']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Paket (opsional)</label>
                                <select name="package_id" id="package_id"
                                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="">Belum ditentukan / diskusi lebih lanjut</option>
                                </select>
                                <p class="text-xs text-gray-400 mt-1">Pilih Jenis Website terlebih dahulu untuk melihat paket tersedia.</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Deskripsi Kebutuhan</label>
                            <textarea name="requirement" rows="5" required placeholder="Jelaskan kebutuhan website Anda secara detail..."
                                      class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary"><?= e($_POST['requirement'] ?? '') ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Upload File Referensi (opsional)</label>
                            <input type="file" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip"
                                   class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-primary-50 dark:file:bg-primary-900/30 file:text-primary file:font-semibold hover:file:bg-primary-100">
                            <p class="text-xs text-gray-400 mt-1">Format: PDF, DOC, DOCX, JPG, PNG, ZIP. Maksimal 5MB.</p>
                        </div>

                        <button type="submit" id="order-submit-btn" class="px-8 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-700 transition-colors">
                            Kirim Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../components/footer.php'; ?>
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>
    <script>
        // Ambil daftar paket harga sesuai layanan yang dipilih (AJAX ke api/get-packages.php)
        const serviceSelect = document.getElementById('service_id');
        const packageSelect = document.getElementById('package_id');
        const preselectedPackage = <?= (int) $preselectedPackage ?>;

        async function loadPackages(serviceId, selectedPackageId = null) {
            packageSelect.innerHTML = '<option value="">Memuat paket...</option>';
            if (!serviceId) {
                packageSelect.innerHTML = '<option value="">Belum ditentukan / diskusi lebih lanjut</option>';
                return;
            }
            try {
                const res = await fetch(`<?= APP_URL ?>/api/get-packages.php?service_id=${serviceId}`);
                const data = await res.json();
                packageSelect.innerHTML = '<option value="">Belum ditentukan / diskusi lebih lanjut</option>';
                data.forEach((pkg) => {
                    const opt = document.createElement('option');
                    opt.value = pkg.id;
                    opt.textContent = `${pkg.package_name} - ${pkg.price_formatted}`;
                    if (selectedPackageId && parseInt(selectedPackageId) === parseInt(pkg.id)) opt.selected = true;
                    packageSelect.appendChild(opt);
                });
            } catch (err) {
                packageSelect.innerHTML = '<option value="">Gagal memuat paket</option>';
            }
        }

        serviceSelect.addEventListener('change', () => loadPackages(serviceSelect.value));
        if (serviceSelect.value) loadPackages(serviceSelect.value, preselectedPackage);

        document.getElementById('order-form').addEventListener('submit', function (e) {
            if (!validateRequired(this)) { e.preventDefault(); return; }
            setButtonLoading(document.getElementById('order-submit-btn'), true, 'Mengirim pesanan...');
        });
    </script>
</body>
</html>
