<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
require_once 'functions_anggota.php';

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

// ================= PROSES =================
$total = hitung_total_anggota($anggota_list);
$aktif = hitung_anggota_aktif($anggota_list);
$nonaktif = $total - $aktif;
$rata = hitung_rata_rata_pinjaman($anggota_list);
$teraktif = cari_anggota_teraktif($anggota_list);

// BONUS: search + sort
$keyword = $_GET['keyword'] ?? "";
$status_filter = $_GET['status'] ?? "Semua";

// filter
$data = ($status_filter != "Semua") 
    ? filter_by_status($anggota_list, $status_filter)
    : $anggota_list;

// search
$data = search_by_nama($data, $keyword);

// sort
$data = sort_by_nama($data);

// data terpisah
$anggota_aktif = filter_by_status($anggota_list, "Aktif");
$anggota_nonaktif = filter_by_status($anggota_list, "Non-Aktif");
?>

<div class="container mt-5">
    <h1 class="mb-4">Sistem Anggota Perpustakaan</h1>
    
    <!-- ================= STATISTIK ================= -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary p-3">
                Total: <?= $total ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success p-3">
                Aktif: <?= $aktif ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger p-3">
                Non-Aktif: <?= $nonaktif ?>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning p-3">
                Rata: <?= round($rata,1) ?>
            </div>
        </div>
    </div>

    <!-- SEARCH + FILTER -->
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="text" name="keyword" class="form-control" placeholder="Cari nama...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="Semua">Semua</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Non-Aktif">Non-Aktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>

    <!-- ================= TABEL ================= -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Daftar Anggota
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Total Pinjaman</th>
                </tr>
                <?php foreach ($data as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['nama'] ?></td>
                    <td><?= $a['email'] ?></td>
                    <td><?= $a['status'] ?></td>
                    <td><?= format_tanggal_indo($a['tanggal_daftar']) ?></td>
                    <td><?= $a['total_pinjaman'] ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <!-- ================= TERAKTIF ================= -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Anggota Teraktif
        </div>
        <div class="card-body">
            <h5><?= $teraktif['nama'] ?></h5>
            <p>Total Pinjaman: <?= $teraktif['total_pinjaman'] ?></p>
        </div>
    </div>

    <!-- ================= AKTIF ================= -->
    <div class="card mb-3">
        <div class="card-header">Anggota Aktif</div>
        <ul class="list-group">
            <?php foreach ($anggota_aktif as $a): ?>
            <li class="list-group-item"><?= $a['nama'] ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- ================= NON AKTIF ================= -->
    <div class="card">
        <div class="card-header">Anggota Non-Aktif</div>
        <ul class="list-group">
            <?php foreach ($anggota_nonaktif as $a): ?>
            <li class="list-group-item"><?= $a['nama'] ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>

</body>
</html>