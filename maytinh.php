<?php
$soA = 15;
$soB = 5;
$phepToan = "*";

if ($phepToan == "+") {
    $ketQua = $soA + $soB;
} elseif ($phepToan =="-") {
    $ketQua = $soA - $soB; 
} elseif ($phepToan =="*") {
    $ketQua = $soA * $soB;
} elseif ($phepToan == "/"){
    if ($soB == 0) {
        echo "không thể chia hết cho 0";
    exit;
    }
    $ketQua = $soA / $soB;
} else {
        echo "phép toán không hợp lệ";
    exit; 
}
echo "Ket qua: $ketQua:";
