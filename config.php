<?php
date_default_timezone_set('Asia/Manila');
session_start();
const DB_HOST='localhost', DB_NAME='saams', DB_USER='root', DB_PASS='';
require __DIR__.'/app/data.php';
require __DIR__.'/app/logic.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function require_role($r){if(empty($_SESSION['uid'])||$_SESSION['role']!==$r){header('Location: login.php');exit;}}
function csrf(){return $_SESSION['csrf']??($_SESSION['csrf']=bin2hex(random_bytes(16)));}
function check_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(400);exit('Invalid request');}}
function flash($m=null){if($m!==null){$_SESSION['flash']=$m;return '';}$f=$_SESSION['flash']??'';unset($_SESSION['flash']);return $f;}
function badge($s){$c=['Present'=>'green','Late'=>'orange','Absent'=>'red','No Schedule'=>'gray','Pending'=>'blue'][$s]??'gray';return "<span class='badge $c'>".e($s)."</span>";}
function t12($t){return $t?date('g:i A',strtotime($t)):'—';}
