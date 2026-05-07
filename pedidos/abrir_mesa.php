<?php
require "../auth.php";

$mesa_id = (int)$_GET['id'];

header("Location: ../pedidos/index.php?mesa=$mesa_id");
exit;