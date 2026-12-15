<?php
session_start();
unset($_SESSION['admin_nim_id']);
unset($_SESSION['PHP_AUTH_USER']);
unset($_SESSION['PHP_AUTH_PW']);
header('location:./');