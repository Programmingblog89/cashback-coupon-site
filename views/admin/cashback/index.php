<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashback Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <h2 class="mb-4">Cashback Transactions</h2>
        
        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?= $current_status == 'all' ? 'active' : '' ?>" 
                   href="<?= BASE_URL ?>/admin/cashback">
                    All Transactions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $current_status == 'pending' ? 'active' : '' ?>" 
                   href="<?= BASE_URL ?>/admin/cashback?status=pending">
                    Pending
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $current_status == 'confirmed' ? 'active' : '' ?>" 
                   href="<?= BASE_URL ?>/admin/cashback?status=confirmed">
                    Confirmed
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $current_status == 'approved' ? 'active' : '' ?>" 
                   href="<?= BASE_URL ?>/admin/cashback?status=approved">
                    Approved
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $current_status == 'rejected' ? 'active' : '' ?>" 
                   href="<?= BASE_URL ?>/admin/cashback?status=rejected">
                    Rejected
                </a>
            </li>
        </ul>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Store</th>
                                <th>Order Amount</th>
                                <th>Cashback %</th>
                                <th>User Cashback</th>
                                <th>Admin Commission</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($transactions)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                        <p>No transactions found.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($transactions as $txn): ?>
                                    <tr>
                                        <td><?= $txn['id'] ?></td>
                                        <td>
                                            <?= $txn['user_name'] ?? 'User #' . $txn['user_id'] ?>
                                            <br>
                                            <small class="text-muted"><?= $txn['email'] ?? '' ?></small>
                                        </td>
                                        <td><?= $txn['store_name'] ?? 'N/A' ?></td>
                                        <td><?= formatPrice($txn['order_amount']) ?></td>
                                        <td><span class="badge bg-info"><?= $txn['cashback_percentage'] ?>%</span></td>
                                        <td class="text-success fw-bold"><?= formatPrice($txn['user_cashback']) ?></td>
                                        <td class="text-primary fw-bold"><?= formatPrice($txn['admin_commission']) ?></td>
                                        <td><?= getCashbackStatusBadge($txn['status']) ?></td>
                                        <td><?= formatDate($txn['created_at']) ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-primary dropdown-toggle" 
                                                        data-bs-toggle="dropdown">
                                                    Actions
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?= $txn['id'] ?>, 'confirmed')">
                                                            <i class="fas fa-check-circle text-info"></i> Confirm
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?= $txn['id'] ?>, 'approved')">
                                                            <i class="fas fa-thumbs-up text-success"></i> Approve
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?= $txn['id'] ?>, 'rejected')">
                                                            <i class="fas fa-times-circle text-danger"></i> Reject
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item" href="<?= BASE_URL ?>/admin/cashback/<?= $txn['id'] ?>">
                                                            <i class="fas fa-eye"></i> View Details
                                                        </a>
                                                    </li>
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
    
    <!-- Update Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="statusForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="status" id="statusInput">
                    
                    <div class="modal-header">
                        <h5 class="modal-title">Update Transaction Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Admin Notes</label>
                            <textarea name="notes" class="form-control" rows="3" 
                                      placeholder="Add any notes about this transaction..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function updateStatus(transactionId, status) {
        document.getElementById('statusInput').value = status;
        document.getElementById('statusForm').action = 
            '<?= BASE_URL ?>/admin/cashback/' + transactionId + '/update-status';
        
        const modal = new bootstrap.Modal(document.getElementById('statusModal'));
        modal.show();
    }
    </script>
</body>
</html>