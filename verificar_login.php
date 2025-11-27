<?php
session_start();
echo isset($_SESSION['id']) ? 'logged' : 'not_logged';
