<?php
require_once 'Keuangan.php';

$manajer = new ManajerKeuangan();

if (isset($_GET['id'])) {
    $manajer->hapusTransaksi($_GET['id']);
}

header("Location: index.php");
exit;
?>