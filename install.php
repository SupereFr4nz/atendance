<?php // Run once: http://localhost/saams/install.php  (add ?reset=1 to wipe and reinstall)
date_default_timezone_set('Asia/Manila');
$pdo=new PDO('mysql:host=localhost;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
if(isset($_GET['reset']))$pdo->exec("DROP DATABASE IF EXISTS saams");
$pdo->exec(file_get_contents(__DIR__.'/database/schema.sql'));$pdo->exec("USE saams");
if($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn())exit("Already installed. Use install.php?reset=1 to reinstall (deletes all data). <a href='login.php'>Login</a>");
$ins=fn($sql,$p)=>$pdo->prepare($sql)->execute($p);
$ins("INSERT INTO users(username,password_hash,role) VALUES(?,?,'admin')",['admin',password_hash('admin123',PASSWORD_DEFAULT)]);
$S=[['2023-0001','Maria','Santos','BS Information Technology',3,'College of Computing','08:00','12:00'],['2023-0002','John','Reyes','BS Accountancy',2,'College of Business','13:00','17:00'],
['2022-0103','Angela','Cruz','BS Education',4,'College of Education','08:00','12:00'],['2024-0045','Mark','Villanueva','BS Computer Science',1,'College of Computing','09:00','13:00'],
['2023-0210','Grace','Domingo','BS Nursing',3,'College of Health','13:00','17:00'],['2022-0087','Paolo','Garcia','BS Civil Engineering',4,'College of Engineering','08:00','12:00'],
['2024-0111','Bianca','Lopez','BS Business Admin',1,'College of Business','10:00','14:00'],['2023-0155','Kevin','Mendoza','BS Information Systems',2,'College of Computing','13:00','17:00']];
foreach($S as $i=>[$no,$fn,$ln,$c,$y,$dp,$st,$en]){
 $ins("INSERT INTO users(username,password_hash,role) VALUES(?,?,'student')",[$no,password_hash('student123',PASSWORD_DEFAULT)]);$uid=$pdo->lastInsertId();
 $ins("INSERT INTO student_assistants(user_id,student_no,first_name,last_name,email,phone,course,year_level,department) VALUES(?,?,?,?,?,?,?,?,?)",[$uid,$no,$fn,$ln,strtolower("$fn.$ln@university.edu"),'0917'.rand(1000000,9999999),$c,$y,$dp]);$aid=$pdo->lastInsertId();
 $cut=date('H:i',strtotime($st)+3600);$days=$i%2?[2,4,5,1,3]:[1,2,3,4,5];
 foreach($days as $d)$ins("INSERT INTO work_schedules(assistant_id,day_of_week,start_time,end_time,grace_minutes,attendance_cutoff,effective_start) VALUES(?,?,?,?,?,?,?)",[$aid,$d,$st,$en,15,$cut,date('Y-m-d',strtotime('-30 days'))]);
 for($k=14;$k>=1;$k--){$dt=strtotime("-$k day");if(date('N',$dt)>5)continue;$r=rand(1,100);if($r>92)continue; // ~8% absent
  $late=$r>78;$off=$late?rand(16,40):rand(-8,14);$tin=strtotime(date('Y-m-d',$dt)." $st")+$off*60;$tout=strtotime(date('Y-m-d',$dt)." $en")+rand(0,10)*60;
  $ins("INSERT INTO attendance(assistant_id,attendance_date,time_in,time_out,status,minutes_late,rendered_hours) VALUES(?,?,?,?,?,?,?)",[$aid,date('Y-m-d',$dt),date('Y-m-d H:i:s',$tin),date('Y-m-d H:i:s',$tout),$late?'Late':'Present',$late?$off:0,round(($tout-$tin)/3600,2)]);}}
echo "<h2>SAAMS installed.</h2><p>Admin: <b>admin / admin123</b><br>Students: Student ID / <b>student123</b> (e.g. 2023-0001)</p><a href='login.php'>Go to login</a>";
