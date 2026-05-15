<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: ../login.php");
    exit;
}

$pageTitle = "Tambah Pegawai - Sistem Pegawai";
$baseUrl = "../";

require_once "../../templates/header.php";
?>

<div class="container mt-4">
    <h3 class="page-title">Tambah Pegawai</h3>
    <p class="text-muted">Masukkan data pegawai baru.</p>

    <?php if (isset($_GET["status"]) && $_GET["status"] == "gagal"): ?>
        <div class="alert alert-danger">
            Data wajib tidak boleh kosong.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="simpan.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control" placeholder="Contoh: PGW003" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pegawai</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pegawai" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Staff IT" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Departemen</label>
                    <input type="text" name="departemen" class="form-control" placeholder="Contoh: Teknologi Informasi" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Contoh: nama@email.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat pegawai"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php require_once "../../templates/footer.php"; ?>
