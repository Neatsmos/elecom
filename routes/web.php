<?php
use App\Http\Controllers\Admin\AdminMainController;
use App\Http\Controllers\Seller\SellerMainController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductAttributeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductDiscountController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\MasterCategoryController;
use App\Http\Controllers\MasterSubCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Seller\SellerStoreController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\User\UserMainController;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified','rolemanager:user'])->name('dashboard');

// admin route
Route::middleware(['auth', 'verified','rolemanager:admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::controller(AdminMainController::class)->group(function(){
          Route::GET('/dashboard','index')->name('admin');
          Route::GET('/setting','setting')->name('admin.setting');
          Route::GET('/manage/users','manage_users')->name('admin.manage.users');
          Route::GET('/manage/store','manage_store')->name('admin.manage.store');
          Route::GET('/cart/history','cart_history')->name('admin.cart.history');
          Route::GET('/order/history','order_history')->name('admin.order.history');
        });
        Route::controller(CategoryController::class)->group(function(){
          Route::GET('/category/create','index')->name('category.create');
          Route::GET('/category/manage','manage')->name('category.manage');
        //   Route::GET('/manage/users','manage_users')->name('admin.manage.users');
        //   Route::GET('/manage/store','manage_store')->name('admin.manage.store');
        //   Route::GET('/cart/history','cart_history')->name('admin.cart.history');
        //   Route::GET('/order/history','order_history')->name('admin.order.history');
        });
        Route::controller(CategoryController::class)->group(function(){
          Route::GET('/category/create','index')->name('category.create');
          Route::GET('/category/manage','manage')->name('category.manage');
        });
        Route::controller(SubCategoryController::class)->group(function(){
          Route::GET('/subcategory/create','index')->name('subcategory.create');
          Route::GET('/subcategory/manage','manage')->name('subcategory.manage');
        });
        Route::controller(ProductController::class)->group(function(){
          Route::GET('/product/manage','index')->name('product.manage');
          Route::GET('/product/review/manage','review_manage')->name('product.review.manage');
        });
         Route::controller(ProductAttributeController::class)->group(function(){
          Route::GET('/productattribute/create','index')->name('productattribute.create');
          Route::GET('/productattribute/manage','manage')->name('productattribute.manage');
          Route::POST('/defaultattribute/create','createattribute')->name('attribute.create'); 
          Route::GET('/defaultattribute/{id}', 'showattribute')->name('show.attribute');
          Route::PUT('/defaultattribute/update/{id}', 'updateattribute')->name('update.attribute');
          Route::DELETE('/defaultattribute/delete/{id}', 'deleteattribute')->name('delete.attribute');
        });
         Route::controller(ProductDiscountController::class)->group(function(){
          Route::get('/discount/create', 'index')->name('discount.create');
          Route::get('/discount/manage', 'manage')->name('discount.manage');
        });

         Route::controller(MasterCategoryController::class)->group(function(){
          Route::POST('/store/category', 'storecat')->name('store.cat');
          Route::GET('/category/{id}', 'showcat')->name('show.cat');
          Route::PUT('/category/update/{id}', 'updatecat')->name('update.cat');
          Route::DELETE('/category/delete/{id}', 'deletecat')->name('delete.cat');
        });

          Route::controller(MasterSubCategoryController::class)->group(function(){
          Route::POST('/store/subcategory', 'storesubcat')->name('store.subcat');
          Route::GET('/subcategory/{id}', 'showsubcat')->name('show.subcat');
          Route::PUT('/subcategory/update/{id}', 'updatesubcat')->name('update.subcat');
          Route::DELETE('/subcategory/delete/{id}', 'deletecat')->name('delete.subcat');
        });
    });  
});



// seller or vendor route
Route::middleware(['auth', 'verified','rolemanager:vendor'])->group(function () {
    Route::prefix('vendor')->group(function () {
        Route::controller(SellerMainController::class)->group(function(){
          Route::GET('/dashboard','index')->name('vendor');
          Route::GET('/order/history','orderhistory')->name('vendor.order.history');
        });
        Route::controller(SellerProductController::class)->group(function(){
          Route::GET('/product/create','index')->name('vendor.product');
          Route::POST('/product/store','storeproduct')->name('vendor.product.store');
          Route::GET('/product/manage','manage')->name('vendor.product.manage');
        });
    Route::controller(SellerStoreController::class)->group(function(){
          Route::GET('/store/create','index')->name('vendor.store.create');
          Route::GET('/store/manage','manage')->name('vendor.store.manage');
          Route::POST('/store/publish','store')->name('create.store');
          Route::GET('/store/{id}', 'show_store')->name('show.store');
          Route::PUT('/store/update/{id}', 'update_store')->name('update.store');
          Route::DELETE('/store/delete/{id}', 'delete_store')->name('delete.store');

        });
    });  
});




// user route
Route::middleware(['auth', 'verified','rolemanager:user'])->group(function () {
    Route::prefix('user')->group(function () {
        Route::controller(UserMainController::class)->group(function(){
          Route::GET('/dashboard','index')->name('dashboard');
          Route::GET('/order/history','history')->name('user.history');
          Route::GET('/setting/payment','payment')->name('user.payment');
          Route::GET('/affiliate','affiliate')->name('user.affiliate');
        });
    });  
});

// Route::get('/admin/dashboard', function () {
//     return view('admin.admin' );
// })->middleware(['auth', 'verified','rolemanager:admin'])->name('admin');

// // Route::get('/vendor/dashboard', function () {
//     return view('vendor');
// })->middleware(['auth', 'verified','rolemanager:vendor'])->name('vendor');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
