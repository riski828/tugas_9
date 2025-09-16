<?php
include 'koneksi.php';
include 'header.php';
?>

<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold text-gray-700">Data Obat</h2>
        <a href="tambah.php" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Obat</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white divide-y divide-gray-200 shadow-sm rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID Obat</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                $result = $koneksi->query("SELECT * FROM apotek ORDER BY id_obat ASC");
                while ($row = $result->fetch_assoc()):
                ?>
                <tr class="hover:bg-gray-100">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?= $row['id_obat']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?= htmlspecialchars($row['nama']); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?= $row['stok']; ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">Rp <?= number_format($row['harga'],2,",","."); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="ubah.php?id=<?= $row['id_obat']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Ubah</a>
                        <a href="hapus.php?id=<?= $row['id_obat']; ?>" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-600 hover:text-red-900">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
