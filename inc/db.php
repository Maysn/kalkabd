<?php

$conn = mysqli_connect('localhost', 'root', '', 'kalkabd');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}