<?php
// SOLO DA TERMINALE: evita che questo script sia eseguibile via browser.
if(PHP_SAPI!=='cli') {http_response_code(403);exit('Usare solo da riga di comando.');}
require_once __DIR__.'/config.php';
$target=1000;$count=(int)$db->query('SELECT COUNT(*) FROM employees')->fetchColumn();
$names=['Mario Rossi','Anna Bianchi','Luca Verdi','Giulia Ferrari','Marco Conti','Sara Romano','Paolo Ricci','Elena Marino','Davide Costa','Francesca Galli','Andrea Fontana','Marta Riva'];
$streets=['Via Roma','Via Milano','Via Bergamo','Via Mazzini','Via Garibaldi','Via Dante','Via Manzoni','Via Verdi'];
$insert=$db->prepare('INSERT IGNORE INTO employees (name,address,salary,employee_code) VALUES (?,?,?,?)');
$tries=0;
while($count<$target && $tries<100000){
    $tries++; $code='EMP-2026-'.str_pad((string)random_int(1,999999),6,'0',STR_PAD_LEFT);
    $insert->execute([$names[array_rand($names)],$streets[array_rand($streets)].' '.random_int(1,240),random_int(1100,4500),$code]);
    $count+=$insert->rowCount();
}
echo "Dipendenti totali: $count\n";
if($count<$target) exit(1);
