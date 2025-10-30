<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Store - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Store: <?= $store['name'] ?></h2>
            <a href="<?= BASE_URL ?>/admin/stores" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/stores/<?= $store['id'] ?>/update" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Store Name *</label>
                                <input type="text" name="name" class="form-control" value="<?= $store['name'] ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $store['category_id'] ? 'selected' : '' ?>>
                                            <?= $cat['name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= $store['description'] ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Website URL *</label>
                                <input type="url" name="website_url" class="form-control" value="<?= $store['website_url'] ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Logo</label>
                                <?php if($store['logo']): ?>
                                    <div class="mb-2">
                                        <img src="<?= asset($store['logo']) ?>" style="max-width: 100px;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="logo" class="form-control" accept="image/*">
                                <small class="text-muted">Leave empty to keep current logo</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cashback Percentage *</label>
                                <input type="number" name="cashback_percentage" class="form-control" 
                                       value="<?= $store['cashback_percentage'] ?>" 
                                       min="0" max="100" step="0.01" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Cashback Type</label>
                                <select name="cashback_type" class="form-select">
                                    <option value="percentage" <?= $store['cashback_type'] == 'percentage' ? 'selected' : '' ?>>Percentage</option>
                                    <option value="flat" <?= $store['cashback_type'] == 'flat' ? 'selected' : '' ?>>Flat</option>
                                    <option value="variable" <?= $store['cashback_type'] == 'variable' ? 'selected' : '' ?>>Variable</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured" 
                               <?= $store['featured'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="featured">Featured Store</label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" 
                               <?= $store['is_active'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Update Store
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>