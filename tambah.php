<?php
include 'koneksi.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = $_POST['nama'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $stmt = $koneksi->prepare("INSERT INTO apotek (nama, stok, harga) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $nama, $stok, $harga);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . $koneksi->error;
    }
}
?>

<div class="bg-white shadow rounded-lg p-6 max-w-md mx-auto">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Tambah Obat</h2>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <div>
            <label class="block text-gray-600">Nama</label>
            <input type="text" name="nama" required class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-gray-600">Stok</label>
            <input type="number" name="stok" required class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-gray-600">Harga</label>
            <input type="number" step="0.01" name="harga" required class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-gray-600 hover:text-gray-900">Kembali</a>
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
