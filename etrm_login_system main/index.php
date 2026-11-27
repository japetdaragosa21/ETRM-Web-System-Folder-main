<?php
session_start();
if(isset($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error=$_SESSION['login_error']??''; unset($_SESSION['login_error']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ETRM Platform | Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="glow g1"></div><div class="glow g2"></div><main class="layout">
<section class="intro"><div class="brand"><b class="logo">E</b><div><strong>ETRM <i>PLATFORM</i></strong><small>EMPLOYEE TASK & RESOURCE MANAGEMENT</small></div></div>
<div class="hero"><span class="eyebrow">● WORK SMARTER. ACHIEVE MORE.</span><h1>Everything your team needs.<br><em>One connected workspace.</em></h1><p>Manage tasks, coordinate resources, and keep your team moving forward with one organized platform.</p></div>
<div class="preview"><div class="preview-head"><span>TEAM OVERVIEW</span><span class="live">● LIVE WORKSPACE</span></div><div class="stats"><div><small>Tasks managed</small><b>128</b><hr class="blue"></div><div><small>Team members</small><b>24</b><hr class="purple"></div><div><small>Resources</small><b>86%</b><hr class="green"></div></div><div class="foot">● ● ● &nbsp; Working together, in real time</div></div><small class="copy">© <?=date('Y')?> ETRM Platform. All rights reserved.</small></section>
<section class="form-side"><div class="card"><div class="mobile-brand"><b class="logo">E</b><strong>ETRM PLATFORM</strong></div><span class="eyebrow">WELCOME BACK</span><h2>Sign in to your account</h2><p class="sub">Enter your details and choose your account role.</p>
<?php if($error):?><div class="alert"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif;?>
<form action="login.php" method="post">
<label for="role">Choose role</label>

<div class="field">
    <span>◇</span>

    <select id="role" name="role" required>
        <option value="" disabled selected>Select your role</option>
        <option value="admin">System Administrator</option>
        <option value="manager">Task Manager</option>
        <option value="employee">Employee User</option>
    </select>
</div>
<label for="identity">Email or username</label><div class="field"><span>＠</span><input id="identity" name="identity" placeholder="Enter your email or username" required autocomplete="username"></div>
<label for="password">Password</label><div class="field"><span>⌑</span><input id="password" name="password" type="password" placeholder="Enter your password" required autocomplete="current-password"><button type="button" id="toggle">Show</button></div>
<div class="options"><label class="remember"><input type="checkbox" name="remember"> Remember me</label><a href="forgot-password.php">Forgot password?</a></div>
<button class="submit" type="submit">Sign in <b>→</b></button></form>
<div class="register">Don't have an account? <a href="register.php">Create account</a></div><div class="secure">▣ &nbsp; Secure access · Role-verified sign in</div></div></section></main>
<script src="assets/animations.js"></script></body></html>
