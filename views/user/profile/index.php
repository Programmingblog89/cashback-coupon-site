<?php $pageTitle = 'My Profile - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4">My Profile</h2>
    
    <div class="row">
        <!-- Profile Sidebar -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php if(!empty($user['avatar'])): ?>
                            <img src="<?= asset($user['avatar']) ?>" class="rounded-circle" width="100" height="100" alt="Avatar">
                        <?php else: ?>
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 100px; height: 100px;">
                                <span class="text-white display-4"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5><?= $user['name'] ?></h5>
                    <p class="text-muted small"><?= $user['email'] ?></p>
                    <span class="badge bg-primary">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </div>
            </div>
            
            <div class="list-group mt-3">
                <a href="#profile" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                    <i class="fas fa-user"></i> Profile Details
                </a>
                <a href="#password" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-lock"></i> Change Password
                </a>
                <a href="#avatar" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                    <i class="fas fa-image"></i> Update Avatar
                </a>
            </div>
        </div>
        
        <!-- Profile Content -->
        <div class="col-md-9">
            <div class="tab-content">
                <!-- Profile Details Tab -->
                <div class="tab-pane fade show active" id="profile">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>/profile/update">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                                    <?php if($user['email_verified']): ?>
                                        <small class="text-success"><i class="fas fa-check-circle"></i> Verified</small>
                                    <?php else: ?>
                                        <small class="text-warning"><i class="fas fa-exclamation-circle"></i> Not Verified</small>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="text" name="mobile" class="form-control" value="<?= $user['mobile'] ?>" pattern="[0-9]{10}">
                                    <?php if($user['mobile_verified']): ?>
                                        <small class="text-success"><i class="fas fa-check-circle"></i> Verified</small>
                                    <?php else: ?>
                                        <small class="text-warning"><i class="fas fa-exclamation-circle"></i> Not Verified</small>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Member Since</label>
                                    <input type="text" class="form-control" value="<?= formatDate($user['created_at']) ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Referral Code</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="<?= $user['referral_code'] ?>" readonly>
                                        <button type="button" class="btn btn-outline-primary" onclick="copyReferralCode()">
                                            <i class="fas fa-copy"></i> Copy
                                        </button>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Change Password Tab -->
                <div class="tab-pane fade" id="password">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Change Password</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>/profile/password">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           minlength="6" required id="newPassword">
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control" 
                                           minlength="6" required id="confirmPassword">
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-lock"></i> Change Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Update Avatar Tab -->
                <div class="tab-pane fade" id="avatar">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Update Profile Picture</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= BASE_URL ?>/profile/avatar" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Choose Image</label>
                                    <input type="file" name="avatar" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Max size: 2MB | Formats: JPG, PNG, GIF</small>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload Avatar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyReferralCode() {
    const code = '<?= $user['referral_code'] ?>';
    navigator.clipboard.writeText(code);
    alert('Referral code copied to clipboard!');
}

// Password confirmation validation
document.getElementById('confirmPassword')?.addEventListener('input', function() {
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = this.value;
    
    if(newPassword !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>