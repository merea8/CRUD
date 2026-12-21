<?php
require_once 'functions.php';require_admin();
$s=$db->query('SELECT id,username,email,role,created_at FROM users ORDER BY id');$users=$s->fetchAll();
view_header('Gestione utenti');
echo '<p><a class="btn" href="user_create.php">+ Nuovo utente</a></p><div class="scroll"><table><tr><th>ID</th><th>Username</th><th>Email</th><th>Ruolo</th><th>Creato</th><th>Azioni</th></tr>';
foreach($users as $u){echo '<tr><td>'.(int)$u['id'].'</td><td>'.e($u['username']).'</td><td>'.e($u['email']).'</td><td>'.e($u['role']).'</td><td>'.e($u['created_at']).'</td><td><a href="user_edit.php?id='.(int)$u['id'].'">Modifica</a> ';if($u['id']!==current_user()['id'])echo '<form class="inline" method="post" action="user_delete.php" onsubmit="return confirm(\'Eliminare questo utente?\')">'.csrf_input().'<input type="hidden" name="id" value="'.(int)$u['id'].'"><button class="danger">Elimina</button></form>';echo '</td></tr>';}
echo '</table></div>';view_footer();
