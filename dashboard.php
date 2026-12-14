<?php require 'config.php'; require_role('admin'); require 'layout.php';
$today=date('Y-m-d'); $rows=day_rows($today); $c=array_count_values(array_column($rows,'st'));
$hours=one("SELECT COALESCE(SUM(rendered_hours),0) h FROM attendance")['h'];
$recent=all("SELECT t.*,a.first_name,a.last_name,a.student_no FROM attendance t JOIN student_assistants a ON a.id=t.assistant_id ORDER BY t.time_in DESC LIMIT 8");
$labels=$pr=$la=$ab=[];
for($i=6;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i day"));$k=array_count_values(array_column(day_rows($d),'st'));
 $labels[]=date('D d',strtotime($d));$pr[]=$k['Present']??0;$la[]=$k['Late']??0;$ab[]=$k['Absent']??0;}
head('Dashboard');?>
<div class="cards">
 <div class="stat"><i class="fa-solid fa-users"></i><b><?=count($rows)?></b><span>Total Student Assistants</span></div>
 <div class="stat g"><i class="fa-solid fa-circle-check"></i><b><?=$c['Present']??0?></b><span>Present Today</span></div>
 <div class="stat o"><i class="fa-solid fa-clock"></i><b><?=$c['Late']??0?></b><span>Late Today</span></div>
 <div class="stat r"><i class="fa-solid fa-circle-xmark"></i><b><?=$c['Absent']??0?></b><span>Absent Today</span></div>
 <div class="stat"><i class="fa-solid fa-hourglass-half"></i><b><?=number_format($hours,1)?></b><span>Total Working Hours</span></div>
</div>
<div class="grid2">
 <div class="card"><h3>Attendance Overview (7 days)</h3><canvas id="ch" height="150"></canvas></div>
 <div class="card"><h3>Quick Access</h3><div class="quick">
  <a class="btn" href="students.php"><i class="fa-solid fa-user-plus"></i> Add Student Assistant</a>
  <a class="btn" href="schedules.php"><i class="fa-solid fa-calendar-plus"></i> Assign Schedule</a>
  <a class="btn" href="attendance.php"><i class="fa-solid fa-clipboard-check"></i> Monitor Attendance</a>
  <a class="btn" href="reports.php"><i class="fa-solid fa-print"></i> Generate Report</a></div></div>
</div>
<div class="card"><h3>Recent Attendance Records</h3><div class="tw"><table><tr><th>Date</th><th>Student</th><th>Time In</th><th>Time Out</th><th>Status</th><th>Hours</th></tr>
<?php foreach($recent as $r)echo "<tr><td>".e($r['attendance_date'])."</td><td>".e($r['student_no'].' — '.$r['first_name'].' '.$r['last_name'])."</td><td>".t12($r['time_in'])."</td><td>".t12($r['time_out'])."</td><td>".badge($r['status'])."</td><td>".e($r['rendered_hours'])."</td></tr>";
if(!$recent)echo "<tr><td colspan=6 class=muted>No records yet.</td></tr>";?></table></div></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>new Chart(document.getElementById('ch'),{type:'bar',data:{labels:<?=json_encode($labels)?>,datasets:[
{label:'Present',data:<?=json_encode($pr)?>,backgroundColor:'#166534'},{label:'Late',data:<?=json_encode($la)?>,backgroundColor:'#ea8a0c'},{label:'Absent',data:<?=json_encode($ab)?>,backgroundColor:'#dc2626'}]},
options:{scales:{x:{stacked:true},y:{stacked:true,beginAtZero:true,ticks:{precision:0}}}}});</script>
<?php foot();
