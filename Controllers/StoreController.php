<?php
namespace Controllers;

use Models\Store;
use Models\Category;
use Models\Coupon;
use Models\Deal;
use Models\Click;

class StoreController extends Controller {
    private $storeModel;
    private $categoryModel;
    private $couponModel;
    private $dealModel;
    private $clickModel;
    
    public function __construct() {
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
        $this->couponModel = new Coupon();
        $this->dealModel = new Deal();
        $this->clickModel = new Click();
    }
    
    public function index() {
        $stores = $this->storeModel->getAllWithCategory();
        $categories = $this->categoryModel->getWithStoreCount();
        
        $this->view('user.stores.index', [
            'stores' => $stores,
            'categories' => $categories
        ]);
    }
    
    public function byCategory($slug) {
        $category = $this->categoryModel->getBySlug($slug);
        
        if (!$category) {
            flash('error', 'Category not found');
            $this->redirect('/stores');
        }
        
        $stores = $this->storeModel->getByCategory($category['id']);
        $categories = $this->categoryModel->getWithStoreCount();
        
        $this->view('user.stores.index', [
            'stores' => $stores,
            'categories' => $categories,
            'current_category' => $category
        ]);
    }
    
    public function show($slug) {
        $store = $this->storeModel->getBySlug($slug);
        
        if (!$store) {
            flash('error', 'Store not found');
            $this->redirect('/stores');
        }
        
        $coupons = $this->couponModel->getByStore($store['id'], 10);
        $deals = $this->dealModel->getByStore($store['id'], 10);
        
        $this->view('user.stores.show', [
            'store' => $store,
            'coupons' => $coupons,
            'deals' => $deals
        ]);
    }
    
    public function activate($slug) {
        $store = $this->storeModel->getBySlug($slug);
        
        if (!$store) {
            $this->json(['success' => false, 'message' => 'Store not found'], 404);
        }
        
        // Track click
        $clickData = [
            'user_id' => $_SESSION['user_id'] ?? null,
            'store_id' => $store['id'],
            'click_type' => 'store'
        ];
        
        $this->clickModel->trackClick($clickData);
        $this->storeModel->incrementClicks($store['id']);
        
        // Generate affiliate link
        $affiliateLink = generateAffiliateLink(
            $store['website_url'], 
            $store['affiliate_id'], 
            $store['affiliate_network']
        );
        
        $this->json([
            'success' => true,
            'url' => $affiliateLink,
            'cashback' => $store['cashback_percentage']
        ]);
    }
}
