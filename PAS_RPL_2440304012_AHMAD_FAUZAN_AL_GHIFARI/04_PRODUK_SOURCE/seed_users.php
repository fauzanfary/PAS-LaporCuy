<?php
require 'config/db.php';

$users = [
    ['Admin Kelurahan Pamusian', 'admin', 'admin123', 'admin', 'Kelurahan'],
    ['Budi Santoso', 'petugas1', 'petugas123', 'petugas', 'RT 15'],
    ['Siti Rahmawati', 'warga1', 'warga123', 'warga', 'RT 15 / RW 03'],
];

$stmt = $pdo->prepare(
    'INSERT IGNORE INTO users (nama, username, password_hash, role, rt_rw) VALUES (?, ?, ?, ?, ?)'
);

foreach ($users as $user) {
    $stmt->execute([
        $user[0],
        $user[1],
        password_hash($user[2], PASSWORD_DEFAULT),
        $user[3],
        $user[4],
    ]);
}

echo 'Seeder berhasil.';
