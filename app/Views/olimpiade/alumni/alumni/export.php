<div class="pagetitle">
    <h1>Export Alumni</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item">Tables</li>
            <li class="breadcrumb-item active">Data</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<div class="card">
    <div class="card-body">
        <!-- Form Filter and Export Excel -->
        <form method="get" action="<?= site_url('alumni/export') ?>" class="d-flex align-items-center mb-3">
            <label for="tahun" class="me-2">Tahun Lulusan:</label>
            <select class="form-control me-3" name="tahun" id="tahun">
                <option value="">-- Pilih Tahun --</option>
                <?php if (!empty($tahunList)): ?>
                    <?php foreach ($tahunList as $tahun): ?>
                        <option value="<?= esc($tahun) ?>" <?= (isset($_GET['tahun']) && $_GET['tahun'] == $tahun) ? 'selected' : '' ?>>
                            <?= esc($tahun) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <input type="submit" class="btn btn-warning me-2" value="Filter">
            <a href="<?= site_url('alumni/export/export_to_excel?tahun=' . (isset($_GET['tahun']) ? $_GET['tahun'] : '')) ?>" class="btn btn-success">Excel</a>
        </form>

        <?php if (empty($alumni)): ?>
            <p>Data alumni tidak ditemukan untuk tahun tersebut.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Alumni</th>
                            <th scope="col">NIS</th>
                            <th scope="col">Jurusan</th>
                            <th scope="col">Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($alumni as $a): ?>
                            <tr>
                                <th scope="row"><?= $no++ ?></th>
                                <td><?= esc($a->nama_siswa) ?></td>
                                <td><?= esc($a->nis) ?></td>
                                <td><?= esc($a->nama_jurusan) ?></td>
                                <td>
                                    <?php if ($a->foto): ?>
                                        <img src="<?= base_url('assets_alumni/img/' . $a->foto) ?>" alt="Foto" width="50">
                                    <?php else: ?>
                                        <p>Tidak ada foto</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
