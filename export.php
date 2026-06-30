<?php
session_start();
// Cek login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include 'includes/koneksi.php';

// Format file agar terbaca sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_E_Receipt_Pusri.xls");

// Ambil data
$res = mysqli_query($conn, "SELECT * FROM tanda_terima ORDER BY waktu_terima DESC");
?>

<table border="1">
    <thead>
        <tr>
            <th>Waktu</th>
            <th>Nomor Surat</th>
            <th>Penerima</th>
            <th>Perihal</th>
            <th>Departmen</th>
            <th>Kompartmen</th>
            <th>Direktorat</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= $row['waktu_terima']; ?></td>
                <td><?= $row['nomor_surat']; ?></td>
                <td><?= $row['penerima']; ?></td>
                <td><?= $row['perihal']; ?></td>
                <td><?= $row['departmen']; ?></td>
                <td><?= $row['kompartmen']; ?></td>
                <td><?= $row['direktorat']; ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>