<?php

// ===============================
// STATUS PEMINJAMAN RUANGAN
// ===============================

// Jika waktu mulai sudah lewat → status = dipinjam
$conn->query("
    UPDATE peminjaman
    SET status = 'dipinjam'
    WHERE status = 'disetujui'
    AND CONCAT(tanggal_pinjam, ' ', jam_mulai) <= NOW()
");

// Jika waktu selesai sudah lewat → status = selesai
$conn->query("
    UPDATE peminjaman
    SET status = 'selesai'
    WHERE status IN ('dipinjam','disetujui')
    AND CONCAT(tanggal_pinjam, ' ', jam_selesai) < NOW()
");


// ===============================
// STATUS PEMINJAMAN ALAT
// ===============================

// Alat sudah mulai dipinjam
$conn->query("
    UPDATE peminjaman_alat
    SET status = 'dipinjam'
    WHERE status = 'disetujui'
    AND tanggal_pinjam <= CURDATE()
");

// Alat lewat batas pengembalian
$conn->query("
    UPDATE peminjaman_alat
    SET status = 'selesai'
    WHERE status IN ('dipinjam','disetujui')
    AND tanggal_kembali < CURDATE()
");
