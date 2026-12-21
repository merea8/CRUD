<?php
require_once 'functions.php';
require_login();
$isEdit=basename($_SERVER['SCRIPT_NAME'])==='update.php';
$id=filter_var($_GET['id']??($_POST['id']??null),FILTER_VALIDATE_INT);
$record=['name'=>'','address'=>'','salary'=>'','employee_code'=>''];
if ($isEdit) {
    if (!$id) {http_response_code(400);exit('ID non valido');}
    $s=$db->prepare('SELECT * FROM employees WHERE id=?'); $s->execute([$id]); $record=$s->fetch();
    if (!$record) {http_response_code(404);exit('Dipendente non trovato');}
}
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post_csrf();
    [$errors,$record]=validate_employee($_POST);
    if (!$errors) {
        try {
            if ($isEdit) {
                $s=$db->prepare('UPDATE employees SET name=?, address=?, salary=?, employee_code=? WHERE id=?');
                $s->execute([$record['name'],$record['address'],$record['salary'],$record['employee_code'],$id]);
            } else {
                $s=$db->prepare('INSERT INTO employees (name,address,salary,employee_code) VALUES (?,?,?,?)');
                $s->execute([$record['name'],$record['address'],$record['salary'],$record['employee_code']]);
            }
            notice('Dipendente salvato correttamente.'); go('index.php');
        } catch(PDOException $ex) {
            if ($ex->getCode()==='23000') $errors[]='Codice dipendente già utilizzato.';
            else throw $ex;
        }
    }
}
view_header($isEdit?'Modifica dipendente':'Nuovo dipendente'); show_errors($errors);
?>
<form method="post" class="field"><?=csrf_input()?><?php if($isEdit): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif ?>
<label for="name">Nome e cognome</label><input id="name" name="name" maxlength="100" required value="<?=e($record['name'])?>">
<label for="address">Indirizzo</label><input id="address" name="address" maxlength="255" required value="<?=e($record['address'])?>">
<label for="salary">Stipendio in euro</label><input id="salary" type="number" min="0" max="10000000" name="salary" required value="<?=e($record['salary'])?>">
<label for="employee_code">Codice dipendente (regex)</label><input id="employee_code" name="employee_code" required pattern="EMP-[0-9]{4}-[0-9]{6}" title="Esempio EMP-2026-001234" placeholder="EMP-2026-001234" value="<?=e($record['employee_code'])?>"><p class="small muted">Formato obbligatorio: EMP-AAAA-NNNNNN (4 cifre anno e 6 cifre identificative).</p>
<div class="actions"><button>Salva</button> <a href="index.php">Annulla</a></div></form>
<?php view_footer() ?>
