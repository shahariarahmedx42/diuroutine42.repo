<?php

// config file is in the previous folder
require_once __DIR__ . '/../config.php'; 

// Ensure the e() function is defined if it's somehow missing from config.php
if (!function_exists('e')) {
    function e($text) { return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8'); }
}

// --- Data Setup ---
// Fetch all teachers for the dropdown
$teachers = $conn->query('SELECT id, name FROM teachers ORDER BY name');

$selected = $_GET['teacher_id'] ?? null;
$days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];

// --- Database Function ---
function getSlotsByTeacher($conn,$teacher_id){
  // Selects schedule slots, joining to get course, room, and section names.
  $stmt = $conn->prepare('
    SELECT 
        s.*, 
        c.code AS course_code, 
        c.title AS course_title, 
        r.name AS room_name, 
        sec.name AS section_name 
    FROM schedule s 
    JOIN courses c ON s.course_id=c.id 
    JOIN rooms r ON s.room_id=r.id 
    JOIN sections sec ON s.section_id=sec.id 
    WHERE s.teacher_id=? 
    ORDER BY FIELD(day,\'Saturday\',\'Sunday\',\'Monday\',\'Tuesday\',\'Wednesday\',\'Thursday\',\'Friday\'), start_time
  ');
  if ($stmt === false) return null;
  $stmt->bind_param('i',$teacher_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $stmt->close();
  return $result;
}

$slots = null; 
if ($selected) { 
    $slots = getSlotsByTeacher($conn,(int)$selected); 
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Teacher Schedule</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
  <h1>Teacher Schedule View</h1>
  
  <!-- Teacher Selection Form -->
  <form method="get">
    <div class="form-group">
      <label>Select Teacher</label>
      <select name="teacher_id" onchange="this.form.submit()">
        <option value="">-- Choose --</option>
        <?php while($t=$teachers->fetch_assoc()): ?>
          <option 
            value="<?php echo e($t['id']); ?>" 
            <?php if($selected == $t['id']) echo 'selected'; ?>
          >
            <?php echo e($t['name']); ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>

  <!-- Schedule Display Grid -->
  <?php if($slots && $slots->num_rows > 0): ?>
    <table class="week-grid">
      <thead>
        <tr>
          <th>Time / Day</th>
          <?php foreach($days as $d) echo '<th>'.e($d).'</th>'; ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $times = []; $data = [];
        $slots->data_seek(0);
        while($r = $slots->fetch_assoc()){
          $timeKey = substr($r['start_time'],0,5).' - '.substr($r['end_time'],0,5);
          $times[$timeKey] = $timeKey;
          $data[$r['day']][$timeKey] = $r;
        }
        
        // Sort times chronologically
        ksort($times); 
        
        foreach($times as $time): ?>
        <tr>
          <td><?php echo e($time); ?></td>
          <?php foreach($days as $d): ?>
            <td>
              <?php if(!empty($data[$d][$time])){ 
                $s=$data[$d][$time]; 
                echo '<strong>'.e($s['course_code']).'</strong><br>';
                echo e($s['course_title']).'<br>';
                echo 'Section: '.e($s['section_name']).'<br>';
                echo 'Room: '.e($s['room_name']); 
              } else { 
                echo '-'; 
              } ?>
            </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif ($selected): ?>
    <p class="no-data">No schedule found for the selected teacher.</p>
  <?php else: ?>
    <p class="no-data">Please select a teacher from the dropdown to view their weekly schedule.</p>
  <?php endif; ?>

</div>
</body>
</html>