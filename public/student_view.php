<?php
require_once __DIR__ . '/../config.php';
$sections = $conn->query('SELECT * FROM sections');
$selected = $_GET['section_id'] ?? null;
$days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];

function getSlotsBySection($conn,$section_id){
  $stmt = $conn->prepare('SELECT s.*, c.code AS course_code, c.title AS course_title, t.name AS teacher_name, r.name AS room_name FROM schedule s 
  JOIN courses c ON s.course_id=c.id JOIN teachers t ON s.teacher_id=t.id 
  JOIN rooms r ON s.room_id=r.id WHERE s.section_id=? 
  ORDER BY FIELD(day,\'Saturday\',\'Sunday\',\'Monday\',\'Tuesday\',\'Wednesday\',\'Thursday\',\'Friday\'), start_time');
  $stmt->bind_param('i',$section_id);
  $stmt->execute();
  return $stmt->get_result();
}

$slots = null;
if ($selected){ $slots = getSlotsBySection($conn,(int)$selected); }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Student Routine</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <h1>Student Routine</h1>
  <form method="get">
    <div class="form-group"><label>Select Section</label>
      <select name="section_id" onchange="this.form.submit()">
        <option value="">-- Choose --</option>
        <?php while($sec=$sections->fetch_assoc()): ?>
          <option value="<?php echo $sec['id']; ?>" <?php if($selected==$sec['id']) echo 'selected'; ?>><?php echo e($sec['name']); ?></option>
        <?php endwhile; ?>
      </select>
    </div>
  </form>

  <?php if($slots): ?>
    <table class="week-grid">
      <thead>
        <tr><th>Time / Day</th>
        <?php foreach($days as $d) echo '<th>'.e($d).'</th>'; ?>
      </tr></thead>
      <tbody>
        <?php
        // Collect unique time slots
        $times = [];
        $data = [];
        $slots->data_seek(0);
        while($r = $slots->fetch_assoc()){
          $timeKey = substr($r['start_time'],0,5).' - '.substr($r['end_time'],0,5);
          $times[$timeKey] = $timeKey;
          $data[$r['day']][$timeKey] = $r;
        }
        foreach($times as $time):
        ?>
        <tr>
          <td><?php echo e($time); ?></td>
          <?php foreach($days as $d): ?>
            <td>
              <?php if(!empty($data[$d][$time])){
                $s = $data[$d][$time];
                echo '<strong>'.e($s['course_code']).'</strong><br>'.e($s['course_title']).'<br>'.e($s['teacher_name']).'<br>'.e($s['room_name']);
              } else { echo '-'; } ?>
            </td>
          <?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

</div>
</body></html>
