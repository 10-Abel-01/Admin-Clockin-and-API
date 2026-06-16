<?php
$password_asli = "yuda111"; 

$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

echo "<h3>Hasil Enkripsi Password</h3>";
echo "Password Asli: <b>" . $password_asli . "</b><br>";
echo "Hash: <input type='text' value='" . $password_hash . "' style='width: 450px;' readonly><br><br>";
echo "<i>Gunakan hash di atas untuk dimasukkan ke kolom password di database.</i>";
?>