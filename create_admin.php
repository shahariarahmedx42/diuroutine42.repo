<?php
// run_once_create_admin.php -- Run once then delete this file for security
require 'config.php';
$username = 'admin';
$password = 'admin123'; // change after first login
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare('SELECT id FROM admins WHERE username=?'); 
$stmt->bind_param('s',$username); 
$stmt->execute(); 
$res = $stmt->get_result();
if($res->fetch_assoc()){ 
    echo 'Admin already exists.'; 
    exit; }
$ins = $conn->prepare('INSERT INTO admins (username,password) VALUES (?,?)'); 
$ins->bind_param('ss',$username,$hash);
$ins->execute();
if($ins->affected_rows) 
    echo 'Admin created. Now delete run_once_create_admin.php for security.'; 
else echo 'Failed to create admin.';
