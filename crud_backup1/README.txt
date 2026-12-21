EMPLOYEE MANAGER - GUIDA RAPIDA

REQUISITI: XAMPP con Apache, MySQL, PHP 7.4+ e PDO MySQL.

1. BACKUP: esporta il database demo da phpMyAdmin e copia la vecchia cartella crud.
2. Apri C:\xampp\htdocs\crud e copia qui tutti i file PHP + style.css dello ZIP (non sovrascrivere il backup).
3. Avvia Apache e MySQL da XAMPP.
4. Apri http://localhost/phpmyadmin, scegli il database demo, scheda SQL, incolla migration.sql e premi Esegui.
   IMPORTANTE: migration.sql va eseguito UNA SOLA VOLTA. Se il campo employee_code esiste già, NON rieseguirlo.
   Se non esiste la tabella employees, creala prima come nel tutorial di TutorialRepublic.
5. Apri http://localhost/crud/register.php e registra il tuo utente.
6. In phpMyAdmin, nel database demo, scheda SQL, esegui:
   UPDATE users SET role='admin' WHERE username='TUO_USERNAME';
   Sostituisci TUO_USERNAME col nome scelto. L'operazione va fatta manualmente solo la prima volta.
7. Fai login su http://localhost/crud/login.php.
8. Per generare dati fino a raggiungere almeno 1000 dipendenti, apri Prompt dei comandi e usa:
   cd /d C:\xampp\htdocs\crud
   C:\xampp\php\php.exe seed.php
   Se hai già 1000 dipendenti, non inserisce nulla.
9. Verifica: CRUD dipendenti, CRUD utenti (admin), password hash, login, regex, ricerca e paginazione.
10. PUBBLICAZIONE: esporta il DB demo da phpMyAdmin locale, importalo nel database MySQL dell'hosting, carica i PHP e il CSS e aggiorna le credenziali DB_* in config.php.
    Non caricare seed.php, migration.sql, README.txt o backup sul sito pubblico.
    Non usare l'utente root e password vuota online. Abilita HTTPS.

NOTA: la registrazione pubblica crea solo utenti normali. L'amministratore è creato manualmente nel punto 6.
NOTA: l'accesso admin è richiesto per creare, modificare o eliminare utenti altrui; il singolo utente può modificare il proprio profilo.
NOTA: prima dell'uso su Internet occorre valutare protezione anti brute-force, policy cookie/sessione HTTPS e disabilitazione degli errori dettagliati di PHP.
