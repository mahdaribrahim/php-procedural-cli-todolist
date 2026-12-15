<?php

// Menampilkan tampilan hapus todo
function viewRemoveTodoList(): void
{
    $key = input("MASUKAN NOMOR TODO YANG INGIN DIHAPUS (x UNTUK BATAL)");

    if ($key == "x") {
        return;
    } else if ($key == trim("")) {
        echo "NOMOR TODO TIDAK BOLEH KOSONG" . PHP_EOL;
    } else if (!ctype_digit($key)) {
        echo "INPUT HARUS BERUPA ANGKA BULAT" . PHP_EOL;
    } else {
        $success = removeTodoList((int) $key);
        if (!$success) {
            echo "NOMOR TODO TIDAK ADA" . PHP_EOL;
        }
    }
}
