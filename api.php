<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');

function cfg(): array {
    static $c;
    if ($c === null) {
        $file = __DIR__ . '/config.php';
        if (!file_exists($file)) {
            http_response_code(500);
            echo json_encode(['ok'=>false,'error'=>'Server is not configured.']);
            exit;
        }
        $c = require $file;
    }
    return $c;
}
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $c = cfg();
        $pdo = new PDO(
            "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
            $c['db_user'], $c['db_pass'],
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}
function input(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $_POST;
}
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function require_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(403); echo json_encode(['ok'=>false,'error'=>'Invalid security token.']); exit;
    }
}
$action = $_GET['action'] ?? '';

if ($action === 'csrf') {
    echo json_encode(['ok'=>true,'csrf'=>csrf()]); exit;
}

if ($action === 'login') {
    require_csrf();
    $d=input(); $id=trim((string)($d['employee_id']??'')); $pass=(string)($d['password']??'');
    if ($id==='' || $pass==='') { http_response_code(422); echo json_encode(['ok'=>false,'error'=>'Employee ID and password are required.']); exit; }
    $st=db()->prepare("SELECT id,employee_id,name,password_hash,role FROM employees WHERE employee_id=? AND active=1 LIMIT 1");
    $st->execute([$id]); $u=$st->fetch();
    if (!$u || !password_verify($pass,$u['password_hash'])) { http_response_code(401); echo json_encode(['ok'=>false,'error'=>'Invalid login details.']); exit; }
    session_regenerate_id(true);
    $_SESSION['employee']=['id'=>$u['id'],'employee_id'=>$u['employee_id'],'name'=>$u['name'],'role'=>$u['role']];
    echo json_encode(['ok'=>true,'employee'=>$_SESSION['employee']]); exit;
}

if ($action === 'logout') {
    require_csrf(); $_SESSION=[]; session_destroy(); echo json_encode(['ok'=>true]); exit;
}

if ($action === 'me') {
    echo json_encode(['ok'=>true,'employee'=>$_SESSION['employee']??null]); exit;
}

if ($action === 'verify_certificate') {
    require_csrf();
    $no=trim((string)(input()['certificate_no']??''));
    if ($no==='') { http_response_code(422); echo json_encode(['ok'=>false,'error'=>'Certificate number required.']); exit; }
    $st=db()->prepare("SELECT certificate_no,student_name,course,issue_date,status FROM certificates WHERE certificate_no=? LIMIT 1");
    $st->execute([$no]); $c=$st->fetch();
    echo json_encode(['ok'=>true,'found'=>(bool)$c,'certificate'=>$c]); exit;
}

if ($action === 'enquiry') {
    require_csrf(); $d=input();
    $name=trim((string)($d['name']??'')); $phone=trim((string)($d['phone']??''));
    if ($name==='' || $phone==='') { http_response_code(422); echo json_encode(['ok'=>false,'error'=>'Name and mobile are required.']); exit; }
    $st=db()->prepare("INSERT INTO enquiries(name,phone,course,message) VALUES(?,?,?,?)");
    $st->execute([$name,$phone,trim((string)($d['course']??'')),trim((string)($d['message']??''))]);
    echo json_encode(['ok'=>true,'message'=>'Enquiry saved successfully.']); exit;
}

http_response_code(404); echo json_encode(['ok'=>false,'error'=>'Unknown action.']);
