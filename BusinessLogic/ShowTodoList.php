<?php

// Menambah todo ke list
function showTodoList(): void
{
    global $todoList;

    foreach ($todoList as $key => $value) {
        echo "{$key}. $value" . PHP_EOL;
    }
}
