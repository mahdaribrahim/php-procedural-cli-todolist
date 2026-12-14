<?php

require_once __DIR__ . '/../Model/TodoList.php';
require_once __DIR__ . '/../BusinessLogic/RemoveTodoList.php';

// Menambahkan data dummy
$todoList[1] = "Olahraga";
$todoList[2] = "Membaca Buku";
$todoList[3] = "Makan Makanan Sehat";

// Tampilkan data utuh
var_dump($todoList);

// Mencoba menghapus data berdasarkan key
removeTodoList(2);

// Cek apakah data terhapus
var_dump($todoList);
