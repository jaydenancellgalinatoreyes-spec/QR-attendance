<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

 <?php
session_start();

// Mock data
$mock_admins = ['admin' => password_hash('password', PASSWORD_DEFAULT)];
$sdg_goals = [
    ['id' => 1, 'title' => 'SDG 1: No Poverty', 'status' => 'Active'],
    ['id' => 2, 'title' => 'SDG 2: Zero Hunger', 'status' => 'In Progress'],
    ['id' => 3, 'title' => 'SDG 3: Good Health', 'status' => 'Active']
];
$sdg_progress = [
    ['name' => 'No Poverty', 'progress' => 75],
    ['name' => 'Zero Hunger', 'progress' => 85],
    ['name' => 'Good Health', 'progress' => 92]
];
$profile = ['username' => $_SESSION['admin_username'] ?? 'admin', 'email' => 'admin@sdg.org', 'role' => 'Super Admin'];

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (isset($mock_admins[$username]) && password_verify($password, $mock_admins[$username])) {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_username'] = $username;
        $_SESSION['success'] = 'Logged in successfully!';
        header('Location: ' . $_SERVER['PHP_SELF'] . '?page=dashboard');
        exit;
    } else {
        $_SESSION['error'] = 'Invalid credentials';
    }
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_profile') {
    $_SESSION['admin_username'] = $_POST['username'];
    $_SESSION['success'] = 'Profile updated successfully!';
    header('Location: ' . $_SERVER['PHP_SELF'] . '?page=settings');
    exit;
}

// Handle mock add goal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_goal') {
    $_SESSION['success'] = 'Goal "' . $_POST['goal_title'] . '" added (mock)!';
    header('Location: ' . $_SERVER['PHP_SELF'] . '?page=management');
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Determine page
$page = $_GET['page'] ?? (isset($_SESSION['admin_id']) ? 'dashboard' : 'login');
if (!isset($_SESSION['admin_id']) && $page != 'login') $page = 'login';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDG Admin Interface</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; }
        .sidebar { height: 100vh; background: var(--primary); position: fixed; width: 250px; z-index: 1000; }
        .sidebar h4 { color: white; padding: 1.5rem 1rem 1rem; margin: 0; }
        .sidebar a { color: rgba(255,255,255,0.9); padding: 1rem; display: block; text-decoration: none; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); color: white; }
        .content { margin-left: 250px; padding: 2rem; min-height: 100vh; }
        .login-box { background: white; padding: 3rem; border-radius: 15px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin: 100px auto; }
        @media (max-width: 768px) { .sidebar { width: 100%; height: auto; position: relative; } .content { margin-left: 0; padding: 1rem; } }
        .card-icon { font-size: 3rem; opacity: 0.8; }
    </style>
</head>
<body>

<?php if ($page != 'login'): ?>
<div class="sidebar">
    <div>
        <h4><i class="fas fa-globe me-2"></i>SDG Admin</h4>
        <a href="?page=dashboard" <?= $page=='dashboard'?'class="active"':'' ?>><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a href="?page=management" <?= $page=='management'?'class="active"':'' ?>><i class="fas fa-tasks me-2"></i>Management</a>
        <a href="?page=reports" <?= $page=='reports'?'class="active"':'' ?>><i class="fas fa-chart-bar me-2"></i>Reports</a>
        <a href="?page=users" <?= $page=='users'?'class="active"':'' ?>><i class="fas fa-users me-2"></i>Users</a>
        <a href="?page=settings" <?= $page=='settings'?'class="active"':'' ?>><i class="fas fa-cog me-2"></i>Settings</a>
        <a href="?logout=1"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </div>
</div>
<?php endif; ?>

