<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin_logged'])) { 
  header('Location: login.php'); 
  exit; 
}

if (isset($_GET['delete'])){ 
  $id=(int)$_GET['delete']; 
  $conn->query("DELETE FROM courses WHERE id=$id"); 
}
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $code = trim($_POST['code'] ?? '');
  $title = trim($_POST['title'] ?? '');
  if(!empty($_POST['id'])){
    $id=(int)$_POST['id'];
    $stmt=$conn->prepare('UPDATE courses SET code=?,title=? WHERE id=?'); 
    $stmt->bind_param('ssi',$code,$title,$id); 
    $stmt->execute();
  } else {
    $stmt=$conn->prepare('INSERT INTO courses (code,title) VALUES (?,?)'); 
    $stmt->bind_param('ss',$code,$title); 
    $stmt->execute();
  }
}
$res=$conn->query('SELECT * FROM courses ORDER BY id DESC');
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Courses</title>
    <link rel="stylesheet" href="../assets/style.css">
  </head>
  <body>
<div class="container">
  <div class="nav">
    <a href="index.php">Dashboard</a> 
     <a href="teachers.php">Teachers</a>
    </div>
  <h1>Courses</h1>
  <form method="post">
    <input type="hidden" name="id" id="c-id">
    <div class="form-group"><label>Code</label>
    <input name="code" id="c-code" required></div>
    <div class="form-group"><label>Title</label>
    <input name="title" id="c-title" required></div>
    <button type="submit">Save</button>
  </form>
  <h3>All</h3>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Code</th>
        <th>Title</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r=$res->fetch_assoc()): ?>
        <tr><td><?php echo e($r['id']); ?>
      </td><td><?php echo e($r['code']); ?>
    </td><td><?php echo e($r['title']); ?>
  </td><td><a href="#" onclick="edit('<?php echo addslashes($r['id'])?>',
  '<?php echo addslashes($r['code'])?>',
  '<?php echo addslashes($r['title'])?>')">Edit</a> 
  <a href="?delete=<?php echo $r['id']?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<script>function edit(id,code,title){
  document.getElementById('c-id').value=id;document.getElementById('c-code').value=code;
  document.getElementById('c-title').value=title;
  }
  </script>
</body>
</html>
