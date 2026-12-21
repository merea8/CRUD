<?php
require_once 'functions.php';$actor=require_admin();require_post_csrf();
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
if(!$id || $id===(int)$actor['id']) {http_response_code(400);exit('Impossibile eliminare questo account.');}
$s=$db->prepare('DELETE FROM users WHERE id=?');$s->execute([$id]);notice('Utente eliminato.');go('users.php');
