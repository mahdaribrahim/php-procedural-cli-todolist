<?php

// Menampilkan tampilan tambah todo
function viewAddTodoList(): void
{
    $value = input("TAMBAHKAN NAMA TODO (x UNTUK BATAL)");

    if ($value == "x") {
        return;
    } else if ($value == trim("")) {
        echo "TODO TIDAK BOLEH KOSONG" . PHP_EOL;
    } else {
        addTodoList($value);
    }
}
