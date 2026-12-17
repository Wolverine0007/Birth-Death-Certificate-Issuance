<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSuid']) || empty($_SESSION['OBCMSuid'])) {
    header('location:logout.php');
    exit;
}

$uid = $_SESSION['OBCMSuid'];
$successMsg = '';
$errorMsg   = '';

if (isset($_POST['submit'])) {
    $currentpassword  = $_POST['currentpassword'];
    $newpassword      = $_POST['newpassword'];
    $confirmpassword  = $_POST['confirmpassword'];

    if ($newpassword !== $confirmpassword) {
        $errorMsg = 'New password and confirm password do not match.';
    } elseif (strlen($newpassword) < 8) {
        $errorMsg = 'New password must be at least 8 characters long.';
    } else {
        $sql   = "SELECT password_hash FROM tbl_users_enhanced WHERE id=:uid";
        $query = $dbh->prepare($sql);
        $query->execute([':uid' => $uid]);
        $result = $query->fetch(PDO::FETCH_OBJ);

        if ($result && password_verify($currentpassword, $result->password_hash)) {
            $newHash = password_hash($newpassword, PASSWORD_DEFAULT);
            $upd = $dbh->prepare("UPDATE tbl_users_enhanced SET password_hash=:pw WHERE id=:uid");
            $upd->execute([':pw' => $newHash, ':uid' => $uid]);
            $successMsg = 'Password changed successfully!';
        } else {
            $errorMsg = 'Your current password is incorrect.';
        }
    }
}

