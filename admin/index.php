<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin_logged'])) { 
  header('Location: login.php'); 
  exit; 
}
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
  <div class="nav">
    <a href="teachers.php">Teachers</a>
    <a href="courses.php">Courses</a>
    <a href="rooms.php">Rooms</a>
    <a href="schedule.php">Schedule</a>
    <a href="logout.php">Logout</a>
  </div>
  <h1>Admin Dashboard</h1>
  <p>Manage Teachers, Courses, Rooms and the Schedule from the menu.</p>
</div>
</body></html>
