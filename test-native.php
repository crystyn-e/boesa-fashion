<?php
$username = 'crystyne';
$password = 'JeSuSChRiSt';
$connectionString = 'localhost/XE';

$conn = oci_connect($username, $password, $connectionString);

if (!$conn) {
    $e = oci_error();
    echo "❌ Gagal konek ke Oracle:\n";
    echo "Error: " . $e['message'] . "\n";
} else {
    echo "✅ SUKSES! Terkoneksi ke Oracle!\n";
    echo "Username: " . $username . "\n";
    echo "Database: " . $connectionString . "\n";
    oci_close($conn);
}
