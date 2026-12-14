<?php

require_once __DIR__ . '/../Helper/Input.php';

$name = input("Masukan Nama Lengkap");

echo "Halo {$name}!" . PHP_EOL;
