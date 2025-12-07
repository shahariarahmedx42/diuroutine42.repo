<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin_logged'])) { 
  header('Location: login.php'); 
  exit; 
}

if (isset($_GET['delete'])){ 
  $id=(int)$_GET['delete']; 
  $conn->query("DELETE FROM rooms WHERE id=$id"); 
}
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  if(!empty($_POST['id'])){
    $id=(int)$_POST['id']; 
    $stmt=$conn->prepare('UPDATE rooms SET name=? WHERE id=?'); 
    $stmt->bind_param('si',$name,$id); 
    $stmt->execute();
  } else { $stmt=$conn->prepare('INSERT INTO rooms (name) VALUES (?)'); 
    $stmt->bind_param('s',$name); $stmt->execute(); }
}
$res=$conn->query('SELECT * FROM rooms ORDER BY id DESC');
?>
<!doctype html>
<html>
  <head>
  <meta charset="utf-8">
  <title>Rooms</title>
  <link rel="stylesheet" href="../assets/style.css">
  </head>
  <body>
<div class="container">
  <div class="nav"><a href="index.php">Dashboard</a> 
   <a href="teachers.php">Teachers</a>
  </div>
  <h1>Rooms</h1>
  <form method="post">
    <input type="hidden" name="id" id="r-id">
    <div class="form-group">
      <label>Name</label>
      <input name="name" id="r-name" required></div>
    <button type="submit">Save</button>
  </form>
  <h3>All</h3>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($r['id']); ?></td>
          <td><?php echo e($r['name']); ?>
        </td><td><a href="#" onclick="edit('<?php echo addslashes($r['id'])?>',
        '<?php echo addslashes($r['name'])?>')">Edit</a> 
         <a href="?delete=<?php echo $r['id']?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr><?php endwhile; ?>
      </tbody>
    </table>
</div>
<script>function edit(id,name){document.getElementById('r-id').value=id;document.getElementById('r-name').value=name;}</script>
</body></html>
