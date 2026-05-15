<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nip = trim($_POST["nip"]);
    $nama = trim($_POST["nama"]);
    $jenis_kelamin = $_POST["jenis_kelamin"];
    $jabatan = trim($_POST["jabatan"]);
    $departemen = trim($_POST["departemen"]);
    $email = trim($_POST["email"]);
    $no_hp = trim($_POST["no_hp"]);
    $alamat = trim($_POST["alamat"]);
    $tanggal_masuk = $_POST["tanggal_masuk"];

    if (
        empty($nip) ||
        empty($nama) ||
        empty($jenis_kelamin) ||
        empty($jabatan) ||
        empty($departemen) ||
        empty($email) ||
        empty($tanggal_masuk)
    ) {
        header("Location: tambah.php?status=gagal");
        exit;
    }

    try {
        $query = "INSERT INTO pegawai 
                    (nip, nama, jenis_kelamin, jabatan, departemen, email, no_hp, alamat, tanggal_masuk)
                  VALUES 
                    (:nip, :nama, :jenis_kelamin, :jabatan, :departemen, :email, :no_hp, :alamat, :tanggal_masuk)";

        $stmt = $conn->prepare($query);

        $stmt->bindParam(":nip", $nip);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":jenis_kelamin", $jenis_kelamin);
        $stmt->bindParam(":jabatan", $jabatan);
        $stmt->bindParam(":departemen", $departemen);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":no_hp", $no_hp);
        $stmt->bindParam(":alamat", $alamat);
        $stmt->bindParam(":tanggal_masuk", $tanggal_masuk);

        $stmt->execute();

        header("Location: index.php?status=sukses_tambah");
        exit;
    } catch (PDOException $e) {
        die("Gagal menambahkan data: " . $e->getMessage());
    }
} else {
    header("Location: tambah.php");
    exit;
}