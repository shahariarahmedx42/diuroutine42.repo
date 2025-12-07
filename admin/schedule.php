<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin_logged'])) { 
  header('Location: login.php'); exit; }
$msg = '';

$teachers = $conn->query('SELECT * FROM teachers');
$courses = $conn->query('SELECT * FROM courses');
$rooms = $conn->query('SELECT * FROM rooms');
$sections = $conn->query('SELECT * FROM sections');

if (isset($_GET['delete'])){ $id=(int)$_GET['delete']; 
  $conn->query("DELETE FROM schedule WHERE id=$id");
  $msg='Deleted.'; }

if ($_SERVER['REQUEST_METHOD']==='POST'){
  $day = $_POST['day'];
  $start_time = $_POST['start_time'];
  $end_time = $_POST['end_time'];
  $course_id = (int)$_POST['course_id'];
  $teacher_id = (int)$_POST['teacher_id'];
  $room_id = (int)$_POST['room_id'];
  $section_id = (int)$_POST['section_id'];
  $notes = trim($_POST['notes'] ?? null);

  if (strtotime($start_time) >= strtotime($end_time)) {
     $msg = 'Start time must be before end time.'; 
    }
  else {
    $exclude = '';
    if (!empty($_POST['id'])) { $exclude = 'AND id <> '.(int)$_POST['id']; }
    $sql = "SELECT * FROM schedule WHERE day=? AND ((start_time < ? AND end_time > ?)) AND (room_id=? OR teacher_id=? OR section_id=?) $exclude LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssiii', $day, $end_time, $start_time, $room_id, $teacher_id, $section_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->fetch_assoc()){
      $msg = 'Conflict detected: overlapping class for same teacher/room/section.';
    } else {
      if (!empty($_POST['id'])){
        $id=(int)$_POST['id'];
        $u = $conn->prepare('UPDATE schedule SET day=?, start_time=?, end_time=?, course_id=?, teacher_id=?, room_id=?, section_id=?, notes=? WHERE id=?');
        $u->bind_param('sssiiiisi',$day,$start_time,$end_time,$course_id,$teacher_id,$room_id,$section_id,$notes,$id);
        $u->execute(); $msg='Updated.';
      } else {
        $i = $conn->prepare('INSERT INTO schedule (day,start_time,end_time,course_id,teacher_id,room_id,section_id,notes) VALUES (?,?,?,?,?,?,?,?)');
        $i->bind_param('sssiiiis',$day,$start_time,$end_time,$course_id,$teacher_id,$room_id,$section_id,$notes);
        $i->execute(); $msg='Added.';
      }
    }
  }
}

$all = $conn->query('SELECT s.*, c.code AS course_code, c.title AS course_title, t.name AS teacher_name, r.name AS room_name, sec.name AS section_name, s.course_id, s.teacher_id, s.room_id, s.section_id FROM schedule s JOIN courses c ON s.course_id=c.id JOIN teachers t ON s.teacher_id=t.id JOIN rooms r ON s.room_id=r.id JOIN sections sec ON s.section_id=sec.id ORDER BY FIELD(day,"Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday","Friday"), start_time');
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Schedule</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <div class="nav"><a href="index.php">Dashboard</a></div>
  <h1>Schedule</h1>
  <?php if($msg) echo '<div class="alert">'.e($msg).'</div>'; ?>
  <h3>Add / Edit Slot</h3>
  <form method="post">
    <input type="hidden" name="id" id="s-id">
    <div class="form-group"><label>Day</label>
      <select name="day" id="s-day" required>
        <option>Saturday</option><option>Sunday</option><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option>
      </select>
    </div>
    <div class="form-group"><label>Start Time</label>
    <input type="time" name="start_time" id="s-start" required>
    </div>
    <div class="form-group"><label>End Time</label>
    <input type="time" name="end_time" id="s-end" required>
    </div>
    <div class="form-group"><label>Course</label>
    <select name="course_id" id="s-course" required>
      <?php while($c=$courses->fetch_assoc()): ?>
        <option value="<?php echo $c['id'];?>">
      <?php echo e($c['code'].' - '.$c['title']);?>
    </option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Teacher</label>
    <select name="teacher_id" id="s-teacher" required>
      <?php while($t=$teachers->fetch_assoc()): ?>
        <option value="<?php echo $t['id'];?>">
          <?php echo e($t['name']);?></option>
          <?php endwhile; ?></select></div>
    <div class="form-group"><label>Room</label>
    <select name="room_id" id="s-room" required>
      <?php while($r=$rooms->fetch_assoc()): ?>
        <option value="<?php echo $r['id'];?>">
          <?php echo e($r['name']);?></option>
          <?php endwhile; ?></select></div>
    <div class="form-group"><label>Section</label>
    <select name="section_id" id="s-section" required>
      <?php $sections->data_seek(0); 
      while($sec=$sections->fetch_assoc()): ?>
      <option value="<?php echo $sec['id'];?>">
        <?php echo e($sec['name']);?></option>
        <?php endwhile; ?></select></div>
    <div class="form-group"><label>Notes (optional)</label>
    <input name="notes" id="s-notes"></div>
    <button type="submit">Save Slot</button>
  </form>

  <h3>Existing Schedule</h3>
  <table class="table">
    <thead>
      <tr>
        <th>Day</th>
        <th>Time</th>
        <th>Course</th>
        <th>Teacher</th>
        <th>Room</th>
        <th>Section</th>
        <th>Notes</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $all->fetch_assoc()): ?>
      <tr>
        <td><?php echo e($row['day']); ?></td>
        <td><?php echo e(substr($row['start_time'],0,5).' - '.substr($row['end_time'],0,5)); ?></td>
        <td><?php echo e($row['course_code'].' - '.$row['course_title']); ?></td>
        <td><?php echo e($row['teacher_name']); ?></td>
        <td><?php echo e($row['room_name']); ?></td>
        <td><?php echo e($row['section_name']); ?></td>
        <td><?php echo e($row['notes']); ?></td>
        <td>
          <a href="#" onclick="editSlot(<?php echo $row['id']; ?>,
          '<?php echo $row['day']; ?>',
          '<?php echo substr($row['start_time'],0,5); ?>',
          '<?php echo substr($row['end_time'],0,5); ?>',
          <?php echo $row['course_id']; ?>,<?php echo $row['teacher_id']; ?>,<?php echo $row['room_id']; ?>,<?php echo $row['section_id']; ?>,'<?php echo addslashes($row['notes']); ?>')">Edit</a>
          | <a href="?delete=<?php echo $row['id']; ?>" 
          onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<script>
function editSlot(id,day,start,end,course,teacher,room,section,notes){
  document.getElementById('s-id').value = id;
  document.getElementById('s-day').value = day;
  document.getElementById('s-start').value = start;
  document.getElementById('s-end').value = end;
  document.getElementById('s-course').value = course;
  document.getElementById('s-teacher').value = teacher;
  document.getElementById('s-room').value = room;
  document.getElementById('s-section').value = section;
  document.getElementById('s-notes').value = notes;
  window.scrollTo(0,0);
}
</script>
</body></html>
