<?php
$data = ["Andi", "Budi", "Citra", "Dina"];

echo "Cek array: ";
var_dump(is_array($data));

echo "<br>Jumlah data: ";
echo count($data);

echo "<br><br>Sort:<br>";
sort($data);
print_r($data);

echo "<br><br>Shuffle:<br>";
shuffle($data);
print_r($data);
?>