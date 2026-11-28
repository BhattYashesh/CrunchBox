<?php
require_once 'functions.php';
if (current_user()) redirect(current_user()['role']==='admin'?'admin.php':'customer.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action=$_POST['action'] ?? '';
    try {
        if ($action==='register') {
            $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??''; $role=$_POST['role']??'customer';
            if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6) throw new RuntimeException('Enter a valid name, email and password (at least 6 characters).');
            if (!in_array($role,['customer','admin'],true)) $role='customer';
            if ($role==='admin' && admin_count($pdo)>0) throw new RuntimeException('The single admin account has already been created. Please sign in as admin.');
            $check=$pdo->prepare("SELECT id FROM users WHERE email=?"); $check->execute([$email]);
            if ($check->fetch()) throw new RuntimeException('An account with this email already exists.');
            $stmt=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            session_regenerate_id(true);
            $_SESSION['user']=['id'=>(int)$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>$role];
            redirect($role==='admin'?'admin.php':'customer.php');
        }
        if ($action==='login') {
            $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
            $stmt=$pdo->prepare("SELECT * FROM users WHERE email=? AND status='active'"); $stmt->execute([$email]); $u=$stmt->fetch();
            if (!$u || !password_verify($password,$u['password'])) throw new RuntimeException('Incorrect email or password.');
            session_regenerate_id(true);
            $_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
            redirect($u['role']==='admin'?'admin.php':'customer.php');
        }
    } catch(Throwable $ex) { $error=$ex->getMessage(); }
}
$adminExists=admin_count($pdo)>0;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>CrunchBox | Welcome</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head>
<body class="auth-body"><main class="auth-wrap"><section class="auth-brand"><div class="brand-mark">C</div><p class="eyebrow">GOOD SNACKS. GREAT REWARDS.</p><h1>Welcome to<br><span>CrunchBox.</span></h1><p>Every CrunchBox purchase brings you closer to something delicious.</p><div class="snack-art">🥨 🍪 🥠</div></section>
<section class="auth-card"><div class="d-flex justify-content-between align-items-center mb-4"><div><div class="brand-name">Crunch<span>Box</span></div><small class="text-muted">Customer Loyalty Rewards</small></div><span class="pill">Member club</span></div>
<?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
<ul class="nav nav-pills auth-tabs mb-4" role="tablist"><li class="nav-item flex-fill"><button class="nav-link active w-100" data-bs-toggle="pill" data-bs-target="#register" type="button">Create account</button></li><li class="nav-item flex-fill"><button class="nav-link w-100" data-bs-toggle="pill" data-bs-target="#login" type="button">Sign in</button></li></ul>
<div class="tab-content">
<div class="tab-pane fade show active" id="register"><form method="post" class="vstack gap-3"><?=csrf_field()?><input type="hidden" name="action" value="register"><div><label class="form-label">I am joining as</label><select name="role" class="form-select" id="roleSelect"><option value="customer">Customer</option><?php if(!$adminExists): ?><option value="admin">Admin (first-time setup)</option><?php endif; ?></select></div><div><label class="form-label">Full name</label><input class="form-control" name="name" placeholder="Your name" required></div><div><label class="form-label">Email address</label><input class="form-control" type="email" name="email" placeholder="you@example.com" required></div><div><label class="form-label">Password</label><input class="form-control" type="password" name="password" placeholder="At least 6 characters" minlength="6" required></div><button class="btn btn-crunch btn-lg w-100">Create account <span>→</span></button><small class="text-muted">Only the first admin account can be created. All subsequent registrations are customer accounts.</small></form></div>
<div class="tab-pane fade" id="login"><form method="post" class="vstack gap-3"><?=csrf_field()?><input type="hidden" name="action" value="login"><div><label class="form-label">Email address</label><input class="form-control" type="email" name="email" placeholder="you@example.com" required></div><div><label class="form-label">Password</label><input class="form-control" type="password" name="password" placeholder="Your password" required></div><button class="btn btn-crunch btn-lg w-100">Sign in <span>→</span></button></form></div></div>
</section></main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
