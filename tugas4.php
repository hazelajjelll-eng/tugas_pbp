<?php
include 'koneksi.php';

// update data id = 1
mysqli_query($conn, "UPDATE mahasiswa SET nama='Budi' WHERE id=1");

echo "Data berhasil diupdate!";
?>