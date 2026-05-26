<?php
require 'controller.php';

delete($_GET['id']);
header("Location: view.php");

?>