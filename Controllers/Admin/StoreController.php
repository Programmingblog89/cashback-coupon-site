<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Store;
use Models\Category;

class StoreController extends Controller {
    private $storeModel;
    private $categoryModel;
    
    public function __construct() {
        $this->checkRole('admin');
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $stores = $this->storeModel->getAllWithCategory();
        $this->view('admin.stores.index', ['stores' => $stores]);
    }
    
    public function create() {
        $categories = $this->categoryModel->getActive();
        $this->view('admin.stores.create', [
            'categories' => $categories,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function store() {
        $this->validateCsrf();
        
        $data = [
            'name' => sanitize($this->input('name')),
            'slug' => generateSlug($this->input('name')),
            'category_id' => $this->input('category_id'),
            'description' => sanitize($this->input('description')),
            'website_url' => $this->input('website_url'),
            'affiliate_network' => $this->input('affiliate_network'),
            'affiliate_id' => $this->input('affiliate_id'),
            'cashback_percentage' => $this->input('cashback_percentage'),
            'cashback_type' => $this->input('cashback_type'),
            'featured' => $this->input('featured') ? 1 : 0,
            'is_active' => 1,
        ];
        
        // Handle logo upload
        if (!empty($_FILES['logo']['name'])) {
            $data['logo'] = uploadFile($_FILES['logo'], 'uploads/stores/');
        }
        
        $storeId = $this->storeModel->create($data);
        
        if ($storeId) {
            logActivity($_SESSION['user_id'], 'store_created', "Store #{$storeId} created");
            flash('success', 'Store created successfully');
            $this->redirect('/admin/stores');
        }
        
        flash('error', 'Failed to create store');
        $this->redirectBack();
    }
    
    public function edit($id) {
        $store = $this->storeModel->find($id);
        $categories = $this->categoryModel->getActive();
        
        $this->view('admin.stores.edit', [
            'store' => $store,
            'categories' => $categories,
            'csrf_token' => $this->generateCsrf()
        ]);
    }
    
    public function update($id) {
        $this->validateCsrf();
        
        $data = [
            'name' => sanitize($this->input('name')),
            'category_id' => $this->input('category_id'),
            'description' => sanitize($this->input('description')),
            'website_url' => $this->input('website_url'),
            'cashback_percentage' => $this->input('cashback_percentage'),
            'featured' => $this->input('featured') ? 1 : 0,
            'is_active' => $this->input('is_active') ? 1 : 0,
        ];
        
        if (!empty($_FILES['logo']['name'])) {
            $data['logo'] = uploadFile($_FILES['logo'], 'uploads/stores/');
        }
        
        $this->storeModel->update($id, $data);
        
        logActivity($_SESSION['user_id'], 'store_updated', "Store #{$id} updated");
        flash('success', 'Store updated successfully');
        $this->redirect('/admin/stores');
    }
    
    public function delete($id) {
        $this->validateCsrf();
        $this->storeModel->delete($id);
        
        logActivity($_SESSION['user_id'], 'store_deleted', "Store #{$id} deleted");
        flash('success', 'Store deleted successfully');
        $this->redirect('/admin/stores');
    }
}
