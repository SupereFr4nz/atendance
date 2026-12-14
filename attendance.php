<?php require 'config.php'; require_role('admin'); require 'layout.php';
$date=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['date']??'')?$_GET['date']:date('Y-m-d');
$f=['name'=>trim($_GET['name']??''),'sid'=>trim($_GET['sid']??''),'dept'=>$_GET['dept']??'','status'=>$_GET['status']??''];
$rows=day_rows($date,$f);head('Attendance Monitoring');?>
<div class="card"><form class="filters wrap"><input type="date" name="date" value="<?=e($date)?>"><input name="name" placeholder="Student name" value="<?=e($f['name'])?>"><input name="sid" placeholder="Student ID" value="<?=e($f['sid'])?>">
<select name="dept"><option value="">All departments</option><?php foreach(departments() as $x)echo "<option".($x===$f['dept']?' selected':'').">".e($x)."</option>";?></select>
<select name="status"><option value="">All statuses</option><?php foreach(['Present','Late','Absent','No Schedule','Pending'] as $x)echo "<option".($x===$f['status']?' selected':'').">$x</option>";?></select>
<button class="btn">Filter</button><a class="btn ghost" href="attendance.php">Reset</a></form></div>
<div class="card tw"><table><tr><th>Student ID</th><th>Name</th><th>Schedule</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Hours</th></tr>
<?php foreach($rows as $r)echo "<tr><td>".e($r['student_no'])."</td><td>".e($r['last_name'].', '.$r['first_name'])."</td><td>".($r['sch']?t12($r['sch']['start_time']).' – '.t12($r['sch']['end_time']):'—')."</td><td>".t12($r['time_in'])."</td><td>".t12($r['time_out'])."</td><td>".badge($r['st']).($r['late']?" <small>({$r['late']} min)</small>":'')."</td><td>".e($r['rendered_hours']?:'—')."</td></tr>";
if(!$rows)echo "<tr><td colspan=7 class=muted>No records match.</td></tr>";?></table></div>
<?php foot();
