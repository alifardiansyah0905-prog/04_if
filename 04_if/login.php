<?php
$username = $_POST['username'];
$password = $_POST['pass'];
if ((($username == "pilo") && ($password == "passpilo")) || 
    (($username == "alipoe") && ($password == "passloep"))) {
    echo "Login sukses";
}
else {
    echo "Login gagal";
}
?>