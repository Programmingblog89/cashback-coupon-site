<?php $pageTitle = 'Refer & Earn - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <!-- Hero Section -->
    <div class="text-center mb-5">
        <h1 class="display-4">Refer Friends & Earn ₹100</h1>
        <p class="lead">Plus get 10% lifetime commission on their cashback earnings!</p>
    </div>
    
    <!-- Referral Stats -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-primary text-white text-center">
                <div class="card-body">
                    <h2 class="display-4"><?= $total_referrals ?? 0 ?></h2>
                    <p class="mb-0">Total Referrals</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white text-center">
                <div class="card-body">
                    <h2 class="display-4"><?= formatPrice($total_referral_earnings ?? 0) ?></h2>
                    <p class="mb-0">Total Earnings</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white text-center">
                <div class="card-body">
                    <h2 class="display-4"><?= formatPrice($pending_referral_bonus ?? 0) ?></h2>
                    <p class="mb-0">Pending Bonus</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Referral Link -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-link"></i> Your Referral Link</h5>
        </div>
        <div class="card-body">
            <div class="referral-link">
                <div class="input-group input-group-lg">
                    <input type="text" class="form-control" id="referralLink" 
                           value="<?= BASE_URL ?>/register?ref=<?= $_SESSION['referral_code'] ?? 'YOUR_CODE' ?>" readonly>
                    <button class="btn btn-primary" onclick="copyReferralLink()">
                        <i class="fas fa-copy"></i> Copy Link
                    </button>
                </div>
            </div>
            
            <div class="mt-3">
                <p class="mb-2"><strong>Your Referral Code:</strong></p>
                <h3 class="text-primary"><?= $_SESSION['referral_code'] ?? 'NOT_GENERATED' ?></h3>
            </div>
            
            <!-- Social Share Buttons -->
            <div class="mt-4">
                <p class="mb-2"><strong>Share on:</strong></p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-outline-primary" onclick="shareWhatsApp()">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="#" class="btn btn-outline-info" onclick="shareFacebook()">
                        <i class="fab fa-facebook"></i> Facebook
                    </a>
                    <a href="#" class="btn btn-outline-primary" onclick="shareTwitter()">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="#" class="btn btn-outline-danger" onclick="shareEmail()">
                        <i class="fas fa-envelope"></i> Email
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How It Works -->
    <div class="card mb-5">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-question-circle"></i> How Referral Program Works</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-share-alt fa-3x text-primary"></i></div>
                    <h6>1. Share Link</h6>
                    <p class="small">Share your referral link with friends</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-user-plus fa-3x text-success"></i></div>
                    <h6>2. Friend Signs Up</h6>
                    <p class="small">They register using your link</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-gift fa-3x text-warning"></i></div>
                    <h6>3. Get ₹100 Bonus</h6>
                    <p class="small">Instant bonus credited to wallet</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-percentage fa-3x text-danger"></i></div>
                    <h6>4. Earn 10% Forever</h6>
                    <p class="small">Lifetime commission on their cashback</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Referral List -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">My Referrals</h5>
        </div>
        <div class="card-body">
            <?php if(empty($referrals)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-4x text-muted mb-3"></i>
                    <h4>No referrals yet</h4>
                    <p class="text-muted">Start sharing your link to earn rewards!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Joined Date</th>
                                <th>Status</th>
                                <th>Your Earnings</th>
                                <th>Their Total Cashback</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($referrals as $ref): ?>
                                <tr>
                                    <td><?= $ref['referred_name'] ?></td>
                                    <td><?= formatDate($ref['created_at']) ?></td>
                                    <td>
                                        <?php if($ref['bonus_status'] == 'credited'): ?>
                                            <span class="badge bg-success">Bonus Credited</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-success fw-bold"><?= formatPrice($ref['your_earnings'] ?? 0) ?></td>
                                    <td><?= formatPrice($ref['their_cashback'] ?? 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function copyReferralLink() {
    const linkInput = document.getElementById('referralLink');
    linkInput.select();
    document.execCommand('copy');
    alert('Referral link copied to clipboard!');
}

function shareWhatsApp() {
    const link = document.getElementById('referralLink').value;
    const text = `Join CashbackHub and earn cashback on every purchase! Use my referral link: ${link}`;
    window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
}

function shareFacebook() {
    const link = document.getElementById('referralLink').value;
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(link)}`, '_blank');
}

function shareTwitter() {
    const link = document.getElementById('referralLink').value;
    const text = `Join CashbackHub and earn cashback on every purchase!`;
    window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(link)}`, '_blank');
}

function shareEmail() {
    const link = document.getElementById('referralLink').value;
    const subject = 'Join CashbackHub and Earn Cashback!';
    const body = `Hi,\n\nI've been using CashbackHub to earn cashback on all my online purchases. You should try it too!\n\nSign up using my referral link and get bonus cashback:\n${link}\n\nHappy Shopping!`;
    window.location.href = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
}
</script>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>