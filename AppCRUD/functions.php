<?php
require_once __DIR__ . '/config.php';
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function go(string $path): void { header('Location: '.$path); exit; }
function current_user(): ?array {
    global $db;
    if (empty($_SESSION['user_id'])) return null;
    $s = $db->prepare('SELECT id, username, email, role FROM users WHERE id = ?');
    $s->execute([(int)$_SESSION['user_id']]);
    $user = $s->fetch();
    if (!$user) unset($_SESSION['user_id']);
    return $user ?: null;
}
function require_login(): array { $u=current_user(); if (!$u) go('login.php'); return $u; }
function require_admin(): array { $u=require_login(); if ($u['role'] !== 'admin') { http_response_code(403); exit('Accesso riservato agli amministratori.'); } return $u; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_input(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function require_post_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Richiesta non valida (CSRF).');
    }
}
function notice(string $msg): void { $_SESSION['notice']=$msg; }
function validate_employee(array $src): array {
    $name=trim((string)($src['name']??'')); $address=trim((string)($src['address']??''));
    $salary=filter_var($src['salary']??null,FILTER_VALIDATE_INT);
    $code=strtoupper(trim((string)($src['employee_code']??'')));
    $errors=[];
    if ($name==='' || mb_strlen($name)>100) $errors[]='Nome obbligatorio (massimo 100 caratteri).';
    if ($address==='' || mb_strlen($address)>255) $errors[]='Indirizzo obbligatorio (massimo 255 caratteri).';
    if ($salary===false || $salary<0 || $salary>10000000) $errors[]='Stipendio: numero intero tra 0 e 10000000.';
    if (!preg_match('/^EMP-[0-9]{4}-[0-9]{6}$/D',$code)) $errors[]='Codice non valido: esempio EMP-2026-001234.';
    return [$errors,['name'=>$name,'address'=>$address,'salary'=>$salary,'employee_code'=>$code]];
}
function view_header(string $title): void {
    $u=current_user();
    echo '<!doctype html><html lang="it"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).' — Employee Manager</title><link rel="stylesheet" href="style.css"></head><body><header><nav><a class="brand" href="index.php">Employee Manager</a><a href="index.php">Dipendenti</a>';
    if ($u) {
        if ($u['role']==='admin') echo '<a href="users.php">Utenti</a><a href="user_create.php">Nuovo utente</a>';
        echo '<a href="user_edit.php?id='.(int)$u['id'].'">Profilo: '.e($u['username']).'</a><form method="post" action="logout.php" class="inline">'.csrf_input().'<button class="link">Esci</button></form>';
    } else echo '<a href="login.php">Accedi</a><a href="register.php">Registrati</a>';
    echo '</nav></header><main><h1>'.e($title).'</h1>';
    if (!empty($_SESSION['notice'])) { echo '<div class="notice">'.e($_SESSION['notice']).'</div>'; unset($_SESSION['notice']); }
}
function view_footer(): void { echo '</main></body></html>'; }
function show_errors(array $errors): void { if ($errors) {echo '<div class="error"><ul>'; foreach($errors as $error) echo '<li>'.e($error).'</li>'; echo '</ul></div>'; } }
