<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Coupons</h2>
            <a href="<?= BASE_URL ?>/admin/coupons/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Coupon
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Store</th>
                                <th>Coupon Title</th>
                                <th>Code</th>
                                <th>Discount</th>
                                <th>Used</th>
                                <th>Success Rate</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($coupons)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
                                        <p>No coupons found. Add your first coupon!</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($coupons as $coupon): ?>
                                    <tr>
                                        <td><?= $coupon['id'] ?></td>
                                        <td><?= $coupon['store_name'] ?? 'N/A' ?></td>
                                        <td><?= truncate($coupon['title'], 50) ?></td>
                                        <td>
                                            <code class="bg-light p-1"><?= $coupon['coupon_code'] ?></code>
                                        </td>
                                        <td>
                                            <span class="badge bg-success"><?= $coupon['discount_value'] ?></span>
                                        </td>
                                        <td><?= $coupon['used_count'] ?></td>
                                        <td>
                                            <?php 
                                            $successRate = $coupon['used_count'] > 0 ? 
                                                round(($coupon['success_count'] / $coupon['used_count']) * 100) : 0;
                                            ?>
                                            <span class="badge <?= $successRate > 70 ? 'bg-success' : 'bg-warning' ?>">
                                                <?= $successRate ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <?php if($coupon['expiry_date']): ?>
                                                <?php if(strtotime($coupon['expiry_date']) < time()): ?>
                                                    <span class="badge bg-danger">Expired</span>
                                                <?php else: ?>
                                                    <?= formatDate($coupon['expiry_date']) ?>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-info">No Expiry</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($coupon['is_active']): ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactive</span>
                                            <?php endif; ?>
                                            <?php if($coupon['featured']): ?>
                                                <span class="badge bg-warning">Featured</span>
                                            <?php endif; ?>
                                            <?php if($coupon['verified']): ?>
                                                <span class="badge bg-info">Verified</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/admin/coupons/<?= $coupon['id'] ?>/edit" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="<?= BASE_URL ?>/admin/coupons/<?= $coupon['id'] ?>/delete" 
                                                  style="display: inline;" 
                                                  onsubmit="return confirm('Delete this coupon?')">
                                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
</body>
</html>