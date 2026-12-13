
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Pengeluaran - SIPEMA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="<?= site_url('pengeluaran'); ?>">
            SIPEMA
        </a>

        <span class="text-white">
            Sistem Informasi Pengeluaran Mahasiswa
        </span>
    </div>
</nav>

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto"
         style="max-width: 700px;">

        <div class="card-header bg-white py-3">
            <h4 class="fw-bold mb-0">Edit Pengeluaran</h4>
        </div>

        <div class="card-body p-4">

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('pengeluaran/update/'.$pengeluaran->id); ?>"
                  method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tanggal Pengeluaran
                    </label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="<?= html_escape($pengeluaran->tanggal); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="kategori"
                            class="form-select"
                            required>

                        <option value="">-- Pilih Kategori --</option>

                        <?php
                        $kategori = array(
                            'Makanan',
                            'Transportasi',
                            'Kuliah',
                            'Hiburan',
                            'Kesehatan',
                            'Belanja',
                            'Lain-lain'
                        );

                        foreach ($kategori as $k):
                        ?>

                        <option value="<?= $k; ?>"
                            <?= ($pengeluaran->kategori == $k) ? 'selected' : ''; ?>>
                            <?= $k; ?>
                        </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              required><?= html_escape($pengeluaran->keterangan); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Nominal (Rp)
                    </label>

                    <input type="number"
                           name="nominal"
                           class="form-control"
                           min="1"
                           value="<?= html_escape($pengeluaran->nominal); ?>"
                           required>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="<?= site_url('pengeluaran'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
