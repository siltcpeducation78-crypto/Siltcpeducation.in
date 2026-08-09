<?php
declare(strict_types=1);
require_once __DIR__ . '/api.php';
$msg='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        $c=cfg();
        $pdo=new PDO("mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",$c['db_user'],$c['db_pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        $pdo->exec(file_get_contents(__DIR__.'/database.sql'));
        $id=trim($_POST['employee_id']??''); $name=trim($_POST['name']??''); $pass=$_POST['password']??'';
        if ($id===''||$name===''||strlen($pass)<8) throw new Exception('Enter employee ID/name and a password of at least 8 characters.');
        $st=$pdo->prepare("INSERT INTO employees(employee_id,name,password_hash,role) VALUES(?,?,?,'admin')");
        $st->execute([$id,$name,password_hash($pass,PASSWORD_DEFAULT)]);
        $msg='Setup complete. Delete setup.php now, then use Employee Login.';
    } catch(Throwable $e) { $msg='Setup error: '.htmlspecialchars($e->getMessage()); }
}
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>SILTCP Setup</title>
<style>body{font-family:Arial;background:#f4f8fd;padding:30px}.box{max-width:480px;margin:auto;background:#fff;padding:28px;border-radius:16px}input{width:100%;padding:12px;margin:8px 0 15px;box-sizing:border-box}button{padding:12px 18px;background:#0754b8;color:#fff;border:0;border-radius:8px}</style></head>
<body><div class="box"><h2>SILTCP Secure Setup</h2><p>First create the database and import database.sql, then enter the first employee account.</p>
<?php if($msg): ?><p><b><?= $msg ?></b></p><?php endif; ?>
<form method="post"><input name="employee_id" placeholder="Employee ID" required><input name="name" placeholder="Employee Name" required><input type="password" name="password" placeholder="Password (8+ characters)" required><button>Create Employee</button></form>
<p style="font-size:12px">After successful setup, delete <b>setup.php</b> from the server for security.</p></div></body></html>
