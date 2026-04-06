<?php include 'koneksio.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa UNSIKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .main-card { border-radius: 15px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 mb-4">
            <div class="card main-card">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Tambah Data Mahasiswa</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="inserto.php" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">ID</label>
                            <input type="text" name="id" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" required>
                        </div>
                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-10">
            <div class="card main-card">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0">Data Mahasiswa Terdaftar</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">No</th>
                                    <th>ID</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM mahasiswa");
                                while($d = mysqli_fetch_array($data)){
                                ?>
                                <tr class="align-middle">
                                    <td class="px-4"><?= $no++; ?></td>
                                    <td><?= $d['id']; ?></td>
                                    <td><?= $d['nim']; ?></td>
                                    <td><?= $d['nama']; ?></td>
                                    <td><?= $d['jurusan']; ?></td>
                                    <td><?= $d['alamat']; ?></td>
                                    <td class="text-center">
                                        <a href="edito.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <a href="deleteo.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin mau hapus?')">Delete</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>