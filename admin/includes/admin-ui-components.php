<?php
/**
 * Shared Admin UI Components for Official Birth & Death Certificate System
 */

include_once(__DIR__ . '/../../includes/gov-ui-components.php');

function renderAdminHeader($activePage, $dbh) {
    if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
        header('location:logout.php');
        exit;
    }
    
    // Fetch Admin Details
    $aid = $_SESSION['OBCMSaid'];
    $sql = "SELECT AdminName, Email, UserName FROM tbladmin WHERE ID = :aid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':aid', $aid, PDO::PARAM_STR);
    $query->execute();
    $adminRow = $query->fetch(PDO::FETCH_OBJ);
    
    $adminName = $adminRow ? $adminRow->AdminName : 'Admin';
    $adminEmail = $adminRow ? $adminRow->Email : 'admin@crsorgi.gov.in';
    
    // Get initials for avatar
    $nameParts = explode(' ', $adminName);
    $initials = '';
    if (count($nameParts) >= 2) {
        $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
    } else {
        $initials = strtoupper(substr($adminName, 0, 2));
    }
    
    renderTricolorStripe();
    renderAccessibilityToolbar('../js/accessibility.js');
    ?>
    <style>
        /* Profile Dropdown styles */
        .profile-dropdown-wrap { position: relative; display: inline-block; }
        .profile-btn { display: flex; align-items: center; gap: 10px; background: white; border: 2px solid var(--secondary-teal); border-radius: 50px; padding: 6px 16px 6px 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--primary-navy); transition: all 0.2s; }
        .profile-btn:hover { background: var(--secondary-teal); color: white; }
        .profile-btn:hover .profile-avatar-sm { background: white; color: var(--secondary-teal); }
        .profile-avatar-sm { width: 32px; height: 32px; border-radius: 50%; background: var(--secondary-teal); color: white; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; }
        .profile-dropdown { display: none; position: absolute; right: 0; top: calc(100% + 8px); background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); min-width: 220px; z-index: 999; overflow: hidden; }
        .profile-dropdown.open { display: block; animation: dropIn 0.15s ease; }
        @keyframes dropIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
        .dropdown-user-info { padding: 16px; background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal)); color: white; }
        .dropdown-user-info .uname { font-weight: 700; font-size: 15px; }
        .dropdown-user-info .uemail { font-size: 12px; opacity: 0.85; margin-top: 2px; }
        .dropdown-divider { height: 1px; background: #f0f0f0; margin: 4px 0; }
        .dropdown-item { display: flex; align-items: center; gap: 12px; padding: 11px 16px; color: var(--primary-navy); text-decoration: none; font-size: 14px; transition: background 0.15s; }
        .dropdown-item:hover { background: #f5f9ff; }
        .dropdown-item i { width: 18px; text-align: center; color: var(--secondary-teal); }
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger i { color: #dc2626; }
    </style>
    <header class="gov-header">
        <div class="container">
            <div class="header-top">
                <div class="gov-logo">
                    <img src="../img/gov_emblem.png" alt="Government Emblem" class="emblem">
                    <div class="logo-text">
                        <h1>Government of India</h1>
                        <p>Ministry of Home Affairs - Admin Panel</p>
                    </div>
                </div>
                <div class="header-actions">
                    <div class="profile-dropdown-wrap" id="adminProfileWrap">
                        <button class="profile-btn" onclick="toggleAdminDropdown()" type="button">
                            <span class="profile-avatar-sm" style="background: var(--primary-navy); color: white;"><?php echo $initials; ?></span>
                            <?php echo htmlspecialchars($adminName); ?> &#9662;
                        </button>
                        <div class="profile-dropdown" id="adminProfileDropdown">
                            <div class="dropdown-user-info" style="background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal));">
                                <div class="uname"><?php echo htmlspecialchars($adminName); ?></div>
                                <div class="uemail"><?php echo htmlspecialchars($adminEmail); ?></div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="profile.php" class="dropdown-item"><i class="fas fa-user-shield"></i> Edit Profile</a>
                            <a href="change-password.php" class="dropdown-item"><i class="fas fa-key"></i> Change Password</a>
                            <a href="logs.php" class="dropdown-item"><i class="fas fa-history"></i> System Logs</a>
                            <div class="dropdown-divider"></div>
                            <a href="logout.php" class="dropdown-item danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="<?php echo $activePage == 'dashboard' ? 'active' : ''; ?>">Dashboard</a></li>
                    <li><a href="all-birth-application.php" class="<?php echo $activePage == 'birth' ? 'active' : ''; ?>">Birth Applications</a></li>
                    <li><a href="all-death-application.php" class="<?php echo $activePage == 'death' ? 'active' : ''; ?>">Death Applications</a></li>
                    <li><a href="between-dates-report.php" class="<?php echo $activePage == 'reports' ? 'active' : ''; ?>">Reports</a></li>
                    <li><a href="logs.php" class="<?php echo $activePage == 'logs' ? 'active' : ''; ?>">System Logs</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <script>
    function toggleAdminDropdown() {
        document.getElementById('adminProfileDropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        var wrap = document.getElementById('adminProfileWrap');
        if (wrap && !wrap.contains(e.target)) {
            var dropdown = document.getElementById('adminProfileDropdown');
            if (dropdown) dropdown.classList.remove('open');
        }
    });
    </script>
    <?php
}

function renderAdminFooter() {
    renderGovFooter();
}
?>
