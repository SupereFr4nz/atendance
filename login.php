<?php require 'config.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=one("SELECT * FROM users WHERE username=?",[trim($_POST['username']??'')]);
 if($u&&password_verify($_POST['password']??'',$u['password_hash'])){
  $a=$u['role']==='student'?one("SELECT * FROM student_assistants WHERE user_id=?",[$u['id']]):null;
  if($u['role']==='student'&&(!$a||$a['status']!=='Active'))$err='Your account is deactivated.';
  else{session_regenerate_id(true);$_SESSION=['uid'=>$u['id'],'role'=>$u['role'],'aid'=>$a['id']??null,'name'=>$a?$a['first_name'].' '.$a['last_name']:'Administrator'];header('Location: index.php');exit;}
 } else $err='Invalid username or password.';
}?><!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | SAAMS</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"><link rel="stylesheet" href="assets/style.css"></head>
<body class="login"><form method="post" class="card loginbox"><div class="brand dark"><i class="fa-solid fa-graduation-cap"></i> SAAMS</div>
<p class="muted">Student Assistant Attendance Monitoring System</p>
<?php if($err)echo "<div class='alert err'>".e($err)."</div>";?>
<label>Username / Student ID<input name="username" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<button class="btn">Sign In</button></form></body></html>
