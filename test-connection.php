<?php
$host = '127.0.0.1';
$port = '1521';
$sid = 'BOESA_FASHION'; // Ini adalah SID, bukan service name
$username = 'CRYSTYNE';
$password = 'JeSuSchRist';

// Format untuk SID (bukan service name)
$conn = oci_connect($username, $password, "$host:$port/$sid");

if (!$conn) {
    $e = oci_error();
    echo "❌ GAGAL KONEKSI!\n";
    echo "Error: " . $e['message'] . "\n";
} else {
    echo "✅ KONEKSI BERHASIL!\n";
    $query = "SELECT COUNT(*) as total FROM PENGGUNA";
    $stid = oci_parse($conn, $query);
    oci_execute($stid);
    $row = oci_fetch_assoc($stid);
    echo "Jumlah data di tabel PENGGUNA: " . $row['TOTAL'] . "\n";
    oci_close($conn);
}
