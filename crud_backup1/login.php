<?php
require_once 'functions.php';
if(current_user()) go('index.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    require_post_csrf();$username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
    $s=$db->prepare('SELECT id, password FROM users WHERE username=?');$s->execute([$username]);$u=$s->fetch();
    if($u && password_verify($password,$u['password'])) { session_regenerate_id(true);$_SESSION['user_id']=(int)$u['id'];go('index.php'); }
    $error='Credenziali non valide.';
}
view_header('Accedi');if($error)show_errors([$error]);
?><form method="post" class="field"><?=csrf_input()?><label>Username</label><input name="username" autocomplete="username" required><label>Password</label><input type="password" name="password" autocomplete="current-password" required><div class="actions"><button>Accedi</button> <a href="register.php">Crea un account</a></div></form><?php view_footer() ?>
