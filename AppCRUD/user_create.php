<?php
require_once 'functions.php';require_admin();
$errors=[];$username='';$email='';$role='user';
if($_SERVER['REQUEST_METHOD']==='POST') {
    require_post_csrf();$username=trim((string)($_POST['username']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');$role=(string)($_POST['role']??'user');
    if(!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,29}$/D',$username))$errors[]='Username non valido (3-30 caratteri alfanumerici o _).';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>255)$errors[]='Email non valida.';
    if(strlen($password)<10)$errors[]='Password di almeno 10 caratteri.';
    if(!in_array($role,['user','admin'],true))$errors[]='Ruolo non valido.';
    if(!$errors){try{$s=$db->prepare('INSERT INTO users (username,email,password,role) VALUES(?,?,?,?)');$s->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]);notice('Utente creato.');go('users.php');}catch(PDOException $ex){if($ex->getCode()==='23000')$errors[]='Username o email già presente.';else throw $ex;}}
}
view_header('Nuovo utente');show_errors($errors);
?><form method="post" class="field"><?=csrf_input()?><label>Username</label><input name="username" required value="<?=e($username)?>"><label>Email</label><input type="email" name="email" required value="<?=e($email)?>"><label>Password</label><input type="password" name="password" minlength="10" required><label>Ruolo</label><select name="role"><option value="user">Utente</option><option value="admin" <?= $role==='admin'?'selected':'' ?>>Amministratore</option></select><div class="actions"><button>Crea</button></div></form><?php view_footer() ?>
