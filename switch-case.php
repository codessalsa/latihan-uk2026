<?php

$role = "admin";
$nama = "Salsabila Az Zahra";

switch ($role) {
    case 'admin':
        echo "Selamat datang ".$nama.", kamu bisa mengakses semua fitur";
        break;

    case 'user':
        echo "Selamat datang ".$nama.", kamu bisa mengakses fitur tertentu";
        break;

    case 'guest':
        echo "Selamat datang ".$nama.", kamu bisa hanya bisa melihat data";
        break;
    
    default:
        echo "Role tidak dikenali";
        break;
}