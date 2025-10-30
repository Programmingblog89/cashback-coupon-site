<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Coupon - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Add New Coupon</h2>
            <a href="<?= BASE_URL ?>/admin/coupons" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/admin/coupons/store">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Select Store *</label>
                        <select name="store_id" class="form-select" required>
                            <option value="">Choose Store</option>
                            <?php foreach($stores as $store): ?>
                                <option value="<?= $store['id'] ?>"><?= $store['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Coupon Title *</label>
                        <input type="text" name="title" class="form-control" 
                               placeholder="e.g., Get 20% Off on All Orders" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="Describe the coupon offer..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Coupon Code *</label>
                                <input type="text" name="coupon_code" class="form-control" 
                                       placeholder="e.g., SAVE20" style="text-transform: uppercase;" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Coupon Type</label>
                                <select name="coupon_type" class="form-select">
                                    <option value="code">Code Required</option>
                                    <option value="deal">Auto Applied Deal</option>
                                    <option value="sale">Sale</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Discount Type *</label>
                                <select name="discount_type" class="form-select" required>
                                    <option value="percentage">Percentage Off</option>
                                    <option value="flat">Flat Amount Off</option>
                                    <option value="bogo">Buy One Get One</option>
                                    <option value="free_shipping">Free Shipping</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Discount Value *</label>
                                <input type="text" name="discount_value" class="form-control" 
                                       placeholder="e.g., 20%, ₹500 OFF" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Minimum Order Amount</label>
                                <input type="number" name="minimum_order" class="form-control" 
                                       step="0.01" placeholder="e.g., 999">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Maximum Discount Amount</label>
                                <input type="number" name="maximum_discount" class="form-control" 
                                       step="0.01" placeholder="e.g., 500">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="datetime-local" name="start_date" class="form-control">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="datetime-local" name="expiry_date" class="form-control">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Usage Limit</label>
                        <input type="number" name="usage_limit" class="form-control" 
                               placeholder="Leave empty for unlimited usage">
                    </div>
                    
                    <div class="form-check mb-2">
                        <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured">
                        <label class="form-check-label" for="featured">
                            <strong>Featured Coupon</strong> (Show on homepage)
                        </label>
                    </div>
                    
                    <div class="form-check mb-2">
                        <input type="checkbox" name="verified" value="1" class="form-check-input" id="verified">
                        <label class="form-check-label" for="verified">
                            <strong>Verified</strong> (Mark as verified by admin)
                        </label>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" name="exclusive" value="1" class="form-check-input" id="exclusive">
                        <label class="form-check-label" for="exclusive">
                            <strong>Exclusive</strong> (Available only on this site)
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Add Coupon
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>