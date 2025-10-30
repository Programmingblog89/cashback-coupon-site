<?php
namespace Controllers;

use Models\Coupon;
use Models\Store;
use Models\Click;

class CouponController extends Controller {
    private $couponModel;
    private $storeModel;
    private $clickModel;
    
    public function __construct() {
        $this->couponModel = new Coupon();
        $this->storeModel = new Store();
        $this->clickModel = new Click();
    }
    
    public function index() {
        $coupons = $this->couponModel->getAllWithStore();
        
        $this->view('user.coupons.index', [
            'coupons' => $coupons
        ]);
    }
    
    public function show($slug) {
        $coupon = $this->couponModel->getBySlug($slug);
        
        if (!$coupon) {
            flash('error', 'Coupon not found');
            $this->redirect('/coupons');
        }
        
        $relatedCoupons = $this->couponModel->getByStore($coupon['store_id'], 5);
        
        $this->view('user.coupons.show', [
            'coupon' => $coupon,
            'related_coupons' => $relatedCoupons
        ]);
    }
    
    public function getCode($slug) {
        $coupon = $this->couponModel->getBySlug($slug);
        
        if (!$coupon) {
            $this->json(['success' => false, 'message' => 'Coupon not found'], 404);
        }
        
        // Track click
        $clickData = [
            'user_id' => $_SESSION['user_id'] ?? null,
            'store_id' => $coupon['store_id'],
            'click_type' => 'coupon',
            'reference_id' => $coupon['id']
        ];
        
        $this->clickModel->trackClick($clickData);
        $this->couponModel->incrementUsed($coupon['id']);
        
        // Get store for affiliate link
        $store = $this->storeModel->find($coupon['store_id']);
        $affiliateLink = generateAffiliateLink(
            $store['website_url'], 
            $store['affiliate_id'], 
            $store['affiliate_network']
        );
        
        $this->json([
            'success' => true,
            'code' => $coupon['coupon_code'],
            'url' => $affiliateLink
        ]);
    }
    
    public function use() {
        // Track coupon usage success/failure
        $this->checkAuth();
        $this->validateCsrf();
        
        $couponId = $this->input('coupon_id');
        $success = $this->input('success') === '1';
        
        if ($success) {
            $this->couponModel->incrementSuccess($couponId);
        }
        
        $this->json(['success' => true]);
    }
}
