<?php
session_start();
include '../koneksi.php';

// Cek apakah id ada
if (!isset($_GET['id'])) {
    die("ID kandidat tidak ditemukan!");
}

$id = intval($_GET['id']);

// Ambil data kandidat
$query = mysqli_query($koneksi, "SELECT * FROM kandidat WHERE id='$id'");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    die("Data kandidat tidak ditemukan!");
}

// Proses update
if (isset($_POST['update'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);

    // Jika upload foto baru
    if (!empty($_FILES['foto']['name'])) {

        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../gambar/" . $foto);

        $update = mysqli_query($koneksi, "
            UPDATE kandidat
            SET nama='$nama',
                foto='$foto'
            WHERE id='$id'
        ");

    } else {

        $update = mysqli_query($koneksi, "
            UPDATE kandidat
            SET nama='$nama'
            WHERE id='$id'
        ");
    }

    if ($update) {
        echo "
        <script>
            alert('Data berhasil diupdate');
            window.location='dashboard.php';
        </script>";
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kandidat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3>Edit Kandidat</h3>
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Kandidat</label>
                    <input type="text"
                           name="nama"
                           value="<?= htmlspecialchars($data['nama']) ?>"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Saat Ini</label><br>

                    <?php if (!empty($data['foto'])) : ?>
                        <img src="../gambar/<?= htmlspecialchars($data['foto']) ?>"
                             width="150"
                             class="img-thumbnail">
                    <?php else : ?>
                        <p>Tidak ada foto</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto</label>
                    <input type="file"
                           name="foto"
                           class="form-control">
                </div>

                <button type="submit"
                        name="update"
                        class="btn btn-primary">
                    Update
                </button>

                <a href="dashboard.php"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>