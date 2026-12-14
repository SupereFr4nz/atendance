<?php require 'config.php'; require_role('student'); require 'layout.php';
$aid=$_SESSION['aid'];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();[$ok,$m]=($_POST['action']??'')==='in'?do_time_in($aid):do_time_out($aid);flash($m);header('Location: dtr.php');exit;}
$me=one("SELECT * FROM student_assistants WHERE id=?",[$aid]);$d=date('Y-m-d');
$sch=schedule_for($aid,$d);$rec=one("SELECT * FROM attendance WHERE assistant_id=? AND attendance_date=?",[$aid,$d]);
[$st]=compute_status($sch,$rec['time_in']??null,$d);
$hist=all("SELECT * FROM attendance WHERE assistant_id=? ORDER BY attendance_date DESC LIMIT 30",[$aid]);
$tot=one("SELECT COALESCE(SUM(rendered_hours),0) h FROM attendance WHERE assistant_id=?",[$aid])['h'];
$week=all("SELECT * FROM work_schedules WHERE assistant_id=? AND effective_start<=? AND (effective_end IS NULL OR effective_end>=?) ORDER BY day_of_week",[$aid,$d,$d]);
$D=[1=>'Mon',2=>'Tue',3=>'Wed',4=>'Thu',5=>'Fri',6=>'Sat',7=>'Sun'];
head('My Daily Time Record');?>
<div class="grid2"><div class="card center"><p class="muted"><?=e($me['first_name'].' '.$me['last_name'])?> · <?=e($me['student_no'])?></p>
<div class="clock" id="clk"><?=date('g:i:s A')?></div><p><?=date('l, F j, Y')?></p>
<p>Today's schedule: <b><?=$sch?t12($sch['start_time']).' – '.t12($sch['end_time']).' (grace '.$sch['grace_minutes'].' min)':'No schedule today'?></b></p>
<p>Status: <?=badge($st)?> &nbsp; Rendered today: <b><?=e($rec['rendered_hours']??0)?> h</b></p>
<form method="post" class="big"><input type="hidden" name="csrf" value="<?=csrf()?>">
<button class="btn lg" name="action" value="in" <?=(!$sch||$rec)?'disabled':''?>><i class="fa-solid fa-right-to-bracket"></i> Time In<?=$rec?' · '.t12($rec['time_in']):''?></button>
<button class="btn lg danger" name="action" value="out" <?=(!$rec||$rec['time_out'])?'disabled':''?>><i class="fa-solid fa-right-from-bracket"></i> Time Out<?=!empty($rec['time_out'])?' · '.t12($rec['time_out']):''?></button></form></div>
<div class="card"><h3>My Assigned Schedule</h3><table><tr><th>Day</th><th>Time</th><th>Cutoff</th></tr>
<?php foreach($week as $w)echo "<tr><td>{$D[$w['day_of_week']]}</td><td>".t12($w['start_time'])." – ".t12($w['end_time'])."</td><td>".t12($w['attendance_cutoff'])."</td></tr>";?></table>
<p>Total rendered hours: <b><?=e($tot)?></b></p></div></div>
<div class="card"><h3>Previous DTR Records</h3><div class="tw"><table><tr><th>Date</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Hours</th></tr>
<?php foreach($hist as $h)echo "<tr><td>".e($h['attendance_date'])."</td><td>".t12($h['time_in'])."</td><td>".t12($h['time_out'])."</td><td>".badge($h['status'])."</td><td>".e($h['rendered_hours'])."</td></tr>";
if(!$hist)echo "<tr><td colspan=5 class=muted>No records yet.</td></tr>";?></table></div></div>
<script>let t=<?=time()*1000?>;setInterval(()=>{t+=1000;clk.textContent=new Date(t).toLocaleTimeString('en-US',{timeZone:'Asia/Manila'})},1000);</script>
<?php foot();
