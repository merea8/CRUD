<?php
require_once 'functions.php';$actor=require_login();
$id=filter_var($_GET['id']??($_POST['id']??null),FILTER_VALIDATE_INT);
if(!$id || ($actor['role']!=='admin' && $id!==(int)$actor['id'])){http_response_code(403);exit('Non autorizzato.');}
$s=$db->prepare('SELECT id,username,email,role FROM users WHERE id=?');$s->execute([$id]);$u=$s->fetch();
if(!$u){http_response_code(404);exit('Utente non trovato.');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    require_post_csrf();$username=trim((string)($_POST['username']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
    $role=$actor['role']==='admin' && $id!==(int)$actor['id'] ? (string)($_POST['role']??$u['role']):$u['role'];
    if(!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,29}$/D',$username))$errors[]='Username non valido.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>255)$errors[]='Email non valida.';
    if($password!=='' && strlen($password)<10)$errors[]='Nuova password: almeno 10 caratteri.';
    if(!in_array($role,['user','admin'],true))$errors[]='Ruolo non valido.';
    $u['username']=$username;$u['email']=$email;$u['role']=$role;
    if(!$errors){try{if($password===''){$s=$db->prepare('UPDATE users SET username=?,email=?,role=? WHERE id=?');$s->execute([$username,$email,$role,$id]);}else{$s=$db->prepare('UPDATE users SET username=?,email=?,role=?,password=? WHERE id=?');$s->execute([$username,$email,$role,password_hash($password,PASSWORD_DEFAULT),$id]);}notice('Utente aggiornato.');go($actor['role']==='admin'?'users.php':'index.php');}catch(PDOException $ex){if($ex->getCode()==='23000')$errors[]='Username o email già presenti.';else throw $ex;}}
}
view_header('Modifica utente');show_errors($errors);
?><form method="post" class="field"><?=csrf_input()?><input type="hidden" name="id" value="<?= (int)$id ?>"><label>Username</label><input name="username" required value="<?=e($u['username'])?>"><label>Email</label><input type="email" name="email" required value="<?=e($u['email'])?>"><label>Nuova password (vuoto = invariata)</label><input type="password" name="password" minlength="10"><?php if($actor['role']==='admin' && $id!==(int)$actor['id']): ?><label>Ruolo</label><select name="role"><option value="user" <?=$u['role']==='user'?'selected':''?>>Utente</option><option value="admin" <?=$u['role']==='admin'?'selected':''?>>Amministratore</option></select><?php endif ?><div class="actions"><button>Salva</button></div></form><?php view_footer() ?>