// Load user info for dropdown
$sqlU = "SELECT first_name, last_name, email FROM tbl_users_enhanced WHERE id=:uid";
$qU   = $dbh->prepare($sqlU); $qU->execute([':uid' => $uid]);
$urow = $qU->fetch(PDO::FETCH_OBJ);
$initials = strtoupper(substr($urow->first_name??'U',0,1).substr($urow->last_name??'',0,1));
$fullname = htmlspecialchars(($urow->first_name??'').' '.($urow->last_name??''));
$uemail   = htmlspecialchars($urow->email??'');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Official Birth &amp; Death Certificate Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .page-container { max-width: 520px; margin: 40px auto; padding: 0 24px 40px; }
        /* Profile Dropdown (reuse dashboard styles inline) */
        .profile-dropdown-wrap { position: relative; display: inline-block; }
        .profile-btn { display: flex; align-items: center; gap: 10px; background: white; border: 2px solid var(--secondary-teal); border-radius: 50px; padding: 6px 16px 6px 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--primary-navy); transition: all .2s; }
        .profile-btn:hover { background: var(--secondary-teal); color: white; }
        .profile-btn:hover .profile-avatar-sm { background: white; color: var(--secondary-teal); }
        .profile-avatar-sm { width: 32px; height: 32px; border-radius: 50%; background: var(--secondary-teal); color: white; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
        .profile-dropdown { display: none; position: absolute; right: 0; top: calc(100% + 8px); background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,.15); min-width: 220px; z-index: 999; overflow: hidden; }
        .profile-dropdown.open { display: block; animation: dropIn .15s ease; }
        @keyframes dropIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
        .dropdown-user-info { padding: 16px; background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal)); color: white; }
        .dropdown-user-info .uname { font-weight: 700; font-size: 15px; }
        .dropdown-user-info .uemail { font-size: 12px; opacity: .85; margin-top: 2px; }
        .dropdown-divider { height: 1px; background: #f0f0f0; margin: 4px 0; }
        .dropdown-item { display: flex; align-items: center; gap: 12px; padding: 11px 16px; color: var(--primary-navy); text-decoration: none; font-size: 14px; transition: background .15s; }
        .dropdown-item:hover { background: #f5f9ff; }
        .dropdown-item i { width: 18px; text-align: center; color: var(--secondary-teal); }
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger i { color: #dc2626; }
        /* Card */
        .pw-card { background: white; border-radius: 14px; box-shadow: 0 4px 20px rgba(0,0,0,.09); overflow: hidden; }
        .pw-card-header { background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-teal) 100%); padding: 28px 32px; color: white; }
        .pw-card-header h2 { margin: 0; font-size: 1.35rem; }
        .pw-card-header p { margin: 6px 0 0; opacity: .85; font-size: 13px; }
        .pw-card-body { padding: 32px; }
        .pw-strength { margin-top: 6px; height: 4px; border-radius: 4px; background: #e5e7eb; overflow: hidden; }
        .pw-strength-bar { height: 100%; width: 0; transition: width .3s, background .3s; border-radius: 4px; }
        .pw-strength-label { font-size: 11px; margin-top: 4px; color: #6b7280; }
        .show-pw-btn { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9ca3af; font-size: 14px; padding: 4px; }
        .input-wrap { position: relative; }
        .alert-box { border-radius: 8px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fff1f2; border: 1px solid #fecdd3; color: #dc2626; }
    </style>
</head>
<body>
    <?php include('../includes/gov-ui-components.php'); renderTricolorStripe(); renderAccessibilityToolbar('../js/accessibility.js'); ?>

    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="../img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs</p>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="profile-dropdown-wrap" id="profileWrap">
                        <button class="profile-btn" onclick="toggleDropdown()" type="button">
                            <span class="profile-avatar-sm"><?php echo $initials; ?></span>
                            <?php echo $fullname; ?> &#9662;
                        </button>
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="dropdown-user-info">
                                <div class="uname"><?php echo $fullname; ?></div>
                                <div class="uemail"><?php echo $uemail; ?></div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="profile.php" class="dropdown-item"><i class="fas fa-user-edit"></i> Edit Profile</a>
                            <a href="change-password.php" class="dropdown-item"><i class="fas fa-lock"></i> Change Password</a>
                            <a href="certificates.php" class="dropdown-item"><i class="fas fa-file-alt"></i> My Certificates</a>
                            <a href="track-application.php" class="dropdown-item"><i class="fas fa-search"></i> Track Applications</a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="birth-application.php">Apply Birth Certificate</a></li>
                    <li><a href="death-application.php">Apply Death Certificate</a></li>
                    <li><a href="track-application.php">Track Applications</a></li>
                    <li><a href="certificates.php">My Certificates</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="page-container">
        <!-- Breadcrumb -->
        <div style="margin-bottom:20px;font-size:13px;color:#6b7280;">
            <a href="dashboard.php" style="color:var(--secondary-teal);text-decoration:none;">Dashboard</a>
            &nbsp;/&nbsp; Change Password
        </div>

        <div class="pw-card">
            <div class="pw-card-header">
                <h2><i class="fas fa-shield-alt" style="margin-right:10px;opacity:.9;"></i>Change Password</h2>
                <p>Use a strong password you haven't used elsewhere.</p>
            </div>
            <div class="pw-card-body">
                <?php if ($successMsg): ?>
                <div class="alert-box alert-success"><i class="fas fa-check-circle"></i> <?php echo $successMsg; ?></div>
                <?php endif; ?>
                <?php if ($errorMsg): ?>
                <div class="alert-box alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $errorMsg; ?></div>
                <?php endif; ?>

                <form method="POST" id="pwForm">
                    <div class="form-group">
                        <label class="form-label required">Current Password</label>
                        <div class="input-wrap">
                            <input type="password" name="currentpassword" id="currentpassword" class="form-input" required placeholder="Enter your current password" style="padding-right:40px;">
                            <button type="button" class="show-pw-btn" onclick="toggleVis('currentpassword',this)"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top:18px;">
                        <label class="form-label required">New Password</label>
                        <div class="input-wrap">
                            <input type="password" name="newpassword" id="newpassword" class="form-input" required placeholder="Minimum 8 characters" oninput="checkStrength(this.value)" style="padding-right:40px;">
                            <button type="button" class="show-pw-btn" onclick="toggleVis('newpassword',this)"><i class="fas fa-eye"></i></button>
                        </div>
                        <div class="pw-strength"><div class="pw-strength-bar" id="strengthBar"></div></div>
                        <div class="pw-strength-label" id="strengthLabel">Enter a password</div>
                    </div>

                    <div class="form-group" style="margin-top:18px;">
                        <label class="form-label required">Confirm New Password</label>
                        <div class="input-wrap">
                            <input type="password" name="confirmpassword" id="confirmpassword" class="form-input" required placeholder="Re-enter new password" oninput="checkMatch()" style="padding-right:40px;">
                            <button type="button" class="show-pw-btn" onclick="toggleVis('confirmpassword',this)"><i class="fas fa-eye"></i></button>
                        </div>
                        <div id="matchMsg" style="font-size:12px;margin-top:4px;"></div>
                    </div>

                    <div style="margin-top:28px;display:flex;gap:12px;flex-wrap:wrap;">
                        <button type="submit" name="submit" class="btn btn-primary btn-large" style="flex:1;">Update Password</button>
                        <a href="dashboard.php" class="btn btn-outline btn-large" style="flex:1;text-align:center;">Cancel</a>
                    </div>
                </form>

                <div style="margin-top:24px;padding-top:20px;border-top:1px solid #f0f0f0;">
                    <p style="font-size:12px;color:#9ca3af;margin:0;"><i class="fas fa-info-circle"></i> &nbsp;Tips for a strong password: use 8+ characters, mix uppercase, lowercase, numbers and symbols.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    <script>
    function toggleDropdown() {
        document.getElementById('profileDropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        var wrap = document.getElementById('profileWrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('profileDropdown').classList.remove('open');
        }
    });

    function toggleVis(id, btn) {
        var inp = document.getElementById(id);
        var icon = btn.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            inp.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function checkStrength(val) {
        var bar = document.getElementById('strengthBar');
        var lbl = document.getElementById('strengthLabel');
        var score = 0;
        if (val.length >= 8)  score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        var configs = [
            { w:'0%',  bg:'#e5e7eb', txt:'' },
            { w:'25%', bg:'#ef4444', txt:'Weak' },
            { w:'50%', bg:'#f59e0b', txt:'Fair' },
            { w:'75%', bg:'#3b82f6', txt:'Good' },
            { w:'100%',bg:'#22c55e', txt:'Strong' },
        ];
        var c = configs[score];
        bar.style.width = c.w; bar.style.background = c.bg;
        lbl.textContent = c.txt; lbl.style.color = c.bg;
    }

    function checkMatch() {
        var np = document.getElementById('newpassword').value;
        var cp = document.getElementById('confirmpassword').value;
        var msg = document.getElementById('matchMsg');
        if (!cp) { msg.textContent = ''; return; }
        if (np === cp) {
            msg.innerHTML = '<span style="color:#16a34a;"><i class="fas fa-check"></i> Passwords match</span>';
        } else {
            msg.innerHTML = '<span style="color:#dc2626;"><i class="fas fa-times"></i> Passwords do not match</span>';
        }
    }
    </script>
</body>
</html>
