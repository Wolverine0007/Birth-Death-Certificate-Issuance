<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['OBCMSaid']) || empty($_SESSION['OBCMSaid'])) {
  header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Applications - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="../gov-styles.css" rel="stylesheet">
    <style>
        .admin-container { max-width: 1200px; margin: 0 auto; padding: 24px; }
        .search-form { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 24px; }
        .search-results { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid var(--light-gray); }
        .table th { background: var(--neutral-bg); font-weight: 600; }
        .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 500; }
        .status-pending { background: var(--warning-yellow); color: white; }
        .status-verified { background: var(--success-green); color: white; }
        .status-rejected { background: var(--error-red); color: white; }
        .action-btn { padding: 6px 12px; margin: 2px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; text-decoration: none; display: inline-block; }
        .btn-view { background: var(--secondary-teal); color: white; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: end; }
        .search-icon { width: 60px; height: 60px; background: var(--secondary-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .no-results { text-align: center; padding: 60px 24px; }
    </style>
</head>
<body>
    <!-- Header -->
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
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn btn-primary">Logout</a>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="all-birth-application.php">Birth Applications</a></li>
                    <li><a href="all-death-application.php">Death Applications</a></li>
                    <li><a href="verified-birth-application.php">Approved Birth</a></li>
                    <li><a href="rejected-birth-application.php">Rejected Birth</a></li>
                    <li><a href="searchs.php" class="active">Search</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Page Header -->
        <div style="background: white; padding: 32px; border-radius: 12px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1>Search Applications</h1>
            <p>Search for birth and death certificate applications using various criteria</p>
        </div>

        <!-- Search Form -->
        <div class="search-form">
            <div style="text-align: center; margin-bottom: 24px;">
                <div class="search-icon">
                    <i class="fas fa-search" style="font-size: 24px; color: white;"></i>
                </div>
                <h3>Advanced Search</h3>
                <p>Use the filters below to find specific applications</p>
            </div>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Application Type</label>
                        <select name="app_type" class="form-input">
                            <option value="">All Types</option>
                            <option value="birth" <?php echo (isset($_POST['app_type']) && $_POST['app_type'] == 'birth') ? 'selected' : ''; ?>>Birth Certificate</option>
                            <option value="death" <?php echo (isset($_POST['app_type']) && $_POST['app_type'] == 'death') ? 'selected' : ''; ?>>Death Certificate</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Application ID</label>
                        <input type="text" name="app_id" class="form-input" placeholder="Enter Application ID" value="<?php echo isset($_POST['app_id']) ? $_POST['app_id'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Applicant Name</label>
                        <input type="text" name="name" class="form-input" placeholder="Enter name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-input">
                            <option value="">All Status</option>
                            <option value="Pending" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Approved" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Approved') ? 'selected' : ''; ?>>Approved</option>
                            <option value="Rejected" <?php echo (isset($_POST['status']) && $_POST['status'] == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-input" value="<?php echo isset($_POST['from_date']) ? $_POST['from_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-input" value="<?php echo isset($_POST['to_date']) ? $_POST['to_date'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <button type="submit" name="search" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search Applications
                        </button>
                        <a href="searchs.php" class="btn btn-outline">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <?php if(isset($_POST['search'])) {
            $app_type = $_POST['app_type'];
            $app_id = $_POST['app_id'];
            $name = $_POST['name'];
            $status = $_POST['status'];
            $from_date = $_POST['from_date'];
            $to_date = $_POST['to_date'];
            
            $results = [];
            $total_found = 0;
            
            // Build search queries
            if($app_type == 'birth' || empty($app_type)) {
                $where_conditions = ["1=1"];
                $params = [];
                
                if(!empty($app_id)) {
                    $where_conditions[] = "application_id LIKE :app_id";
                    $params[':app_id'] = '%' . $app_id . '%';
                }
                if(!empty($name)) {
                    $where_conditions[] = "child_name LIKE :name";
                    $params[':name'] = '%' . $name . '%';
                }
                if(!empty($status)) {
                    $where_conditions[] = "status = :status";
                    $params[':status'] = $status;
                }
                if(!empty($from_date)) {
                    $where_conditions[] = "DATE(created_at) >= :from_date";
                    $params[':from_date'] = $from_date;
                }
                if(!empty($to_date)) {
                    $where_conditions[] = "DATE(created_at) <= :to_date";
                    $params[':to_date'] = $to_date;
                }

                $sql_birth = "SELECT application_id as ApplicationID, child_name as FullName, date_of_birth as DateofBirth, created_at as Dateofapply, status as Status, verifier_remarks as Remark, 'Birth' as Type FROM tbl_birth_applications WHERE " . implode(' AND ', $where_conditions) . " ORDER BY Dateofapply DESC";
                $query_birth = $dbh->prepare($sql_birth);
                foreach($params as $key => $value) {
                    $query_birth->bindValue($key, $value);
                }
                $query_birth->execute();
                $birth_results = $query_birth->fetchAll(PDO::FETCH_OBJ);
                $results = array_merge($results, $birth_results);
            }
            
            if($app_type == 'death' || empty($app_type)) {
                $where_conditions = ["1=1"];
                $params = [];
                
                if(!empty($app_id)) {
                    $where_conditions[] = "application_id LIKE :app_id";
                    $params[':app_id'] = '%' . $app_id . '%';
                }
                if(!empty($name)) {
                    $where_conditions[] = "deceased_name LIKE :name";
                    $params[':name'] = '%' . $name . '%';
                }
                if(!empty($status)) {
                    $where_conditions[] = "status = :status";
                    $params[':status'] = $status;
                }
                if(!empty($from_date)) {
                    $where_conditions[] = "DATE(created_at) >= :from_date";
                    $params[':from_date'] = $from_date;
                }
                if(!empty($to_date)) {
                    $where_conditions[] = "DATE(created_at) <= :to_date";
                    $params[':to_date'] = $to_date;
                }

                $sql_death = "SELECT application_id as ApplicationID, deceased_name as FullName, date_of_death as DateofBirth, created_at as Dateofapply, status as Status, verifier_remarks as Remark, 'Death' as Type FROM tbl_death_applications WHERE " . implode(' AND ', $where_conditions) . " ORDER BY Dateofapply DESC";
                $query_death = $dbh->prepare($sql_death);
                foreach($params as $key => $value) {
                    $query_death->bindValue($key, $value);
                }
                $query_death->execute();
                $death_results = $query_death->fetchAll(PDO::FETCH_OBJ);
                $results = array_merge($results, $death_results);
            }
            
            $total_found = count($results);
        ?>

        <!-- Search Results -->
        <div class="search-results">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3>Search Results</h3>
                <div>
                    <span style="color: var(--dark-slate);">Found: <?php echo $total_found; ?> applications</span>
                </div>
            </div>
            
            <?php if($total_found > 0) { ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Application ID</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cnt = 1;
                        foreach($results as $row) {
                            $status = $row->Status ?: 'Pending';
                            $status_class = 'status-pending';
                            if($status == 'Approved') $status_class = 'status-verified';
                            if($status == 'Rejected') $status_class = 'status-rejected';
                        ?>
                        <tr>
                            <td><?php echo $cnt; ?></td>
                            <td><strong><?php echo $row->ApplicationID; ?></strong></td>
                            <td><?php echo $row->Type; ?></td>
                            <td><?php echo $row->FullName; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->DateofBirth)); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->Dateofapply)); ?></td>
                            <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                            <td>
                                <?php if($row->Type == 'Birth') { ?>
                                <a href="view-application-detail.php?appid=<?php echo $row->ApplicationID; ?>" class="action-btn btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <?php } else { ?>
                                <a href="views-application-detail.php?appid=<?php echo $row->ApplicationID; ?>" class="action-btn btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php $cnt++; } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
            <div class="no-results">
                <div style="font-size: 48px; color: var(--light-gray); margin-bottom: 16px;">
                    <i class="fas fa-search"></i>
                </div>
                <h3>No Results Found</h3>
                <p>No applications match your search criteria. Try adjusting your filters and search again.</p>
            </div>
            <?php } ?>
        </div>

        <?php } ?>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>
<?php } ?>