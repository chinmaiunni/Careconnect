<?php
if(session_status() !== PHP_SESSION_ACTIVE){session_start();}
if(!isset($_SESSION['pid'])){header('Location: ../Guest/Login.php');exit;}
?>