<div class="content <?= $page=='login' ? 'd-flex align-items-center justify-content-center min-vh-100 p-4' : '' ?>">
    
    <?php if ($page == 'login'): ?>
        <div class="login-box">
            <div class="text-center mb-4">
                <i class="fas fa-globe fa-4x text-primary mb-3"></i>
                <h2>SDG Admin Login</h2>
            </div>
            <?php if (isset($_SESSION['error'])): ?><div class="alert alert-danger"><?= $_SESSION['error'] ?></div><?php unset($_SESSION['error']); endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group"><span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" name="username" value="admin" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group"><span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Login <i class="fas fa-arrow-right ms-2"></i></button>
            </form>
            <div class="text-center mt-3 small text-muted">Demo: admin / password</div>
        </div>

    <?php elseif ($page == 'dashboard'): ?>
        <div>
            <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview</h2>
            <?php if (isset($_SESSION['success'])): ?><div class="alert alert-success"><?= $_SESSION['success'] ?></div><?php unset($_SESSION['success']); endif; ?>
            <div class="row g-4 mb-4">
                <?php foreach (array_slice($sdg_progress, 0, 4) as $goal): ?>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-pie card-icon text-primary mb-2"></i>
                            <h5><?= $goal['name'] ?></h5>
                            <h3 class="text-primary"><?= $goal['progress'] ?>%</h3>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: <?= $goal['progress'] ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="row">
                <div class="col-md-8"><div class="card"><div class="card-header">Recent Activity</div><div class="card-body">Goal SDG 2 updated • Data uploaded for SDG 1</div></div></div>
            </div>

    <?php elseif ($page == 'management'): ?>
        <h2><i class="fas fa-tasks me-2"></i>SDG Management</h2>
        <?php if (isset($_SESSION['success'])): ?><div class="alert alert-success"><?= $_SESSION['success'] ?></div><?php unset($_SESSION['success']); endif; ?>
        <ul class="nav nav-tabs mb-4" id="mgmtTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" id="goals-tab" data-bs-toggle="tab" data-bs-target="#goals">Goals</button></li>
            <li class="nav-item"><button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress">Progress</button></li>
            <li class="nav-item"><button class="nav-link" id="stakeholders-tab" data-bs-toggle="tab" data-bs-target="#stakeholders">Stakeholders</button></li>
            <li class="nav-item"><button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports">Reports</button></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="goals">
                <form method="POST" class="mb-4">
                    <input type="hidden" name="action" value="add_goal">
                    <div class="input-group w-50">
                        <input type="text" class="form-control" name="goal_title" placeholder="e.g., SDG 4: Quality Education" required>
                        <button type="submit" class="btn btn-success"><i class="fas fa-plus"></i> Add Goal</button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark"><tr><th>ID</th><th>Title</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($sdg_goals as $goal): ?>
                            <tr>
                                <td><?= $goal['id'] ?></td>
                                <td><?= $goal['title'] ?></td>
                                <td><span class="badge <?= $goal['status']=='Active' ? 'bg-success' : 'bg-warning' ?>"><?= $goal['status'] ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    <button class="btn btn-sm btn-outline-info">Assign</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="progress">
                <div class="d-flex gap-2 mb-4">
                    <button class="btn btn-primary"><i class="fas fa-upload"></i> Upload Data</button>
                    <button class="btn btn-success"><i class="fas fa-file-export"></i> Export CSV</button>
                    <button class="btn btn-info">Generate Report</button>
                </div>
                <table class="table"><thead><tr><th>Indicator</th><th>Value</th><th>Trend</th><th>Actions</th></tr></thead>
                <tbody><tr><td>Poverty Rate</td><td>12.5%</td><td><i class="fas fa-arrow-down text-success"></i></td><td><button class="btn btn-sm btn-success">Update</button></td></tr></tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="stakeholders">
                <button class="btn btn-success mb-4"><i class="fas fa-user-plus"></i> Invite User</button>
                <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody><tr><td>John Doe</td><td>john@org.com</td><td>Partner</td><td><button class="btn btn-sm btn-warning">Suspend</button> <button class="btn btn-sm btn-info">View Logs</button></td></tr></tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="reports">
                <button class="btn btn-primary mb-4"><i class="fas fa-plus"></i> Create Custom Report</button>
                <div class="row">
                    <div class="col-md-6"><div class="card"><div class="card-body">Overall Progress: <strong>82%</strong></div></div></div>
                </div>
            </div>
        </div>

    <?php elseif ($page == 'settings'): ?>
        <h2><i class="fas fa-cog me-2"></i>Settings / Profile</h2>
        <?php if (isset($_SESSION['success'])): ?><div class="alert alert-success"><?= $_SESSION['success'] ?></div><?php unset($_SESSION['success']); endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_profile">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3"><label class="form-label">Profile Photo</label><input type="file" class="form-control" accept="image/*"></div>
                    <div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" name="username" value="<?= $profile['username'] ?>" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= $profile['email'] ?>"></div>
                    <div class="mb-3"><label class="form-label">New Password</label><input type="password" class="form-control" name="password" placeholder="Leave blank to keep current"></div>
                    <div class="row mb-3">
                        <div class="col-md-6"><label>Role: <?= $profile['role'] ?></label></div>
                        <div class="col-md-6">
                            <div class="form-check"><input type="checkbox" class="form-check-input" id="notifications" checked> <label class="form-check-label" for="notifications">Email Notifications</label></div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
                        <a href="?page=dashboard" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5>Recent Security Log</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">Login <span class="small text-muted">08:34 AM</span></li>
                        <li class="list-group-item d-flex justify-content-between">Profile Update <span class="small text-muted">08:35 AM</span></li>
                    </ul>
                </div>
            </div>
        </form>

    <?php else: ?>
        <h2>Coming Soon: <?= ucfirst(str_replace('_', ' ', $page)) ?> Page</h2>
        <div class="alert alert-info">This section is under development. Use Management or Settings for full demo.</div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



</body>
</html>