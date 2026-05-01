<?php
session_start();
include('../config/conn.php');
include('../config/function.php');

if (isset($_POST['tambah'])) {
    $nama_barang = $_POST['nama_barang'];
    $merek_id = $_POST['merek_id'];
    $kategori_id = $_POST['kategori_id'];
    $barcode = $_POST['barcode'];
    $keterangan = $_POST['keterangan'];
    $harga = $_POST['harga'];
    $kadaluarsa = $_POST['kadaluarsa'];
    $stok = 0;

    $insert = mysqli_query($con, "INSERT INTO barang (merek_id, kategori_id, barcode, nama_barang, keterangan, harga, kadaluarsa, stok) VALUES ('$merek_id','$kategori_id','$barcode','$nama_barang','$keterangan','$harga','$kadaluarsa','$stok')") or die(mysqli_error($con));
    if ($insert) {
        $success = 'Berhasil menambahkan data barang';
    } else {
        $error = 'Gagal menambahkan data barang';
    }
    $_SESSION['success'] = $success;
    $_SESSION['error'] = $error;
    header('Location:../?barang');
}

if (isset($_POST['ubah'])) {
    $id = $_POST['idbarang'];
    $merek_id = $_POST['merek_id'];
    $kategori_id = $_POST['kategori_id'];
    $barcode = $_POST['barcode'];
    $nama_barang = $_POST['nama_barang'];
    $keterangan = $_POST['keterangan'];
    $harga = $_POST['harga'];
    $kadaluarsa = $_POST['kadaluarsa'];

    $update = mysqli_query($con, "UPDATE barang SET merek_id='$merek_id', kategori_id='$kategori_id', barcode='$barcode', nama_barang='$nama_barang', keterangan='$keterangan', harga='$harga', kadaluarsa='$kadaluarsa' WHERE idbarang='$id'") or die(mysqli_error($con));

    // var_dump($update);die;
    if ($update) {
        $success = 'Berhasil mengubah data barang';
    } else {
        $error = 'Gagal mengubah data barang';
    }
    $_SESSION['success'] = $success;
    $_SESSION['error'] = $error;
    header('Location:../?barang');
}

if (decrypt($_GET['act']) == 'delete' && isset($_GET['id']) != "") {
    // echo $_GET['act'];die;
    $id = decrypt($_GET['id']);
    $delete = mysqli_query($con, "DELETE FROM barang WHERE idbarang='$id'") or die(mysqli_error($con));
    if ($delete) {
        $success = "Data barang berhasil dihapus";
    } else {
        $error = "Data barang gagal dihapus";
    }
    $_SESSION['success'] = $success;
    $_SESSION['error'] = $error;
    header('Location:../?barang');
}
?>