<?php
$conn = new PDO("mysql:host=localhost;dbname=loginmvc", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
