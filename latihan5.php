<?php
$umur = 13;

if ($umur < 13) {
    echo "Kamu adalah anak anak";
} elseif ($umur <= 17 && $umur >= 13) {
    echo "Kamu adalah remaja";   
} else {
    echo "Kamu sudah dewasa";
}
?>