<?php

// Menghapus todo dari list
function removeTodoList(int $key): bool
{
    global $todoList;

    // Mengecek apakah todo yang dihapus valid
    if ($key > count($todoList)) {
        return false;
    }

    // Menggeser urutan todo ke depan untuk mengisi posisi yang dihapus
    for ($i = $key; $i < count($todoList); $i++) {
        $todoList[$i] = $todoList[$i + 1];
    }

    // Menghapus todo urutan paling terkahir
    unset($todoList[count($todoList)]);

    return true;
}
