<?php require 'config.php'; require_role('admin'); require 'layout.php';
$type=$_GET['type']??'daily';$from=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['from']??'')?$_GET['from']:date('Y-m-d');
$to=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['to']??'')?$_GET['to']:$from;$sid=(int)($_GET['student']??0);$run=isset($_GET['type']);
if($type==='daily')$to=$from;
if($type==='weekly'){$from=date('Y-m-d',strtotime('monday this week',strtotime($from)));$to=date('Y-m-d',strtotime("$from +6 days"));}
if($type==='monthly'){$to=date('Y-m-t',strtotime($from));$from=date('Y-m-01',strtotime($from));}
if($to<$from)$to=$from;
$stu=all("SELECT id,student_no,first_name,last_name FROM student_assistants ORDER BY last_name");
$det=[];$sum=[];$tot=['Present'=>0,'Late'=>0,'Absent'=>0,'hours'=>0];
if($run&&($type!=='dtr'||$sid)){
 for($t=strtotime($from);$t<=min(strtotime($to),strtotime('today'));$t=strtotime('+1 day',$t)){$d=date('Y-m-d',$t);
  foreach(day_rows($d,$sid?['id'=>$sid]:[]) as $r){if(!in_array($r['st'],['Present','Late','Absent']))continue;
   $r['date']=$d;$det[]=$r;$tot[$r['st']]++;$tot['hours']+=$r['rendered_hours'];
   $k=$r['id'];$sum[$k]??=['name'=>$r['last_name'].', '.$r['first_name'],'no'=>$r['student_no'],'Present'=>0,'Late'=>0,'Absent'=>0,'hours'=>0];
   $sum[$k][$r['st']]++;$sum[$k]['hours']+=$r['rendered_hours'];}}}
$titles=['daily'=>'Daily Attendance Report','weekly'=>'Weekly Attendance Report','monthly'=>'Monthly Attendance Report','dtr'=>'Individual Daily Time Record','hours'=>'Total Rendered Working Hours'];
head('Reports');?>
<div class="card noprint"><form class="filters wrap"><select name="type"><?php foreach($titles as $k=>$v)echo "<option value='$k'".($k===$type?' selected':'').">$v</option>";?></select>
<label class="inl">From <input type="date" name="from" value="<?=e($from)?>"></label><label class="inl">To <input type="date" name="to" value="<?=e($to)?>"></label>
<select name="student"><option value="">All students</option><?php foreach($stu as $s)echo "<option value='{$s['id']}'".($s['id']==$sid?' selected':'').">".e($s['last_name'].', '.$s['first_name'])."</option>";?></select>
<button class="btn">Generate</button><?php if($run)echo '<button type="button" class="btn ghost" onclick="window.print()"><i class="fa-solid fa-print"></i> Print / Save as PDF</button>';?></form>
<small class="muted">Daily uses “From”; Weekly/Monthly use the week/month containing “From”; DTR needs a student; Hours and DTR use the full range.</small></div>
<?php if($run):?><div class="card" id="rep"><h2>Student Assistant Attendance — <?=$titles[$type]?></h2>
<p class="muted">Period: <?=e($from)?> to <?=e($to)?> · Generated <?=date('M j, Y g:i A')?></p>
<?php if($type==='dtr'&&!$sid)echo "<p class='alert err'>Please select a student for the DTR.</p>";else{
 if($type==='dtr'){$m=one("SELECT * FROM student_assistants WHERE id=?",[$sid]);echo "<p><b>".e($m['first_name'].' '.$m['last_name'])."</b> · ".e($m['student_no'])." · ".e($m['course'].' - '.$m['year_level'])." · ".e($m['department'])."</p>";}?>
<div class="cards sm"><div class="stat g"><b><?=$tot['Present']?></b><span>Present</span></div><div class="stat o"><b><?=$tot['Late']?></b><span>Late</span></div><div class="stat r"><b><?=$tot['Absent']?></b><span>Absent</span></div><div class="stat"><b><?=number_format($tot['hours'],2)?></b><span>Total Hours</span></div></div>
<div class="tw"><?php if($type==='hours'){?><table><tr><th>Student ID</th><th>Name</th><th>Present</th><th>Late</th><th>Absent</th><th>Total Hours</th></tr>
<?php foreach($sum as $s)echo "<tr><td>".e($s['no'])."</td><td>".e($s['name'])."</td><td>{$s['Present']}</td><td>{$s['Late']}</td><td>{$s['Absent']}</td><td><b>".number_format($s['hours'],2)."</b></td></tr>";?></table>
<?php }else{?><table><tr><th>Date</th><?=$type==='dtr'?'':'<th>Student</th>'?><th>Schedule</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Hours</th></tr>
<?php foreach($det as $r)echo "<tr><td>".e($r['date'])."</td>".($type==='dtr'?'':"<td>".e($r['student_no'].' — '.$r['last_name'].', '.$r['first_name'])."</td>")."<td>".t12($r['sch']['start_time'])." – ".t12($r['sch']['end_time'])."</td><td>".t12($r['time_in'])."</td><td>".t12($r['time_out'])."</td><td>".badge($r['st'])."</td><td>".e($r['rendered_hours']?:'—')."</td></tr>";
if(!$det)echo "<tr><td colspan=7 class=muted>No records in this period.</td></tr>";?></table><?php }?></div>
<?php if($type==='dtr')echo "<div class='sign'><div>Student Assistant Signature</div><div>Supervisor Signature</div></div>";}?></div><?php endif;?>
<?php foot();
