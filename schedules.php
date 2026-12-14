<?php require 'config.php'; require_role('admin'); require 'layout.php';
$D=[1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',7=>'Sun'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$a=$_POST['action']??'';
 if($a==='delete'){q("DELETE FROM work_schedules WHERE id=?",[(int)$_POST['id']]);flash('Schedule deleted.');}
 if($a==='save'){$aid=(int)$_POST['assistant_id'];$days=array_filter(array_map('intval',$_POST['days']??[]),fn($x)=>$x>=1&&$x<=7);
  $st=$_POST['start_time'];$en=$_POST['end_time'];$co=$_POST['attendance_cutoff'];$g=(int)$_POST['grace_minutes'];$es=$_POST['effective_start'];$ee=$_POST['effective_end']?:null;$err=[];
  if(!one("SELECT id FROM student_assistants WHERE id=?",[$aid]))$err[]='Select a student.';
  if(!$days)$err[]='Select at least one workday.';
  if($en<=$st)$err[]='End time must be after start time.';
  if($co<$st||$co>$en)$err[]='Cutoff must be between start and end time.';
  if($g<0||$g>120)$err[]='Grace period must be 0-120 minutes.';
  if(!$es||($ee&&$ee<$es))$err[]='Check effective dates.';
  if($err)flash(implode(' ',$err));
  else{db()->beginTransaction();if($sid=(int)$_POST['id'])q("DELETE FROM work_schedules WHERE id=?",[$sid]);
   foreach($days as $d)q("INSERT INTO work_schedules(assistant_id,day_of_week,start_time,end_time,grace_minutes,attendance_cutoff,effective_start,effective_end) VALUES(?,?,?,?,?,?,?,?)",[$aid,$d,$st,$en,$g,$co,$es,$ee]);
   db()->commit();flash('Schedule saved.');}}
 header('Location: schedules.php');exit;}
$sid=(int)($_GET['student']??0);
$rows=all("SELECT w.*,a.first_name,a.last_name,a.student_no FROM work_schedules w JOIN student_assistants a ON a.id=w.assistant_id ".($sid?"WHERE a.id=? ":"")."ORDER BY a.last_name,w.day_of_week",$sid?[$sid]:[]);
$stu=all("SELECT id,student_no,first_name,last_name FROM student_assistants WHERE status='Active' ORDER BY last_name");
head('Work Schedules');?>
<div class="bar"><form class="filters"><select name="student" onchange="this.form.submit()"><option value="">All student assistants</option>
<?php foreach($stu as $s)echo "<option value='{$s['id']}'".($s['id']==$sid?' selected':'').">".e($s['last_name'].', '.$s['first_name'])."</option>";?></select></form>
<button class="btn" onclick="openF()"><i class="fa-solid fa-plus"></i> Assign Schedule</button></div>
<div class="card tw"><table><tr><th>Student</th><th>Day</th><th>Time</th><th>Grace</th><th>Cutoff</th><th>Effective</th><th>Actions</th></tr>
<?php foreach($rows as $r)echo "<tr><td>".e($r['student_no'].' — '.$r['last_name'].', '.$r['first_name'])."</td><td>{$D[$r['day_of_week']]}</td><td>".t12($r['start_time'])." – ".t12($r['end_time'])."</td><td>{$r['grace_minutes']} min</td><td>".t12($r['attendance_cutoff'])."</td><td>".e($r['effective_start'])." → ".e($r['effective_end']?:'open')."</td><td class='act'>
<button class='btn sm ghost' data-s='".e(json_encode($r))."' onclick='openF(JSON.parse(this.dataset.s))'>Edit</button>
<form method='post' onsubmit=\"return confirm('Delete this schedule?')\"><input type='hidden' name='csrf' value='".csrf()."'><input type='hidden' name='action' value='delete'><input type='hidden' name='id' value='{$r['id']}'><button class='btn sm danger'>Delete</button></form></td></tr>";
if(!$rows)echo "<tr><td colspan=7 class=muted>No schedules.</td></tr>";?></table></div>
<dialog id="dlg"><form method="post" class="form"><h3>Work Schedule</h3><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="0">
<label>Student Assistant<select name="assistant_id" required><?php foreach($stu as $s)echo "<option value='{$s['id']}'>".e($s['student_no'].' — '.$s['last_name'].', '.$s['first_name'])."</option>";?></select></label>
<label>Assigned Workdays</label><div class="days"><?php foreach($D as $k=>$v)echo "<label><input type='checkbox' name='days[]' value='$k'> $v</label>";?></div>
<div class="two"><label>Start Time<input type="time" name="start_time" value="08:00" required></label><label>End Time<input type="time" name="end_time" value="12:00" required></label>
<label>Grace Period (min)<input type="number" name="grace_minutes" value="15" min="0" max="120" required></label><label>Attendance Cutoff<input type="time" name="attendance_cutoff" value="09:00" required></label>
<label>Effective Start<input type="date" name="effective_start" value="<?=date('Y-m-d')?>" required></label><label>Effective End (optional)<input type="date" name="effective_end"></label></div>
<div class="end"><button type="button" class="btn ghost" onclick="dlg.close()">Cancel</button><button class="btn">Save</button></div></form></dialog>
<script>const f=dlg.querySelector('form');function openF(s){f.reset();f.id.value=s?s.id:0;f.querySelectorAll('[name="days[]"]').forEach(c=>c.checked=!!s&&c.value==s.day_of_week);
if(s){f.assistant_id.value=s.assistant_id;f.start_time.value=s.start_time.slice(0,5);f.end_time.value=s.end_time.slice(0,5);f.grace_minutes.value=s.grace_minutes;f.attendance_cutoff.value=s.attendance_cutoff.slice(0,5);f.effective_start.value=s.effective_start;f.effective_end.value=s.effective_end||'';}dlg.showModal();}</script>
<?php foot();
