<?php
require __DIR__ . '/db.php';

$daftarNama = [
    'dr. Budi Santoso', 'Ns. Siti Aminah', 'Ns. Agus Wijaya', 'dr. Dewi Lestari', 'dr. Rahmat Hidayat', 'Ns. Nur Fadilah',
    'dr. Andi Pratama', 'Ns. Rina Marlina', 'dr. Joko Susilo', 'dr. Fitri Handayani', 'Ns. Dedi Kurniawan', 'Ns. Yuni Astuti',
];

if (Pegawai::count() == 0) {
    foreach ($daftarNama as $nama) {
        Pegawai::create(['peg_nama' => $nama]);
    }
}

if (Tim::count() == 0) {
    $ids = Pegawai::orderBy('peg_id')->pluck('peg_id');

    $tim = Tim::create(['tim_name' => 'Tim Pelayanan IGD']);
    foreach ($ids->slice(0, 3) as $id) {
        TimPeg::create(['tim_id' => $tim->tim_id, 'peg_id' => $id]);
    }

    $tim = Tim::create(['tim_name' => 'Tim Mutu dan Keselamatan Pasien']);
    foreach ($ids->slice(3, 3) as $id) {
        TimPeg::create(['tim_id' => $tim->tim_id, 'peg_id' => $id]);
    }
}

echo "Seeder selesai: " . Pegawai::count() . " pegawai, " . Tim::count() . " tim.\n";