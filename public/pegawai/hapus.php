<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/database.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

try {
    $query = "DELETE FROM pegawai WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    header("Location: index.php?status=sukses_hapus");
    exit;
} catch (PDOException $e) {
    die("Gagal menghapus data: " . $e->getMessage());
}