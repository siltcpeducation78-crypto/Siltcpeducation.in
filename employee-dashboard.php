<?php
declare(strict_types=1); session_start();
if(empty($_SESSION['employee'])){header('Location: index.html');exit;}
$u=$_SESSION['employee'];
?><!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Employee Dashboard | SILTCP</title>
<style>body{font-family:Arial;background:#f4f8fd;margin:0}.bar{background:#071b35;color:#fff;padding:18px 5%;display:flex;justify-content:space-between}.box{max-width:900px;margin:30px auto;padding:28px;background:#fff;border-radius:16px}button{padding:11px 18px;background:#0754b8;color:#fff;border:0;border-radius:8px}</style></head>
<body><div class="bar"><b>SILTCP Employee Portal</b><span><?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['role'])?>)</span></div>
<div class="box"><h2>Welcome, <?=htmlspecialchars($u['name'])?></h2><p>Employee ID: <b><?=htmlspecialchars($u['employee_id'])?></b></p><p>This secure dashboard is connected to the SILTCP employee session.</p><button onclick="logout()">Logout</button></div>
<script>
async function logout(){const r=await fetch('api.php?action=csrf');const j=await r.json();await fetch('api.php?action=logout',{method:'POST',headers:{'X-CSRF-Token':j.csrf}});location.href='index.html';}
</script></body></html>
