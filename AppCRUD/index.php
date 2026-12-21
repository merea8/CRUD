<?php
require_once 'functions.php';
$q=trim((string)($_GET['q']??''));
$min=trim((string)($_GET['min_salary']??''));
$max=trim((string)($_GET['max_salary']??''));
$page=max(1,(int)($_GET['page']??1)); $limit=20;
$conds=[]; $params=[];
if ($q!=='') { $conds[]='(name LIKE ? OR address LIKE ? OR employee_code LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like,$like); }
if ($min!=='' && ctype_digit($min)) { $conds[]='salary >= ?'; $params[]=(int)$min; }
if ($max!=='' && ctype_digit($max)) { $conds[]='salary <= ?'; $params[]=(int)$max; }
$where=$conds ? ' WHERE '.implode(' AND ',$conds) : '';
$s=$db->prepare('SELECT COUNT(*) FROM employees'.$where); $s->execute($params); $total=(int)$s->fetchColumn();
$pages=max(1,(int)ceil($total/$limit)); $page=min($page,$pages); $offset=($page-1)*$limit;
$s=$db->prepare('SELECT id,name,address,salary,employee_code FROM employees'.$where.' ORDER BY id DESC LIMIT ? OFFSET ?');
$i=1; foreach ($params as $p) $s->bindValue($i++,$p,is_int($p)?PDO::PARAM_INT:PDO::PARAM_STR);
$s->bindValue($i++,$limit,PDO::PARAM_INT); $s->bindValue($i,$offset,PDO::PARAM_INT); $s->execute(); $rows=$s->fetchAll();
function page_url(int $p): string { $a=$_GET; $a['page']=$p; return 'index.php?'.http_build_query($a); }
view_header('Elenco dipendenti');
if (current_user()) echo '<p><a class="btn" href="create.php">+ Aggiungi dipendente</a></p>';
else echo '<p class="muted">La consultazione è pubblica. Accedi per aggiungere, modificare o eliminare dipendenti.</p>';
?>
<form class="filter" method="get"><div><label for="q">Cerca nome, indirizzo o codice</label><input id="q" name="q" value="<?=e($q)?>"></div><div><label for="min_salary">Stipendio minimo</label><input type="number" min="0" id="min_salary" name="min_salary" value="<?=e($min)?>"></div><div><label for="max_salary">Stipendio massimo</label><input type="number" min="0" id="max_salary" name="max_salary" value="<?=e($max)?>"></div><button>Cerca</button><a href="index.php">Azzera</a></form>
<p>Trovati <strong><?= $total ?></strong> dipendenti — pagina <?= $page ?> di <?= $pages ?></p>
<div class="scroll"><table><thead><tr><th>ID</th><th>Codice</th><th>Nome</th><th>Indirizzo</th><th>Stipendio (€)</th><th>Azioni</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= e($r['employee_code']) ?></td><td><?= e($r['name']) ?></td><td><?= e($r['address']) ?></td><td><?= (int)$r['salary'] ?></td><td><a href="read.php?id=<?=(int)$r['id']?>">Dettagli</a><?php if(current_user()): ?><a href="update.php?id=<?=(int)$r['id']?>">Modifica</a><form method="post" action="delete.php" class="inline" onsubmit="return confirm('Eliminare il dipendente?')"><?= csrf_input() ?><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="danger">Elimina</button></form><?php endif ?></td></tr><?php endforeach ?>
<?php if (!$rows): ?><tr><td colspan="6">Nessun risultato.</td></tr><?php endif ?></tbody></table></div>
<div class="pager"><?php if($page>1): ?><a href="<?=e(page_url(1))?>">Prima</a><a href="<?=e(page_url($page-1))?>">← Precedente</a><?php endif ?><span>Pagina <?= $page ?>/<?= $pages ?></span><?php if($page<$pages): ?><a href="<?=e(page_url($page+1))?>">Successiva →</a><a href="<?=e(page_url($pages))?>">Ultima</a><?php endif ?></div>
<?php view_footer(); ?>
