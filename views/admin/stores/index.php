<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Stores - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Stores</h2>
            <a href="<?= BASE_URL ?>/admin/stores/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Store
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Logo</th>
                                <th>Store Name</th>
                                <th>Category</th>
                                <th>Cashback %</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($stores as $store): ?>
                                <tr>
                                    <td><?= $store['id'] ?></td>
                                    <td>
                                        <?php if($store['logo']): ?>
                                            <img src="<?= asset($store['logo']) ?>" style="max-width: 50px; max-height: 50px;">
                                        <?php else: ?>
                                            <i class="fas fa-store fa-2x text-muted"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $store['name'] ?></td>
                                    <td><?= $store['category_name'] ?? 'N/A' ?></td>
                                    <td><span class="badge bg-success"><?= $store['cashback_percentage'] ?>%</span></td>
                                    <td>
                                        <?php if($store['featured']): ?>
                                            <span class="badge bg-warning">Yes</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($store['is_active']): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/admin/stores/<?= $store['id'] ?>/edit" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?= BASE_URL ?>/admin/stores/<?= $store['id'] ?>/delete" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this store?')">
                                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>