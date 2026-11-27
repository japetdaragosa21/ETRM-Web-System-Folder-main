<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config/db.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function current_user_id(): int { return (int)($_SESSION['user_id'] ?? 0); }
function current_role(): string { return strtolower((string)($_SESSION['role'] ?? '')); }
function is_staff_manager(): bool { return in_array(current_role(), ['admin','manager'], true); }
function require_login(): void {
    if (current_user_id() < 1) { header('Location: login.php'); exit; }
}
function require_manager(): void {
    require_login();
    if (!is_staff_manager()) { http_response_code(403); exit('Access denied. Admin or Manager role required.'); }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message, 'type'=>$type]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sent = $_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
            http_response_code(419); exit('Invalid form token. Refresh the page and try again.');
        }
    }
}
function post(string $key, string $default=''): string { return trim((string)($_POST[$key] ?? $default)); }
function layout_start(string $title, string $active=''): void {
    require_login();
    $name = $_SESSION['full_name'] ?? 'User';
    $role = ucfirst(current_role());
    $flash = take_flash();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>'.e($title).' | ETRM Platform</title><style>
    *{box-sizing:border-box}body{margin:0;background:#0d1629;color:#eaf2ff;font:14px Arial,sans-serif}
    .top{height:66px;background:#101a30;border-bottom:1px solid #24334d;display:flex;align-items:center;justify-content:space-between;padding:0 24px;position:sticky;top:0;z-index:5}
    .brand{font-size:19px;font-weight:700}.brand small{display:block;color:#38bdf8;font-size:11px;font-weight:400}
    .user{color:#b9c9e3}.wrap{display:flex;min-height:calc(100vh - 66px)}
    aside{width:250px;background:#050b1b;border-right:1px solid #24334d;padding:22px 14px;flex-shrink:0}
    .navlabel{color:#7186a8;font-size:11px;letter-spacing:1px;margin:12px 10px}
    aside a{display:block;padding:12px 14px;color:#cbd8ec;text-decoration:none;border-radius:9px;margin:4px 0}
    aside a:hover,aside a.active{background:#082746;color:#38bdf8}
    main{padding:28px;width:100%;min-width:0}.pagehead{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
    h1{font-size:25px;margin:0 0 6px}.muted{color:#8fa6c8}.card{background:#111c32;border:1px solid #24334d;border-radius:14px;padding:20px;margin-bottom:18px}
    .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:18px}
    .stat{background:#111c32;border:1px solid #24334d;border-radius:13px;padding:20px}.stat strong{font-size:28px;display:block;margin-top:12px}
    table{width:100%;border-collapse:collapse;min-width:650px}th,td{text-align:left;padding:13px 12px;border-bottom:1px solid #24334d;vertical-align:top}th{font-size:11px;color:#91a8cc;text-transform:uppercase}
    .tablewrap{overflow-x:auto}input,textarea,select{width:100%;padding:11px;background:#080f20;border:1px solid #344663;border-radius:8px;color:#edf5ff;margin:6px 0 14px}
    textarea{min-height:90px;resize:vertical}label{color:#b9c9e3;font-size:13px}.btn{display:inline-block;border:0;border-radius:8px;padding:10px 15px;background:#0795d1;color:white;text-decoration:none;cursor:pointer;font-weight:600}
    .btn.secondary{background:#253650}.btn.danger{background:#b93655}.btn.small{padding:7px 10px;font-size:12px}
    .inline{display:inline-block;margin:2px}.alert{padding:12px 15px;border-radius:9px;margin-bottom:16px;background:#123d31;color:#9cf2ce}.alert.error{background:#482033;color:#ffc0ce}
    .badge{padding:5px 9px;border-radius:20px;background:#203653;color:#b9dcff;font-size:12px}
    .grid2{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px}.formgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px}
    .loginbox{max-width:430px;margin:8vh auto;padding:30px;background:#111c32;border:1px solid #24334d;border-radius:16px}
    @media(max-width:760px){.wrap{display:block}aside{width:100%;display:flex;overflow:auto;padding:8px}aside .navlabel{display:none}aside a{white-space:nowrap}.top{padding:0 14px}main{padding:16px}}
    </style></head><body>';
    echo '<header class="top"><div class="brand"><small>database: etrm_db</small>ETRM Platform</div><div class="user">'.e($name).' · '.$role.' &nbsp; <a style="color:#38bdf8" href="logout.php">Logout</a></div></header>';
    echo '<div class="wrap"><aside><div class="navlabel">NAVIGATION</div>';
    $links = ['dashboard.php'=>'Dashboard','resources.php'=>'Resources','resource_requests.php'=>'Resource Requests','tasks.php'=>'Tasks','task_applications.php'=>'Task Applications','task_updates.php'=>'Task Updates'];
    foreach ($links as $url=>$label) echo '<a class="'.($active===$url?'active':'').'" href="'.$url.'">'.e($label).'</a>';
    echo '</aside><main>';
    echo '<div class="pagehead"><div><h1>'.e($title).'</h1><div class="muted">Employee Task & Resource Management</div></div></div>';
    if ($flash) echo '<div class="alert '.($flash['type']==='error'?'error':'').'">'.e($flash['message']).'</div>';
}
function layout_end(): void { echo '</main></div></body></html>'; }
