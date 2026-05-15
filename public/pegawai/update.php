<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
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
        empty($id) ||
        empty($nip) ||
        empty($nama) ||
        empty($jenis_kelamin) ||
        empty($jabatan) ||
        empty($departemen) ||
        empty($email) ||
        empty($tanggal_masuk)
    ) {
        header("Location: edit.php?id=$id&status=gagal");
        exit;
    }

    try {
        $query = "UPDATE pegawai SET
                    nip = :nip,
                    nama = :nama,
                    jenis_kelamin = :jenis_kelamin,
                    jabatan = :jabatan,
                    departemen = :departemen,
                    email = :email,
                    no_hp = :no_hp,
                    alamat = :alamat,
                    tanggal_masuk = :tanggal_masuk
                  WHERE id = :id";

        $stmt = $conn->prepare($query);

        $stmt->bindParam(":id", $id);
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

        header("Location: index.php?status=sukses_update");
        exit;
    } catch (PDOException $e) {
        die("Gagal memperbarui data: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit;
}