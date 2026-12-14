<?php // BUSINESS LOGIC LAYER
function schedule_for($aid,$date){
 return one("SELECT * FROM work_schedules WHERE assistant_id=? AND day_of_week=? AND effective_start<=? AND (effective_end IS NULL OR effective_end>=?) ORDER BY effective_start DESC LIMIT 1",[$aid,date('N',strtotime($date)),$date,$date]);
}
// Returns [status, minutes_late]. 'Pending' = not yet timed in, cutoff not reached.
function compute_status($sch,$timeIn,$date,$now=null){
 if(!$sch) return ['No Schedule',0];
 $start=strtotime("$date {$sch['start_time']}");
 if($timeIn){$t=strtotime($timeIn);
  return $t<=$start+$sch['grace_minutes']*60?['Present',0]:['Late',intdiv($t-$start,60)];}
 return ($now??time())>strtotime("$date {$sch['attendance_cutoff']}")?['Absent',0]:['Pending',0];
}
function day_rows($date,$f=[]){
 $w=["a.status='Active'"];$p=[$date];
 if(!empty($f['id'])){$w[]="a.id=?";$p[]=$f['id'];}
 if(!empty($f['name'])){$w[]="CONCAT(a.first_name,' ',a.last_name) LIKE ?";$p[]="%{$f['name']}%";}
 if(!empty($f['sid'])){$w[]="a.student_no LIKE ?";$p[]="%{$f['sid']}%";}
 if(!empty($f['dept'])){$w[]="a.department=?";$p[]=$f['dept'];}
 $rows=all("SELECT a.*,t.time_in,t.time_out,t.rendered_hours FROM student_assistants a LEFT JOIN attendance t ON t.assistant_id=a.id AND t.attendance_date=? WHERE ".implode(' AND ',$w)." ORDER BY a.last_name,a.first_name",$p);
 $out=[];
 foreach($rows as $r){$r['sch']=schedule_for($r['id'],$date);[$r['st'],$r['late']]=compute_status($r['sch'],$r['time_in'],$date);
  if(empty($f['status'])||$f['status']===$r['st'])$out[]=$r;}
 return $out;
}
function do_time_in($aid){
 $d=date('Y-m-d');$now=date('Y-m-d H:i:s');$sch=schedule_for($aid,$d);
 if(!$sch)return[false,'You have no schedule today.'];
 if(one("SELECT id FROM attendance WHERE assistant_id=? AND attendance_date=?",[$aid,$d]))return[false,'You already timed in today.'];
 if(time()>strtotime("$d {$sch['attendance_cutoff']}"))return[false,'Attendance cutoff has passed; you are marked absent.'];
 [$st,$late]=compute_status($sch,$now,$d);
 try{q("INSERT INTO attendance(assistant_id,attendance_date,time_in,status,minutes_late) VALUES(?,?,?,?,?)",[$aid,$d,$now,$st,$late]);}
 catch(PDOException $x){return[false,'Duplicate time-in blocked.'];}
 return[true,"Time In recorded at ".t12($now)." — $st."];
}
function do_time_out($aid){
 $d=date('Y-m-d');$r=one("SELECT * FROM attendance WHERE assistant_id=? AND attendance_date=?",[$aid,$d]);
 if(!$r)return[false,'You have not timed in today.'];
 if($r['time_out'])return[false,'You already timed out today.'];
 $now=date('Y-m-d H:i:s');$h=round((strtotime($now)-strtotime($r['time_in']))/3600,2);
 q("UPDATE attendance SET time_out=?,rendered_hours=? WHERE id=?",[$now,$h,$r['id']]);
 return[true,"Time Out recorded at ".t12($now).". Rendered $h hour(s)."];
}
