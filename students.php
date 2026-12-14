<?php require 'config.php'; require_role('admin'); require 'layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$a=$_POST['action']??'';
 if($a==='toggle'){q("UPDATE student_assistants SET status=IF(status='Active','Inactive','Active') WHERE id=?",[(int)$_POST['id']]);flash('Account status updated.');}
 if($a==='save'){$d=array_map('trim',$_POST);$id=(int)$d['id'];$err=[];
  if(!preg_match('/^[A-Za-z0-9-]{4,20}$/',$d['student_no']))$err[]='Invalid Student ID (4-20 letters/numbers).';
  if($d['first_name']===''||$d['last_name']===''||$d['course']===''||$d['department']==='')$err[]='Please fill in all required fields.';
  if(!filter_var($d['email'],FILTER_VALIDATE_EMAIL))$err[]='Invalid email.';
  if(!preg_match('/^[0-9+\- ]{7,20}$/',$d['phone']))$err[]='Invalid contact number.';
  if(!in_array((int)$d['year_level'],[1,2,3,4,5]))$err[]='Invalid year level.';
  if(!in_array($d['status'],['Active','Inactive']))$err[]='Invalid status.';
  if(!$err){try{
   $f=[$d['first_name'],$d['last_name'],$d['email'],$d['phone'],$d['course'],(int)$d['year_level'],$d['department'],$d['status']];
   if($id)q("UPDATE student_assistants SET first_name=?,last_name=?,email=?,phone=?,course=?,year_level=?,department=?,status=? WHERE id=?",[...$f,$id]);
   else{db()->beginTransaction();
    q("INSERT INTO users(username,password_hash,role) VALUES(?,?,'student')",[$d['student_no'],password_hash($d['student_no'],PASSWORD_DEFAULT)]);
    q("INSERT INTO student_assistants(user_id,student_no,first_name,last_name,email,phone,course,year_level,department,status) VALUES(?,?,?,?,?,?,?,?,?,?)",[db()->lastInsertId(),$d['student_no'],...$f]);
    db()->commit();}
   flash($id?'Student updated.':'Student added. Default password = Student ID.');
  }catch(PDOException $x){if(db()->inTransaction())db()->rollBack();$err[]='Student ID or email already exists.';}}
  if($err)flash(implode(' ',$err));}
 header('Location: students.php');exit;}
$qs=trim($_GET['q']??'');$dept=$_GET['dept']??'';$w=['1'];$p=[];
if($qs!==''){$w[]="(CONCAT(first_name,' ',last_name) LIKE ? OR student_no LIKE ?)";$p=["%$qs%","%$qs%"];}
if($dept!==''){$w[]="department=?";$p[]=$dept;}
$list=all("SELECT * FROM student_assistants WHERE ".implode(' AND ',$w)." ORDER BY last_name",$p);
$view=isset($_GET['view'])?one("SELECT * FROM student_assistants WHERE id=?",[(int)$_GET['view']]):null;
head('Student Assistants');?>
<?php if($view):$vs=all("SELECT * FROM work_schedules WHERE assistant_id=? ORDER BY day_of_week",[$view['id']]);$vt=one("SELECT COUNT(*) n,COALESCE(SUM(rendered_hours),0) h FROM attendance WHERE assistant_id=?",[$view['id']]);?>
<div class="card"><h3><i class="fa-solid fa-id-card"></i> <?=e($view['first_name'].' '.$view['last_name'])?> <?=badge($view['status']==='Active'?'Present':'Absent')?></h3>
<p>ID: <b><?=e($view['student_no'])?></b> · <?=e($view['email'])?> · <?=e($view['phone'])?><br><?=e($view['course'])?> — Year <?=e($view['year_level'])?> · <?=e($view['department'])?><br>Attendance records: <b><?=$vt['n']?></b> · Total hours: <b><?=$vt['h']?></b> · Schedule rows: <b><?=count($vs)?></b></p>
<a class="btn sm" href="reports.php?type=dtr&student=<?=$view['id']?>&from=<?=date('Y-m-01')?>&to=<?=date('Y-m-d')?>">View DTR</a> <a class="btn sm ghost" href="students.php">Close</a></div><?php endif;?>
<div class="bar"><form class="filters"><input name="q" placeholder="Search name or student ID" value="<?=e($qs)?>"><select name="dept"><option value="">All departments</option>
<?php foreach(departments() as $x)echo "<option".($x===$dept?' selected':'').">".e($x)."</option>";?></select><button class="btn">Search</button></form>
<button class="btn" onclick="openF()"><i class="fa-solid fa-plus"></i> Add Student Assistant</button></div>
<div class="card tw"><table><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Course / Year</th><th>Department</th><th>Status</th><th>Actions</th></tr>
<?php foreach($list as $s)echo "<tr><td>".e($s['student_no'])."</td><td>".e($s['last_name'].', '.$s['first_name'])."</td><td>".e($s['email'])."</td><td>".e($s['phone'])."</td><td>".e($s['course'].' - '.$s['year_level'])."</td><td>".e($s['department'])."</td><td>".badge($s['status']==='Active'?'Present':'Absent')."</td><td class='act'>
<a class='btn sm ghost' href='?view={$s['id']}'>View</a><button class='btn sm ghost' data-s='".e(json_encode($s))."' onclick='openF(JSON.parse(this.dataset.s))'>Edit</button>
<form method='post'><input type='hidden' name='csrf' value='".csrf()."'><input type='hidden' name='action' value='toggle'><input type='hidden' name='id' value='{$s['id']}'><button class='btn sm ".($s['status']==='Active'?'danger':'')."'>".($s['status']==='Active'?'Deactivate':'Activate')."</button></form></td></tr>";
if(!$list)echo "<tr><td colspan=8 class=muted>No student assistants found.</td></tr>";?></table></div>
<dialog id="dlg"><form method="post" class="form"><h3 id="ttl">Add Student Assistant</h3>
<input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="0">
<div class="two"><label>Student ID<input name="student_no" required></label><label>Email<input type="email" name="email" required></label>
<label>First Name<input name="first_name" required></label><label>Last Name<input name="last_name" required></label>
<label>Contact Number<input name="phone" required></label><label>Course<input name="course" required></label>
<label>Year Level<select name="year_level"><?php for($i=1;$i<=5;$i++)echo "<option>$i</option>";?></select></label><label>Department<input name="department" required></label>
<label>Account Status<select name="status"><option>Active</option><option>Inactive</option></select></label></div>
<div class="end"><button type="button" class="btn ghost" onclick="dlg.close()">Cancel</button><button class="btn">Save</button></div></form></dialog>
<script>const f=dlg.querySelector('form');function openF(s){f.reset();f.id.value=s?s.id:0;ttl.textContent=s?'Edit Student Assistant':'Add Student Assistant';
f.student_no.readOnly=!!s;if(s)for(const k of['student_no','email','first_name','last_name','phone','course','year_level','department','status'])f[k].value=s[k];dlg.showModal();}</script>
<?php foot();
