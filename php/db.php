<?
mysqli_report(MYSQLI_REPORT_ERROR);
session_start();

$host = 'localhost';
$login = 'root';
$password = '';
$base = 'demoex1';

$db = new mysqli($host, $login, $password, $base);

if (!$db) {
	die('connection error');
}