<?php
require_once 'functions.php';
require_login(); require_post_csrf();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
if (!$id) {http_response_code(400);exit('ID non valido');}
$s=$db->prepare('DELETE FROM employees WHERE id=?');$s->execute([$id]);
notice('Dipendente eliminato.');go('index.php');
