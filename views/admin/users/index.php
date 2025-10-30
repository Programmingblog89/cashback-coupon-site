<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <h2 class="mb-4">Manage Users</h2>
        
        <!-- Search Bar -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="search-input" 
                               placeholder="Search users by name or email...">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="roleFilter">
                            <option value="">All Roles</option>
                            <option value="user">Users</option>
                            <option value="admin">Admins</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Wallet Balance</th>
                                <th>Total Earned</th>
                                <th>Referrals</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($users)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p>No users found.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($users as $user): ?>
                                    <tr class="searchable-item">
                                        <td><?= $user['id'] ?></td>
                                        <td>
                                            <strong><?= $user['name'] ?></strong>
                                            <?php if($user['email_verified']): ?>
                                                <i class="fas fa-check-circle text-success" title="Email Verified"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $user['email'] ?></td>
                                        <td><?= $user['mobile'] ?? '-' ?></td>
                                        <td class="fw-bold text-success"><?= formatPrice($user['wallet_balance']) ?></td>
                                        <td><?= formatPrice($user['total_cashback_earned']) ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?= $user['total_referrals'] ?? 0 ?></span>
                                        </td>
                                        <td>
                                            <?php if($user['status'] == 'active'): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php elseif($user['status'] == 'suspended'): ?>
                                                <span class="badge bg-danger">Suspended</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php endif; ?>
                                            
                                            <?php if($user['role'] == 'admin'): ?>
                                                <span class="badge bg-warning">Admin</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= formatDate($user['created_at']) ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" 
                                                        data-bs-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="<?= BASE_URL ?>/admin/users/<?= $user['id'] ?>">
                                                            <i class="fas fa-eye"></i> View Details
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <?php if($user['status'] == 'active'): ?>
                                                        <li>
                                                            <a class="dropdown-item text-warning" href="#" 
                                                               onclick="updateUserStatus(<?= $user['id'] ?>, 'suspended')">
                                                                <i class="fas fa-ban"></i> Suspend User
                                                            </a>
                                                        </li>
                                                    <?php else: ?>
                                                        <li>
                                                            <a class="dropdown-item text-success" href="#" 
                                                               onclick="updateUserStatus(<?= $user['id'] ?>, 'active')">
                                                                <i class="fas fa-check"></i> Activate User
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function updateUserStatus(userId, status) {
        if(confirm('Are you sure you want to change user status to ' + status + '?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= BASE_URL ?>/admin/users/' + userId + '/update-status';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?= csrf_token() ?>';
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            
            form.appendChild(csrfInput);
            form.appendChild(statusInput);
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    // Search functionality
    document.getElementById('search-input').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('.searchable-item');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
    </script>
</body>
</html>