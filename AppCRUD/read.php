<?php
require_once 'functions.php';
$id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT);
if (!$id) {http_response_code(400);exit('ID non valido');}
$s=$db->prepare('SELECT * FROM employees WHERE id=?');$s->execute([$id]);$r=$s->fetch();
if (!$r) {http_response_code(404);exit('Dipendente non trovato');}
view_header('Scheda dipendente');
?><p><b>Codice:</b> <?=e($r['employee_code'])?></p><p><b>Nome:</b> <?=e($r['name'])?></p><p><b>Indirizzo:</b> <?=e($r['address'])?></p><p><b>Stipendio:</b> <?= (int)$r['salary'] ?> €</p><p><a href="index.php">← Torna all'elenco</a></p><?php view_footer() ?>
