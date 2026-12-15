<?php

// Menampilkan tampilan daftar todo
function viewShowTodoList()
{
    while (true) {
        showTodoList();

        echo "MENU: " . PHP_EOL;
        echo "a. TAMBAH TODO" . PHP_EOL;
        echo "b. HAPUS TODO" . PHP_EOL;
        echo "x. KELUAR" . PHP_EOL;

        $option = input("PILIH");

        if ($option == "a") {
            viewAddTodoList();
        } else if ($option == "b") {
            viewRemoveTodoList();
        } else if ($option == "x") {
            break;
        } else if ($option == "") {
            echo "PILIHAN TIDAK BOLEH KOSONG" . PHP_EOL;
        } else {
            echo "PILIHAN TIDAK VALID" . PHP_EOL;
        }
    }

    echo "SAMPAI JUMPA KEMBALI!" . PHP_EOL;
}
