<?php
$result = null;

/* ===== DATA HARGA ===== */
$harga_bahan = [
    'Katun' => 5000,
    'Linen' => 8000,
    'Denim' => 10000,
    'Satin' => 7000,
    'Polyester' => 4000,
    'Rayon' => 6000,
    'Wool' => 12000,
    'Spandex' => 3000
];

$harga_size = [
    'S' => 0,
    'M' => 2000,
    'L' => 4000,
    'XL' => 6000,
    'XXL' => 8000
];

$harga_kerah = [
    'Tanpa Kerah' => 0,
    'Kerah O' => 3000,
    'Kerah V' => 4000,
    'Kerah Shanghai' => 6000
];

$kategori_barang = [
    'Kaos',
    'Kemeja',
    'Hoodie',
    'Jaket',
    'Sweater',
    'Polo Shirt'
];
/* ====================== */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pembeli = htmlspecialchars($_POST['pembeli']);
    $kategori = $_POST['kategori'];
    $harga = (int)$_POST['harga'];
    $bahan = $_POST['bahan'] ?? [];
    $qty_bahan = $_POST['qty_bahan'] ?? [];
    $kerah = $_POST['kerah'];
    $qty_size = $_POST['qty_size'];

    $total = 0;

    foreach ($qty_size as $size => $qty) {
        if ($qty > 0) {
            $harga_item = $harga + $harga_size[$size] + $harga_kerah[$kerah];

            foreach ($bahan as $b) {
                if (!empty($qty_bahan[$b])) {
                    $harga_item += $harga_bahan[$b] * $qty_bahan[$b];
                }
            }

            $total += $harga_item * $qty;
        }
    }

    $result = [
        'pembeli' => $nama_pembeli,
        'kategori' => $kategori,
        'bahan' => $bahan,
        'qty_bahan' => $qty_bahan,
        'kerah' => $kerah,
        'qty_size' => $qty_size,
        'total' => $total
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Website Pembelian Baju</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-500 to-purple-600 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-xl">

<h1 class="text-3xl font-bold text-center mb-6 text-indigo-600">🛍️ Form Pembelian Baju</h1>

<form method="POST" class="space-y-5">

<!-- Nama -->
<div>
<label class="block font-semibold">Nama Pembeli</label>
<input type="text" name="pembeli" required class="w-full border rounded-lg p-2">
</div>

<!-- KATEGORI (DROPDOWN PANAH) -->
<div>
<label class="block font-semibold">Kategori Barang</label>
<select name="kategori" required class="w-full border rounded-lg p-2">
<option value="">-- Pilih Kategori --</option>
<?php foreach ($kategori_barang as $k): ?>
<option value="<?= $k ?>"><?= $k ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- Harga Dasar -->
<div>
<label class="block font-semibold">Harga Dasar (Rp)</label>
<input type="number" name="harga" min="1000" required class="w-full border rounded-lg p-2">
</div>

<!-- BAHAN + JUMLAH -->
<div>
<label class="block font-semibold mb-2">Jenis Bahan & Jumlah</label>
<div class="space-y-2">
<?php foreach ($harga_bahan as $b => $h): ?>
<div class="flex items-center gap-3">
<label class="w-28 flex items-center gap-2">
<input type="checkbox" name="bahan[]" value="<?= $b ?>"> <?= $b ?>
</label>
<input type="number" name="qty_bahan[<?= $b ?>]" min="0" value="0"
class="w-full border rounded-lg p-2"
placeholder="Jumlah (+Rp<?= number_format($h) ?>)">
</div>
<?php endforeach; ?>
</div>
</div>

<!-- KERAH -->
<div>
<label class="block font-semibold">Jenis Kerah</label>
<select name="kerah" class="w-full border rounded-lg p-2">
<?php foreach ($harga_kerah as $k => $h): ?>
<option value="<?= $k ?>"><?= $k ?> (+Rp<?= number_format($h) ?>)</option>
<?php endforeach; ?>
</select>
</div>

<!-- SIZE -->
<div>
<label class="block font-semibold mb-2">Size & Jumlah</label>
<div class="space-y-2">
<?php foreach ($harga_size as $s => $h): ?>
<div class="flex items-center gap-3">
<span class="w-12"><?= $s ?></span>
<input type="number" name="qty_size[<?= $s ?>]" min="0" value="0"
class="w-full border rounded-lg p-2"
placeholder="Jumlah (+Rp<?= number_format($h) ?>)">
</div>
<?php endforeach; ?>
</div>
</div>

<button type="submit"
class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg">
Proses Pembelian
</button>

</form>

<?php if ($result): ?>
<div class="mt-8 bg-gray-100 p-5 rounded-xl">
<h2 class="text-xl font-bold mb-3 text-green-600">✅ Detail Pesanan</h2>

<p><b>Nama:</b> <?= $result['pembeli']; ?></p>
<p><b>Kategori:</b> <?= $result['kategori']; ?></p>
<p><b>Kerah:</b> <?= $result['kerah']; ?></p>

<p class="mt-2 font-semibold">Detail Bahan:</p>
<ul class="list-disc ml-5">
<?php foreach ($result['bahan'] as $b): ?>
<?php if ($result['qty_bahan'][$b] > 0): ?>
<li><?= $b ?> : <?= $result['qty_bahan'][$b] ?> item</li>
<?php endif; ?>
<?php endforeach; ?>
</ul>

<p class="mt-2 font-semibold">Detail Size:</p>
<ul class="list-disc ml-5">
<?php foreach ($result['qty_size'] as $s => $q): ?>
<?php if ($q > 0): ?>
<li><?= $s ?> : <?= $q ?> pcs</li>
<?php endif; ?>
<?php endforeach; ?>
</ul>

<hr class="my-3">
<p class="text-lg font-bold text-indigo-700">
Total Harga: Rp <?= number_format($result['total']); ?>
</p>
</div>
<?php endif; ?>

</div>
</body>
</html>
