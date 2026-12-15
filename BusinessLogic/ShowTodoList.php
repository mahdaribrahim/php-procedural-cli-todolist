<?php

// Menambah todo ke list
function showTodoList(): void
{
    global $todoList;

    if (count($todoList) == 0) {
        echo "BELUM ADA TODO DI DAFTAR" . PHP_EOL;
    }

    foreach ($todoList as $key => $value) {
        echo "{$key}. $value" . PHP_EOL;
    }
}
