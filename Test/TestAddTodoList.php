<?php

require_once __DIR__ . '/../Model/TodoList.php';
require_once __DIR__ . '/../BusinessLogic/AddTodoList.php';

// Mencoba menambahkan data
addTodoList("Olahraga");
addTodoList("Membaca Buku");
addTodoList("Makan Makanan Sehat");

// Melihat apakah data berhasil masuk
var_dump($todoList);
