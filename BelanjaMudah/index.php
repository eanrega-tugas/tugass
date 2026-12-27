<?php
declare(strict_types=1);

$dataFile = __DIR__ . '/data/items.json';

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function loadItems(string $file): array {
    if (!file_exists($file)) {
        $sample = [
            ['id' => 1, 'name' => 'Beras 5 kg', 'qty' => 1, 'price' => 68000],
            ['id' => 2, 'name' => 'Telur 1 kg', 'qty' => 1, 'price' => 29000],
            ['id' => 3, 'name' => 'Minyak goreng 1 L', 'qty' => 2, 'price' => 18000],
        ];
        file_put_contents($file, json_encode($sample, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $sample;
    }
    $decoded = json_decode((string) file_get_contents($file), true);
    return is_array($decoded) ? $decoded : [];
}

function saveItems(string $file, array $items): void {
    file_put_contents($file, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$items = loadItems($dataFile);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $qty = filter_var($_POST['qty'] ?? null, FILTER_VALIDATE_INT);
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);

        if ($name === '' || strlen($name) > 180) {
            $error = 'Nama barang wajib diisi (maksimal 60 karakter).';
        } elseif ($qty === false || $qty < 1 || $qty > 999) {
            $error = 'Jumlah harus berupa bilangan bulat antara 1 sampai 999.';
        } elseif ($price === false || $price < 0 || $price > 1000000000) {
            $error = 'Harga harus berupa angka 0 sampai 1.000.000.000.';
        } else {
            $nextId = empty($items) ? 1 : max(array_column($items, 'id')) + 1;
            $items[] = ['id' => $nextId, 'name' => $name, 'qty' => $qty, 'price' => $price];
            saveItems($dataFile, $items);
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $items = array_values(array_filter($items, fn($item) => (int) $item['id'] !== (int) $id));
        saveItems($dataFile, $items);
        header('Location: index.php');
        exit;
    } elseif ($action === 'reset') {
        $items = [];
        saveItems($dataFile, $items);
        header('Location: index.php');
        exit;
    }
}

$total = 0;
$totalQuantity = 0;
foreach ($items as $item) {
    $total += (int) $item['qty'] * (int) $item['price'];
    $totalQuantity += (int) $item['qty'];
}
function rupiah(int $amount): string {
    return 'Rp' . number_format($amount, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BelanjaMudah — Hitung total belanja</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <div class="brand"><span class="brand-icon">B</span><span>Belanja<span class="brand-light">Mudah</span></span></div>
    <span class="top-note">Perencana belanja sederhana</span>
</header>

<main class="container">
    <section class="intro">
        <p class="eyebrow">SOLUSI BELANJA HARIAN</p>
        <h1>Belanja lebih terencana,<br><span>tanpa hitung manual.</span></h1>
        <p class="intro-copy">Catat barang yang ingin dibeli dan lihat perkiraan total biayanya secara otomatis.</p>
    </section>

    <section class="summary-grid" aria-label="Ringkasan belanja">
        <article class="summary-card total-card">
            <span class="summary-label">Perkiraan total</span>
            <strong><?= h(rupiah($total)) ?></strong>
            <span class="summary-hint">Jumlah seluruh barang</span>
        </article>
        <article class="summary-card">
            <span class="summary-label">Jenis barang</span>
            <strong><?= count($items) ?></strong>
            <span class="summary-hint">Barang dalam daftar</span>
        </article>
        <article class="summary-card">
            <span class="summary-label">Total kuantitas</span>
            <strong><?= $totalQuantity ?></strong>
            <span class="summary-hint">Unit yang direncanakan</span>
        </article>
    </section>

    <section class="workspace">
        <div class="panel form-panel">
            <div class="panel-heading">
                <div><p class="eyebrow">TAMBAH KE DAFTAR</p><h2>Barang belanja</h2></div>
                <span class="plus-mark">＋</span>
            </div>
            <?php if ($error !== ''): ?>
                <div class="alert" role="alert"><?= h($error) ?></div>
            <?php endif; ?>
            <form method="post" action="index.php" class="item-form">
                <input type="hidden" name="action" value="add">
                <label for="name">Nama barang</label>
                <input id="name" name="name" type="text" maxlength="60" placeholder="Contoh: Gula pasir" required>
                <div class="form-row">
                    <div>
                        <label for="qty">Jumlah</label>
                        <input id="qty" name="qty" type="number" min="1" max="999" value="1" required>
                    </div>
                    <div>
                        <label for="price">Harga per unit (Rp)</label>
                        <input id="price" name="price" type="number" min="0" max="1000000000" placeholder="15000" required>
                    </div>
                </div>
                <button class="primary-btn" type="submit">＋ Tambahkan barang</button>
            </form>
            <p class="small-note">Data tersimpan di perangkat/server lokal melalui file JSON. Tidak perlu login.</p>
        </div>

        <div class="panel list-panel">
            <div class="panel-heading list-heading">
                <div><p class="eyebrow">DAFTAR ANDA</p><h2>Rencana belanja</h2></div>
                <?php if (!empty($items)): ?>
                    <form method="post" onsubmit="return confirm('Kosongkan seluruh daftar belanja?');">
                        <input type="hidden" name="action" value="reset">
                        <button class="text-btn" type="submit">Kosongkan</button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if (empty($items)): ?>
                <div class="empty-state"><span>🛒</span><h3>Daftar masih kosong</h3><p>Tambahkan barang dari formulir untuk mulai menghitung total belanja.</p></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Barang</th><th>Jumlah</th><th>Harga/unit</th><th>Subtotal</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php $subtotal = (int) $item['qty'] * (int) $item['price']; ?>
                            <tr>
                                <td class="item-name"><?= h((string) $item['name']) ?></td>
                                <td><?= (int) $item['qty'] ?></td>
                                <td><?= h(rupiah((int) $item['price'])) ?></td>
                                <td class="subtotal"><?= h(rupiah($subtotal)) ?></td>
                                <td>
                                    <form method="post" onsubmit="return confirm('Hapus barang ini?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                        <button class="delete-btn" type="submit" aria-label="Hapus <?= h((string) $item['name']) ?>">×</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="total-strip"><span>Total perkiraan belanja</span><strong><?= h(rupiah($total)) ?></strong></div>
            <?php endif; ?>
        </div>
    </section>
    <footer>BelanjaMudah · Aplikasi demonstrasi PHP sederhana</footer>
</main>
</body>
</html>
