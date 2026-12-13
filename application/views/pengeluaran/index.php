
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPEMA - Data Pengeluaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('pengeluaran'); ?>">
            SIPEMA
        </a>

        <span class="text-white">
            Sistem Informasi Pengeluaran Mahasiswa
        </span>
    </div>
</nav>

<!-- Konten Utama -->
<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Data Pengeluaran</h3>
        <p class="text-muted">
            Kelola dan pantau pengeluaran keuangan mahasiswa.
        </p>
    </div>

    <!-- Pesan Berhasil -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <!-- Pesan Error -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <!-- Card Daftar Pengeluaran -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

            <h5 class="mb-0 fw-bold">Daftar Pengeluaran</h5>

            <a href="<?= site_url('pengeluaran/tambah'); ?>"
               class="btn btn-primary">
                + Tambah Pengeluaran
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($pengeluaran)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($pengeluaran as $row): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>
                                <?= html_escape($row->tanggal); ?>
                            </td>

                            <td>
                                <?= html_escape($row->kategori); ?>
                            </td>

                            <td>
                                <?= html_escape($row->keterangan); ?>
                            </td>

                            <td>
                                Rp <?= number_format($row->nominal, 0, ',', '.'); ?>
                            </td>

                            <td>

                                <!-- Tombol Edit -->
                                <a href="<?= site_url('pengeluaran/edit/'.$row->id); ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapus"
                                    data-url="<?= site_url('pengeluaran/hapus/'.$row->id); ?>">
                                    Hapus
                                </button>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pengeluaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        Konfirmasi Hapus
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">
                    Yakin ingin menghapus data ini?
                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <form id="formHapus" method="post">

                        <button type="submit" class="btn btn-danger">
                            Ya, Hapus
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript Modal Hapus -->
<script>
document.querySelectorAll('[data-bs-target="#modalHapus"]').forEach(button => {

    button.addEventListener('click', function () {

        document.getElementById('formHapus').action =
            this.getAttribute('data-url');

    });

});
</script>

</body>
</html>
