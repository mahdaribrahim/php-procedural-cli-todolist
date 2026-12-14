<?php

require_once __DIR__ . '/../Model/TodoList.php';
require_once __DIR__ . '/../BusinessLogic/ShowTodoList.php';

// Menambahkan data dummy
$todoList[1] = "Olahraga";
$todoList[2] = "Membaca Buku";
$todoList[3] = "Makan Makanan Sehat";

// Mengecek apakah tampil data yang ditambahkan
showTodoList();
