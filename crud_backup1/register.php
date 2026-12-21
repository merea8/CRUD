<?php
require_once 'functions.php';
if(current_user()) go('index.php');
$errors=[];$username='';$email='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    require_post_csrf();$username=trim((string)($_POST['username']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
    if(!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,29}$/D',$username)) $errors[]='Username: 3-30 caratteri, inizia con una lettera, solo lettere/numeri/underscore.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>255) $errors[]='Email non valida.';
    if(strlen($password)<10) $errors[]='Password di almeno 10 caratteri.';
    if($password!==($_POST['confirm']??'')) $errors[]='Le password non coincidono.';
    if(!$errors) {
        try {$s=$db->prepare('INSERT INTO users (username,email,password,role) VALUES (?,?,?,\'user\')');$s->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT)]);notice('Registrazione completata. Effettua il login.');go('login.php');}
        catch(PDOException $ex){if($ex->getCode()==='23000')$errors[]='Username o email già in uso.';else throw $ex;}
    }
}
view_header('Registrazione');show_errors($errors);
?><form method="post" class="field"><?=csrf_input()?><label>Username</label><input name="username" minlength="3" maxlength="30" required value="<?=e($username)?>"><label>Email</label><input type="email" name="email" required value="<?=e($email)?>"><label>Password (minimo 10 caratteri)</label><input type="password" name="password" minlength="10" required><label>Conferma password</label><input type="password" name="confirm" required><div class="actions"><button>Registrati</button></div></form><?php view_footer() ?>
