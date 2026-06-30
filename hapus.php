<?php
session_start();
include 'includes/koneksi.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto_ttd FROM tanda_terima WHERE id='$id'"));
    if (file_exists($data['foto_ttd'])) unlink($data['foto_ttd']);

    mysqli_query($conn, "DELETE FROM tanda_terima WHERE id='$id'");
    header("Location: laporan.php");
}
