<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin_logged'])) 
  { 
    header('Location: login.php'); 
    exit; 
  }

$msg = '';

// Delete
if (isset($_GET['delete'])){
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare('DELETE FROM teachers WHERE id=?'); 
  $stmt->bind_param('i',$id); 
  $stmt->execute();
  $msg = 'Deleted.';
}

// Add / Edit
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  if (!empty($_POST['id'])){
    $id = (int)$_POST['id'];
    $stmt = $conn->prepare('UPDATE teachers SET name=?, email=? WHERE id=?');
    $stmt->bind_param('ssi',$name,$email,$id);
    $stmt->execute();
    $msg = 'Updated.';
  } else {
    $stmt = $conn->prepare('INSERT INTO teachers (name,email) VALUES (?,?)');
    $stmt->bind_param('ss',$name,$email); 
    $stmt->execute();
    $msg = 'Added.';
  }
}

$res = $conn->query('SELECT * FROM teachers ORDER BY id DESC');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Teachers</title>
<link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <div class="nav"><a href="index.php">Dashboard</a> 
   <a href="courses.php">Courses</a> 
    <a href="rooms.php">Rooms</a> 
     <a href="schedule.php">Schedule</a>
    </div>
  <h1>Teachers</h1>
  <?php if($msg) echo '<div class="alert">'.e($msg).'</div>'; ?>

  <h3>Add / Edit</h3>
  <form method="post">
    <input type="hidden" name="id" id="t-id">
    <div class="form-group"><label>Name</label>
    <input name="name" id="t-name" required></div>
    <div class="form-group"><label>Email</label>
    <input name="email" id="t-email"></div>
    <button type="submit">Save</button>
  </form>

  <h3>All Teachers</h3>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo e($r['id']); ?></td>
        <td><?php echo e($r['name']); ?></td>
        <td><?php echo e($r['email']); ?></td>
        <td>
          <a href="#" onclick="edit(<?php echo $r['id']?>,
          '<?php echo addslashes($r['name'])?>',
          '<?php echo addslashes($r['email'])?>')">Edit</a>
          | <a href="?delete=<?php echo $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<script>
function edit(id,name,email){
  document.getElementById('t-id').value=id;
  document.getElementById('t-name').value=name;
  document.getElementById('t-email').value=email;
  window.scrollTo(0,0);
}
</script>
</body></html>
