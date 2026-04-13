<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
<?php

// ================= FUNCTION FILTER =================
function filter_anggota_by_status($anggota_list, $status) {
    if ($status == "Semua") {
        return $anggota_list;
    }

    $hasil = [];
    foreach ($anggota_list as $anggota) {
        if ($anggota['status'] == $status) {
            $hasil[] = $anggota;
        }
    }
    return $hasil;
}

// ================= DATA ANGGOTA =================
$anggota_list = [
    [
        "id"=>"AGT-001",
        "nama"=>"Budi Santoso",
        "email"=>"budi@email.com",
        "telepon"=>"081234567890",
        "alamat"=>"Jakarta",
        "tanggal_daftar"=>"2025-01-15",
        "status"=>"Non-Aktif","total_pinjaman"=>2
    ],
    [
        "id"=>"AGT-002",
        "nama"=>"Nurul Aisyah",
        "email"=>"nurul@email.com",
        "telepon"=>"082341548901",
        "alamat"=>"Yogyakarta",
        "tanggal_daftar"=>"2024-02-10",
        "status"=>"Aktif",
        "total_pinjaman"=>8
    ],
    [
        "id"=>"AGT-003",
        "nama"=>"Erlando Aditama",
        "email"=>"erlando@email.com",
        "telepon"=>"083456789198",
        "alamat"=>"Bandung",
        "tanggal_daftar"=>"2023-09-29",
        "status"=>"Aktif","total_pinjaman"=>5
        ],
    [
        "id"=>"AGT-004",
        "nama"=>"Nazhifa Naura",
        "email"=>"naura@email.com",
        "telepon"=>"084567120123",
        "alamat"=>"Surabaya",
        "tanggal_daftar"=>"2024-11-15",
        "status"=>"Non-Aktif",
        "total_pinjaman"=>3
    ],
    [
        "id"=>"AGT-005",
        "nama"=>"James Artur",
        "email"=>"artur@email.com",
        "telepon"=>"085288901296",
        "alamat"=>"Semarang",
        "tanggal_daftar"=>"2024-02-20",
        "status"=>"Aktif",
        "total_pinjaman"=>4
    ],
    [
        "id"=>"AGT-006",
        "nama"=>"Lailatul Sofia",
        "email"=>"sofia@email.com",
        "telepon"=>"085678901345",
        "alamat"=>"Pekalongan",
        "tanggal_daftar"=>"2024-08-20",
        "status"=>"Aktif",
        "total_pinjaman"=>8
    ],
    [
        "id"=>"AGT-007",
        "nama"=>"Arum Rahma",
        "email"=>"arum@email.com",
        "telepon"=>"085678908905",
        "alamat"=>"Pekalongan",
        "tanggal_daftar"=>"2024-08-19",
        "status"=>"Aktif",
        "total_pinjaman"=>12
    ]
];

// ================= FILTER =================
$status_filter = isset($_GET['status']) ? $_GET['status'] : "Semua";
$anggota_filtered = filter_anggota_by_status($anggota_list, $status_filter);

// ================= STATISTIK =================
$total_anggota = count($anggota_list);

$aktif = 0;
$nonaktif = 0;
$total_pinjaman = 0;
$teraktif = $anggota_list[0];

foreach ($anggota_list as $anggota) {
    if ($anggota['status'] == "Aktif") {
        $aktif++;
    } else {
        $nonaktif++;
    }

    $total_pinjaman += $anggota['total_pinjaman'];

    if ($anggota['total_pinjaman'] > $teraktif['total_pinjaman']) {
        $teraktif = $anggota;
    }
}

$persen_aktif = ($aktif / $total_anggota) * 100;
$persen_nonaktif = ($nonaktif / $total_anggota) * 100;
$rata_pinjaman = $total_pinjaman / $total_anggota;
?>

<div class="container mt-5">
    <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>
    
    <!-- ================= STATISTIK ================= -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5>Total Anggota</h5>
                    <h3><?= $total_anggota ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5>Aktif</h5>
                    <h3><?= round($persen_aktif) ?>%</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h5>Non-Aktif</h5>
                    <h3><?= round($persen_nonaktif) ?>%</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h5>Rata Pinjaman</h5>
                    <h3><?= round($rata_pinjaman, 1) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= FILTER ================= -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="Semua" <?= $status_filter=="Semua"?"selected":"" ?>>Semua</option>
                            <option value="Aktif" <?= $status_filter=="Aktif"?"selected":"" ?>>Aktif</option>
                            <option value="Non-Aktif" <?= $status_filter=="Non-Aktif"?"selected":"" ?>>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
            <p class="mt-2">Menampilkan: <strong><?= $status_filter ?></strong></p>
        </div>
    </div>
    
    <!-- ================= TABEL ================= -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Anggota</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Total Pinjaman</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($anggota_filtered as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= $a['nama'] ?></td>
                            <td><?= $a['email'] ?></td>
                            <td><?= $a['telepon'] ?></td>
                            <td><?= $a['alamat'] ?></td>
                            <td>
                                <span class="badge <?= $a['status']=="Aktif"?"bg-success":"bg-danger" ?>">
                                    <?= $a['status'] ?>
                                </span>
                            </td>
                            <td><?= $a['total_pinjaman'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- ================= ANGGOTA TERAKTIF ================= -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Anggota Teraktif</h5>
        </div>
        <div class="card-body">
            <h4><?= $teraktif['nama'] ?></h4>
            <p>ID: <?= $teraktif['id'] ?></p>
            <p>Total Pinjaman: <strong><?= $teraktif['total_pinjaman'] ?></strong></p>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>