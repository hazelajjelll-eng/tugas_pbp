<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Mahasiswa</h2>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Jurusan</th>
</tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$no = 1;
















while($row = mysqli_fetch_assoc($data)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['jurusan'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>