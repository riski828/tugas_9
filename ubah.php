<?php
include 'koneksi.php';
include 'header.php';

$id = $_GET['id'];
// Validasi: jika tidak ada id, redirect
if (!$id) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = $_POST['nama'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    $stmt = $koneksi->prepare("UPDATE apotek SET nama=?, stok=?, harga=? WHERE id_obat=?");
    $stmt->bind_param("sidi", $nama, $stok, $harga, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengubah data: " . $koneksi->error;
    }
} else {
    $result = $koneksi->query("SELECT * FROM apotek WHERE id_obat = $id");
    if ($result->num_rows == 0) {
        echo "<div class='bg-red-100 text-red-700 p-4 rounded'>Data tidak ditemukan!</div>";
        include 'footer.php';
        exit;
    }
    $data = $result->fetch_assoc();
}
?>

<div class="bg-white shadow rounded-lg p-6 max-w-md mx-auto">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Ubah Obat</h2>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="space-y-4">
        <div>
            <label class="block text-gray-600">Nama</label>
            <input type="text" name="nama" required value="<?= htmlspecialchars($data['nama']); ?>" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-gray-600">Stok</label>
            <input type="number" name="stok" required value="<?= $data['stok']; ?>" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
            <label class="block text-gray-600">Harga</label>
            <input type="number" step="0.01" name="harga" required value="<?= $data['harga']; ?>" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-gray-600 hover:text-gray-900">Kembali</a>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
