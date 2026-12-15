<?php

// Menampilkan tampilan daftar todo
function viewShowTodoList()
{
    while (true) {
        showTodoList();

        echo "MENU: " . PHP_EOL;
        echo "1. TAMBAH TODO" . PHP_EOL;
        echo "2. HAPUS TODO" . PHP_EOL;
        echo "x. KELUAR" . PHP_EOL;

        $option = input("PILIH");

        if ($option == "1") {
            // viewAddTodoList();
        } else if ($option == "2") {
            // viewRemoveTodoList();
        } else if ($option == "x") {
            break;
        } else if ($option == trim("")) {
            echo "PILIHAN TIDAK BOLEH KOSONG" . PHP_EOL;
        } else {
            echo "PILIHAN TIDAK VALID" . PHP_EOL;
        }
    }

    echo "SAMPAI JUMPA KEMBALI!" . PHP_EOL;
}
