<?php // PRESENTATION: shared layout
function head($title){
 $r=$_SESSION['role'];$cur=basename($_SERVER['PHP_SELF']);
 $nav=$r==='admin'?[['dashboard.php','fa-gauge','Dashboard'],['students.php','fa-users','Student Assistants'],['schedules.php','fa-calendar-days','Schedules'],['attendance.php','fa-clipboard-check','Attendance'],['reports.php','fa-file-lines','Reports']]:[['dtr.php','fa-clock','My DTR']];
 echo "<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>".e($title)." | SAAMS</title>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css'><link rel='stylesheet' href='assets/style.css'></head><body>
<aside id='side'><div class='brand'><i class='fa-solid fa-graduation-cap'></i> SAAMS</div><nav>";
 foreach($nav as [$u,$i,$l])echo "<a href='$u'".($cur===$u?" class='on'":'')."><i class='fa-solid $i'></i> $l</a>";
 echo "</nav><a class='out' href='logout.php'><i class='fa-solid fa-right-from-bracket'></i> Logout</a></aside>
<main><header><button class='menu' onclick=\"document.getElementById('side').classList.toggle('open')\"><i class='fa-solid fa-bars'></i></button><h1>".e($title)."</h1><span class='who'>".e($_SESSION['name'])." (".e($_SESSION['role']).")</span></header><section>";
 if($f=flash())echo "<div class='alert'>".e($f)."</div>";
}
function foot(){echo "</section></main></body></html>";}
