<?php

// Menambahkan todo ke list
function addTodoList(string $value): void
{
    global $todoList;

    // Menentukan key untuk todo yang akan ditambahkan
    $key = count($todoList) + 1;

    // Menambahkan todo dengan key yang sudah ditentukan
    $todoList[$key] = $value;
}
