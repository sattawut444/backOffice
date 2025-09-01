<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DiscountCodeController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\FormProductController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GroupProductionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\MainCategoriesController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PopularProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TripPlannerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PackageProductController;
use App\Http\Controllers\RewardsController;
use App\Http\Controllers\HotelHokutoController;
use App\Http\Controllers\EsimeController;
use App\Http\Controllers\VariableController;
use App\Http\Controllers\OnlineFairController;
use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;
use App\Http\Controllers\ImageController;
use App\Exports\HotelOrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\HotelsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');


Route::get('/order', [OrderController::class, 'index'])->name('order');
Route::get('/orderstep2/{id}', [OrderController::class, 'orderstep2'])->name('orderstep2');

Route::post('/post_order', [OrderController::class, 'post_order'])->name('post_order');
Route::post('/post_order_cl', [OrderController::class, 'post_order_cl'])->name('post_order_cl');

Route::get('/login', [AuthController::class, 'login'])->name('login');


Route::post('/login', [AuthController::class, 'post_login'])->name('post_login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('User')->group(function () {
    Route::get('/dashboard', [UserController::class, 'userdashboard'])->name('userdashboard');
    Route::get('/adduser', [UserController::class, 'adduser'])->name('adduser');
    Route::get('/edituser/{id}', [UserController::class, 'edituser'])->name('edituser');


    Route::post('/post_adduser', [UserController::class, 'post_adduser'])->name('post_adduser');
    Route::post('/put_updateuser', [UserController::class, 'put_updateuser'])->name('put_updateuser');

    Route::delete('/delete_user/{id}', [UserController::class, 'delete_user'])->name('delete_user');

    Route::get('/role_dashboard', [UserController::class, 'role_dashboard'])->name('role_dashboard');
    Route::get('/role_custom', [UserController::class, 'role_custom'])->name('role_custom');

    Route::post('/post_addrole', [UserController::class, 'post_addrole'])->name('post_addrole');
    Route::post('/post_editrole', [UserController::class, 'post_editrole'])->name('post_editrole');
    Route::post('/update_rolestatus', [UserController::class, 'update_rolestatus'])->name('update_rolestatus');

    Route::get('sign_in_user_dashboard', [UserController::class, 'sign_in_user_dashboard'])->name('sign_in_user_dashboard');
});

Route::prefix('Product')->group(function () {
    Route::get('/addproduct/{id}', [ProductController::class, 'addproduct'])->name('addproduct');
    Route::get('/dashboardlinktivity', [ProductController::class, 'dashboardlinktivity'])->name('dashboardlinktivity');
    Route::get('/dashboardproducts', [ProductController::class, 'dashboardproducts'])->name('dashboardproducts');
    Route::get('/editproduct/{id}', [ProductController::class, 'editproduct'])->name('editproduct');
    Route::get('/addgroupbyproduct', [ProductController::class, 'addgroupbyproduct'])->name('addgroupbyproduct');
    Route::get('/addproductcustomize', [ProductController::class, 'addproductcustomize'])->name('addproductcustomize');


    Route::post('/post_addproductcustomize', [ProductController::class, 'post_addproductcustomize'])->name('post_addproductcustomize');

    Route::get('/dashboardnta', [ProductController::class, 'dashboardnta'])->name('dashboardnta');
    Route::get('/addproductnta/{id}', [ProductController::class, 'addproductnta'])->name('addproductnta');
    Route::post('/post_addproductnta', [ProductController::class, 'post_addproductnta'])->name('post_addproductnta');

    Route::post('/post_addproductlinktivity', [ProductController::class, 'post_addproductlinktivity'])->name('post_addproductlinktivity');
    Route::post('/post_editproduct', [ProductController::class, 'post_editproduct'])->name('post_editproduct');
    Route::post('/post_update_status', [ProductController::class, 'post_update_status'])->name('post_update_status');
    Route::post('/post_update_statustomaster', [ProductController::class, 'post_update_statustomaster'])->name('post_update_statustomaster');
    Route::post('/post_addgroupbyproduct', [ProductController::class, 'post_addgroupbyproduct'])->name('post_addgroupbyproduct');

    ////// Group Product Price
    Route::get('/products_group_price_list/{id}', [ProductController::class, 'products_group_price_list'])->name('products_group_price_list');
    Route::get('/products_group_price_dashboard', [ProductController::class, 'products_group_price_dashboard'])->name('products_group_price_dashboard');
    Route::get('/addGroupPackagePrice', [ProductController::class, 'addGroupPackagePrice'])->name('addGroupPackagePrice');

    Route::post('/post_product_group_price_add', [ProductController::class, 'post_product_group_price_add'])->name('post_product_group_price_add');
    Route::delete('/delete_product_group_price/{id}', [ProductController::class, 'delete_product_group_price'])->name('delete_product_group_price');

    Route::get('/dashboardjtr', [ProductController::class, 'dashboardjtr'])->name('dashboardjtr');
    Route::get('/addproductjtr/{id}', [ProductController::class, 'addproductjtr'])->name('addproductjtr');

    Route::post('/post_addproductjtr', [ProductController::class, 'post_addproductjtr'])->name('post_addproductjtr');
    Route::post('/post_updatelengthpricejtr', [ProductController::class, 'post_updatelengthpricejtr'])->name('post_updatelengthpricejtr');

    // Airalo --------------------------
    Route::get('/dashboardAiralo', [ProductController::class, 'dashboardAiralo'])->name('dashboardAiralo');
    Route::get('/addproductArilo/{id}', [ProductController::class, 'addproductAiralo'])->name('addproductAiralo');
    Route::post('/post_addproductAiralo', [ProductController::class, 'post_addproductAiralo'])->name('post_addproductAiralo');

    // Vacay ---------------------------
    Route::get('/dashboardVacay', [ProductController::class, 'dashboardVacay'])->name('dashboardVacay');
    Route::get('/addproductVacay/{id}', [ProductController::class, 'addproductVacay'])->name('addproductVacay');
    Route::get('/createproductVacay', [ProductController::class, 'createproductVacay'])->name('createproductVacay');
    Route::get('/editcreateproductVacay/{id}', [ProductController::class, 'editcreateproductVacay'])->name('editcreateproductVacay');
    Route::post('/post_edit_createproductVacay', [ProductController::class, 'post_edit_createproductVacay'])->name('post_edit_createproductVacay');
    Route::post('/post_addproductVacay', [ProductController::class, 'post_addproductVacay'])->name('post_addproductVacay');
    Route::post('/post_createproductVacay', [ProductController::class, 'post_createproductVacay'])->name('post_createproductVacay');
    Route::get('/delete_createproductVacay/{id}', [ProductController::class, 'delete_createproductVacay'])->name('delete_createproductVacay');

    // Main Product Type
    Route::get('/main_product_type_dashboard', [ProductController::class, 'main_product_type_dashboard'])->name('main_product_type_dashboard');
    Route::get('/main_product_type_add', [ProductController::class, 'main_product_type_add'])->name('main_product_type_add');
    Route::get('/main_product_type_edit/{id}', [ProductController::class, 'main_product_type_edit'])->name('main_product_type_edit');
    Route::post('/post_main_product_type_add', [ProductController::class, 'post_main_product_type_add'])->name('post_main_product_type_add');
    Route::post('/update_main_product_type', [ProductController::class, 'update_main_product_type'])->name('update_main_product_type');
    Route::delete('/delete_main_product_type/{id}', [ProductController::class, 'delete_main_product_type'])->name('delete_main_product_type');

    // Product Group Combo
    Route::get('/products_group_combo_dashboard', [ProductController::class, 'products_group_combo_dashboard'])->name('products_group_combo_dashboard');
    Route::get('/products_group_combo_add', [ProductController::class, 'products_group_combo_add'])->name('products_group_combo_add');
    Route::get('/products_group_combo_edit/{id}', [ProductController::class, 'products_group_combo_edit'])->name('products_group_combo_edit');
    Route::get('/products_group_combo_list/{id}', [ProductController::class, 'products_group_combo_list'])->name('products_group_combo_list');
    Route::post('/post_products_group_combo_add', [ProductController::class, 'post_products_group_combo_add'])->name('post_products_group_combo_add');
    Route::post('/update_products_group_combo', [ProductController::class, 'update_products_group_combo'])->name('update_products_group_combo');
    Route::post('/post_update_combo_status', [ProductController::class, 'post_update_combo_status'])->name('post_update_combo_status');
    Route::post('/post_update_combo_statustomaster', [ProductController::class, 'post_update_combo_statustomaster'])->name('post_update_combo_statustomaster');
    Route::delete('/delete_products_group_combo/{id}', [ProductController::class, 'delete_products_group_combo'])->name('delete_products_group_combo');
    Route::post('/post_combo_status_home', [ProductController::class, 'post_combo_status_home'])->name('post_combo_status_home');
    Route::post('/post_status_home', [ProductController::class, 'post_status_home'])->name('post_status_home');
});

Route::prefix('excel')->group(function () {
    // Excel --------------------------
    Route::get('/sales_report_customer_dashboard', [ExcelController::class, 'sales_report_customer_dashboard'])->name('sales_report_customer_dashboard');
    Route::get('/sales_report_customer_add', [ExcelController::class, 'sales_report_customer_add'])->name('sales_report_customer_add');
    Route::get('/sales_report_customer_list/{id}', [ExcelController::class, 'sales_report_customer_list'])->name('sales_report_customer_list');

    Route::post('/post_sales_report_customer', [ExcelController::class, 'post_sales_report_customer'])->name('post_sales_report_customer');

    Route::get('/sales_report_product_dashboard', [ExcelController::class, 'sales_report_product_dashboard'])->name('sales_report_product_dashboard');
    Route::get('/sales_report_product_add', [ExcelController::class, 'sales_report_product_add'])->name('sales_report_product_add');
    Route::get('/sales_report_product_list/{id}', [ExcelController::class, 'sales_report_product_list'])->name('sales_report_product_list');

    Route::post('/post_sales_report_product', [ExcelController::class, 'post_sales_report_product'])->name('post_sales_report_product');

    Route::get('/sales_report_date_dashboard', [ExcelController::class, 'sales_report_date_dashboard'])->name('sales_report_date_dashboard');
    Route::get('/sales_report_date_add', [ExcelController::class, 'sales_report_date_add'])->name('sales_report_date_add');
    Route::get('/sales_report_date_list/{id}', [ExcelController::class, 'sales_report_date_list'])->name('sales_report_date_list');

    Route::post('/post_sales_report_date', [ExcelController::class, 'post_sales_report_date'])->name('post_sales_report_date');

    Route::get('/sales_ticket_issuance_report_dashboard', [ExcelController::class, 'sales_ticket_issuance_report_dashboard'])->name('sales_ticket_issuance_report_dashboard');
    Route::get('/sales_ticket_issuance_report_list/{id}', [ExcelController::class, 'sales_ticket_issuance_report_list'])->name('sales_ticket_issuance_report_list');
    Route::get('/sales_ticket_issuance_report_export', [ExcelController::class, 'sales_ticket_issuance_report_export'])->name('sales_ticket_issuance_report_export');

    Route::get('/sales_order_report_by_product_code_dashboard', [ExcelController::class, 'sales_order_report_by_product_code_dashboard'])->name('sales_order_report_by_product_code_dashboard');
    Route::get('/export_sales_order_report_by_product_code', [ExcelController::class, 'export_sales_order_report_by_product_code'])->name('export_sales_order_report_by_product_code');

    Route::get('/sales_summary_report_by_product_type_dashboard', [ExcelController::class, 'sales_summary_report_by_product_type_dashboard'])->name('sales_summary_report_by_product_type_dashboard');
    Route::get('/sales_summary_report_by_product_type_export', [ExcelController::class, 'sales_summary_report_by_product_type_export'])->name('sales_summary_report_by_product_type_export');

    Route::get('/sales_summary_report_by_payment_method_dashboard', [ExcelController::class, 'sales_summary_report_by_payment_method_dashboard'])->name('sales_summary_report_by_payment_method_dashboard');
    Route::get('/sales_summary_report_by_payment_method_export', [ExcelController::class, 'sales_summary_report_by_payment_method_export'])->name('sales_summary_report_by_payment_method_export');

    Route::get('/sales_type_dashboard', [ExcelController::class, 'sales_type_dashboard'])->name('sales_type_dashboard');
    Route::get('/sales_type_export', [ExcelController::class, 'sales_type_export'])->name('sales_type_export');

    Route::get('/Mac5_dashboard', [ExcelController::class, 'Mac5_dashboard'])->name('Mac5_dashboard');
    Route::get('/Mac5_export', [ExcelController::class, 'Mac5_export'])->name('Mac5_export');
    Route::get('/Mac5_purchase_order_dashboard', [ExcelController::class, 'Mac5_purchase_order_dashboard'])->name('Mac5_purchase_order_dashboard');
    Route::get('/Mac5_purchase_order_export', [ExcelController::class, 'Mac5_purchase_order_export'])->name('Mac5_purchase_order_export');

    Route::get('/Mac5_no_vat_dashboard', [ExcelController::class, 'Mac5_no_vat_dashboard'])->name('Mac5_no_vat_dashboard');
    Route::get('/Mac5_no_vat_export', [ExcelController::class, 'Mac5_no_vat_export'])->name('Mac5_no_vat_export');

    Route::get('/Mac5_vat_dashboard', [ExcelController::class, 'Mac5_vat_dashboard'])->name('Mac5_vat_dashboard');
    Route::get('/Mac5_vat_export', [ExcelController::class, 'Mac5_vat_export'])->name('Mac5_vat_export');

    Route::get('/Debtor_Code_dashboard', [ExcelController::class, 'Debtor_Code_dashboard'])->name('Debtor_Code_dashboard');
    Route::get('/Debtor_Code_export', [ExcelController::class, 'Debtor_Code_export'])->name('Debtor_Code_export');

    Route::get('/coupons_dashboard', [ExcelController::class, 'coupons_dashboard'])->name('coupons_dashboard');
    Route::get('/coupons_export', [ExcelController::class, 'coupons_export'])->name('coupons_export');
});

Route::prefix('e_sime')->group(function () {
    // E-Sime --------------------------
    Route::get('/OrderAiralo', [EsimeController::class, 'OrderAiralo'])->name('OrderAiralo');
    Route::get('/OrderVacay', [EsimeController::class, 'OrderVacay'])->name('OrderVacay');
});
Route::prefix('hotel')->group(function () {
    // Hotel --------------------------
    Route::get('/hoteluserdashboard', [UserController::class, 'hoteluserdashboard'])->name('hoteluserdashboard');
    Route::get('/addhoteluser', [UserController::class, 'addhoteluser'])->name('addhoteluser');
    Route::post('/post_addhoteluser', [UserController::class, 'post_addhoteluser'])->name('post_addhoteluser');
    Route::get('/edithoteluser/{id}', [UserController::class, 'edithoteluser'])->name('edithoteluser');
    Route::post('/put_updatehoteluser', [UserController::class, 'put_updatehoteluser'])->name('put_updatehoteluser');
    Route::delete('/delete_hoteluser/{id}', [UserController::class, 'delete_hoteluser'])->name('delete_hoteluser');

    Route::get('/dashboardHotel', [ProductController::class, 'dashboardHotel'])->name('dashboardHotel');
    Route::get('/editproductHotel/{id}', [ProductController::class, 'editproductHotel'])->name('editproductHotel');
    Route::get('/addproductHotel/{id}', [ProductController::class, 'addproductHotel'])->name('addproductHotel');
    Route::post('/post_addproductHotel', [ProductController::class, 'post_addproductHotel'])->name('post_addproductHotel');

    Route::get('/order_hotels', [HotelsController::class, 'dashboard_hotels'])->name('order_hotels');
    Route::get('/order_hotels_roomlist/{order_id}', [HotelsController::class, 'dashboard_hotels_order_room'])->name('order_hotels_roomlist');
    Route::post('/cancel-booking/{id}', [HotelsController::class, 'cancel'])->name('cancel_booking');
    Route::get('/order_hotel/exportExcel', [HotelsController::class, 'exportExcel'])->name('order_hotel.exportExcel');

});
Route::prefix('rewards')->group(function () {
    Route::get('/rewards_dashboard', [RewardsController::class, 'rewards_dashboard'])->name('rewards_dashboard');
    Route::get('/rewards_add', [RewardsController::class, 'rewards_add'])->name('rewards_add');
    Route::get('/rewards_edit/{id}', [RewardsController::class, 'rewards_edit'])->name('rewards_edit');
    Route::delete('/delete_rewards/{id}', [RewardsController::class, 'delete_rewards'])->name('delete_rewards');

    Route::post('/post_rewards_add', [RewardsController::class, 'post_rewards_add'])->name('post_rewards_add');
    Route::post('/post_rewards_edit', [RewardsController::class, 'post_rewards_edit'])->name('post_rewards_edit');

    Route::post('/post_update_status_admin', [RewardsController::class, 'post_update_status_admin'])->name('post_update_status_admin');
    Route::post('/post_update_status_dev', [RewardsController::class, 'post_update_status_dev'])->name('post_update_status_dev');
    Route::post('/post_status_pic', [RewardsController::class, 'post_status_pic'])->name('post_status_pic');

    Route::get('/eki_dashboard', [RewardsController::class, 'eki_dashboard'])->name('eki_dashboard');
    Route::get('/eki_add', [RewardsController::class, 'eki_add'])->name('eki_add');
    Route::get('/eki_edit/{id}', [RewardsController::class, 'eki_edit'])->name('eki_edit');

    Route::post('/post_eki_add', [RewardsController::class, 'post_eki_add'])->name('post_eki_add');
    Route::post('/post_eki_edit', [RewardsController::class, 'post_eki_edit'])->name('post_eki_edit');
    Route::delete('/delete_eki/{id}', [RewardsController::class, 'delete_eki'])->name('delete_eki');

    Route::get('/stamp_check_dashboard', [RewardsController::class, 'stamp_check_dashboard'])->name('stamp_check_dashboard');
    Route::get('/stamp_check_edit/{id}', [RewardsController::class, 'stamp_check_edit'])->name('stamp_check_edit');
    Route::post('/post_stamp_verification_edit', [RewardsController::class, 'post_stamp_verification_edit'])->name('post_stamp_verification_edit');

    Route::post('/post_eki_status_pic', [RewardsController::class, 'post_status_pic'])->name('post_eki_status_pic');

    Route::get('/users_ranking_dashboard', [RewardsController::class, 'users_ranking_dashboard'])->name('users_ranking_dashboard');
    Route::get('/users_ranking_add', [RewardsController::class, 'users_ranking_add'])->name('users_ranking_add');
    Route::get('/ranking_edit/{id}', [RewardsController::class, 'ranking_edit'])->name('ranking_edit');
    Route::delete('/delete_users_ranking/{id}', [RewardsController::class, 'delete_users_ranking'])->name('delete_users_ranking');

    Route::post('/post_ranking_add', [RewardsController::class, 'post_ranking_add'])->name('post_ranking_add');
    Route::post('/post_ranking_edit', [RewardsController::class, 'post_ranking_edit'])->name('post_ranking_edit');

    Route::get('/stamp_check_dashboard', [RewardsController::class, 'stamp_check_dashboard'])->name('stamp_check_dashboard');
    Route::get('/stamp_check_edit/{id}', [RewardsController::class, 'stamp_check_edit'])->name('stamp_check_edit');



});

Route::prefix('GroupProduct')->group(function () {
    Route::get('/dashboardGroupProduct', [GroupProductionController::class, 'dashboardGroupProduct'])->name('dashboardGroupProduct');
    Route::get('/addGroupProduct', [GroupProductionController::class, 'addGroupProduct'])->name('addGroupProduct');
    Route::get('/editGroupProduct/{id}', [GroupProductionController::class, 'editGroupProduct'])->name('editGroupProduct');


    Route::post('/post_addGroupProduct', [GroupProductionController::class, 'post_addGroupProduct'])->name('post_addGroupProduct');
    Route::post('/post_editGroupProduct', [GroupProductionController::class, 'post_editGroupProduct'])->name('post_editGroupProduct');


});

Route::prefix('Log')->group(function () {
    Route::get('/dashboard_price_product', [LogController::class, 'dashboard_price_product'])->name('dashboard_price_product');
    Route::get('/dashboard_price_product_step2', [LogController::class, 'dashboard_price_product_step2'])->name('dashboard_price_product_step2');

    Route::post('/export-excel', [LogController::class, 'exportExcel'])->name('export_excel');

});

Route::prefix('Coupon')->group(function () {
    Route::get('/dashboard_coupon', [CouponController::class, 'dashboard_coupon'])->name('dashboard_coupon');
    Route::get('/dashboard_category', [CouponController::class, 'dashboard_category'])->name('dashboard_category');
    Route::get('/add_coupon', [CouponController::class, 'add_coupon'])->name('add_coupon');
    Route::get('/add_category', [CouponController::class, 'add_category'])->name('add_category');
    Route::get('/edit_coupon/{id}', [CouponController::class, 'edit_coupon'])->name('edit_coupon');
    Route::get('/edit_category/{id}', [CouponController::class, 'edit_category'])->name('edit_category');
    Route::get('/delete_category/{id}', [CouponController::class, 'delete_category'])->name('delete_category');
    // Route::delete('/delete_coupon/{id}', [CouponController::class, 'delete_coupon'])->name('delete_coupon');
    Route::post('/delete_coupon/{id}', [CouponController::class, 'delete_coupon'])->name('delete_coupon');
    Route::get('/search_coupon', [CouponController::class, 'search_coupon'])->name('search_coupon');
    Route::post('/post_add_category', [CouponController::class, 'post_add_category'])->name('post_add_category');
    Route::post('/post_add_coupon', [CouponController::class, 'post_add_coupon'])->name('post_add_coupon');
    Route::post('/post_edit_coupon', [CouponController::class, 'post_edit_coupon'])->name('post_edit_coupon');
    Route::post('/post_edit_category', [CouponController::class, 'post_edit_category'])->name('post_edit_category');
    Route::post('/post_update_category_status',[CouponController::class, 'post_update_category_status'])->name('post_update_category_status');
    Route::post('/post_update_coupons_status',[CouponController::class, 'post_update_coupons_status'])->name('post_update_coupons_status');
    Route::post('/post_update_coupons_status_home',[CouponController::class, 'post_update_coupons_status_home'])->name('post_update_coupons_status_home');

});

Route::prefix('formproduct')->group(function () {
    Route::get('/dashboard', [FormProductController::class, 'dashboard_formproduct'])->name('dashboard_formproduct');
    Route::get('/add_formproduct', [FormProductController::class, 'add_formproduct'])->name('add_formproduct');
    Route::get('/edit_formproduct/{id}', [FormProductController::class, 'edit_formproduct'])->name('edit_formproduct');
    Route::get('/type_form_product', [FormProductController::class, 'type_form_product'])->name('type_form_product');
    Route::get('/type_form_product_step2/{id}', [FormProductController::class, 'type_form_product_step2'])->name('type_form_product_step2');



    Route::post('/post_add_formproduct', [FormProductController::class, 'post_add_formproduct'])->name('post_add_formproduct');
    Route::post('/post_edit_formproduct', [FormProductController::class, 'post_edit_formproduct'])->name('post_edit_formproduct');
    Route::delete('/delete_formproduct/{id}', [FormProductController::class, 'delete_formproduct'])->name('delete_formproduct');

});

Route::prefix('categories')->group(function () {

    //maincategories
    Route::get('maincategories_dashboard', [MainCategoriesController::class, 'maincategories_dashboard'])->name('maincategories_dashboard');
    Route::get('maincategories_add', [MainCategoriesController::class, 'maincategories_add'])->name('maincategories_add');
    Route::get('maincategories_edit/{id}', [MainCategoriesController::class, 'maincategories_edit'])->name('maincategories_edit');

    Route::post('/post_maincategories_add', [MainCategoriesController::class, 'post_maincategories_add'])->name('post_maincategories_add');
    Route::post('/post_maincategories_edit', [MainCategoriesController::class, 'post_maincategories_edit'])->name('post_maincategories_edit');
    Route::delete('/delete_maincategories/{id}', [MainCategoriesController::class, 'delete_maincategories'])->name('delete_maincategories');

    //main sub categories0
    Route::post('/post_mainsubcategories_dashboard0_add', [SettingController::class, 'post_mainsubcategories_dashboard0_add'])->name('post_mainsubcategories_dashboard0_add');
    Route::delete('/post_mainsubcategories_dashboard0_delete/{id}', [SettingController::class, 'post_mainsubcategories_dashboard0_delete'])->name('post_mainsubcategories_dashboard0_delete');
    Route::post('/post_mainsubcategories_dashboard0_edit', [SettingController::class, 'post_mainsubcategories_dashboard0_edit'])->name('post_mainsubcategories_dashboard0_edit');

    //main sub categories1
    Route::get('mainsubcategories_dashboard1', [SettingController::class, 'mainsubcategories_dashboard1'])->name('mainsubcategories_dashboard1');
    Route::get('mainsubcategories_dashboard1_add', [SettingController::class, 'mainsubcategories_dashboard1_add'])->name('mainsubcategories_dashboard1_add');
    Route::get('mainsubcategories_dashboard1_edit/{id}', [SettingController::class, 'mainsubcategories_dashboard1_edit'])->name('mainsubcategories_dashboard1_edit');

    Route::post('/post_mainsubcategories_dashboard1_add', [SettingController::class, 'post_mainsubcategories_dashboard1_add'])->name('post_mainsubcategories_dashboard1_add');
    Route::post('/post_mainsubcategories_dashboard1_edit', [SettingController::class, 'post_mainsubcategories_dashboard1_edit'])->name('post_mainsubcategories_dashboard1_edit');
    Route::delete('/delete_mainsubcategories_dashboard1/{id}', [SettingController::class, 'delete_mainsubcategories_dashboard1'])->name('delete_mainsubcategories_dashboard1');

    //main sub categories2
    Route::get('mainsubcategories_dashboard2', [SettingController::class, 'mainsubcategories_dashboard2'])->name('mainsubcategories_dashboard2');
    Route::get('mainsubcategories_dashboard2_add', [SettingController::class, 'mainsubcategories_dashboard2_add'])->name('mainsubcategories_dashboard2_add');
    Route::get('mainsubcategories_dashboard2_edit/{id}', [SettingController::class, 'mainsubcategories_dashboard2_edit'])->name('mainsubcategories_dashboard2_edit');

    Route::post('/post_mainsubcategories_dashboard2_add', [SettingController::class, 'post_mainsubcategories_dashboard2_add'])->name('post_mainsubcategories_dashboard2_add');
    Route::post('/post_mainsubcategories_dashboard2_edit', [SettingController::class, 'post_mainsubcategories_dashboard2_edit'])->name('post_mainsubcategories_dashboard2_edit');
    Route::delete('/delete_mainsubcategories_dashboard2/{id}', [SettingController::class, 'delete_mainsubcategories_dashboard2'])->name('delete_mainsubcategories_dashboard2');

    //main sub categories3
    Route::get('mainsubcategories_dashboard3', [SettingController::class, 'mainsubcategories_dashboard3'])->name('mainsubcategories_dashboard3');
    Route::get('mainsubcategories_dashboard3_add', [SettingController::class, 'mainsubcategories_dashboard3_add'])->name('mainsubcategories_dashboard3_add');
    Route::get('mainsubcategories_dashboard3_edit/{id}', [SettingController::class, 'mainsubcategories_dashboard3_edit'])->name('mainsubcategories_dashboard3_edit');

    Route::post('/post_mainsubcategories_dashboard3_add', [SettingController::class, 'post_mainsubcategories_dashboard3_add'])->name('post_mainsubcategories_dashboard3_add');
    Route::post('/post_mainsubcategories_dashboard3_edit', [SettingController::class, 'post_mainsubcategories_dashboard3_edit'])->name('post_mainsubcategories_dashboard3_edit');
    Route::delete('/delete_mainsubcategories_dashboard3/{id}', [SettingController::class, 'delete_mainsubcategories_dashboard3'])->name('delete_mainsubcategories_dashboard3');

    //main sub categories4
    Route::get('mainsubcategories_dashboard4', [SettingController::class, 'mainsubcategories_dashboard4'])->name('mainsubcategories_dashboard4');
    Route::get('mainsubcategories_dashboard4_add', [SettingController::class, 'mainsubcategories_dashboard4_add'])->name('mainsubcategories_dashboard4_add');
    Route::get('mainsubcategories_dashboard4_edit/{id}', [SettingController::class, 'mainsubcategories_dashboard4_edit'])->name('mainsubcategories_dashboard4_edit');

    Route::post('/post_mainsubcategories_dashboard4_add', [SettingController::class, 'post_mainsubcategories_dashboard4_add'])->name('post_mainsubcategories_dashboard4_add');
    Route::post('/post_mainsubcategories_dashboard4_edit', [SettingController::class, 'post_mainsubcategories_dashboard4_edit'])->name('post_mainsubcategories_dashboard4_edit');
    Route::delete('/delete_mainsubcategories_dashboard4/{id}', [SettingController::class, 'delete_mainsubcategories_dashboard4'])->name('delete_mainsubcategories_dashboard4');

    //main sub categories5
    Route::get('mainsubcategories_dashboard5', [SettingController::class, 'mainsubcategories_dashboard5'])->name('mainsubcategories_dashboard5');
    Route::get('mainsubcategories_dashboard5_add', [SettingController::class, 'mainsubcategories_dashboard5_add'])->name('mainsubcategories_dashboard5_add');
    Route::get('mainsubcategories_dashboard5_edit/{id}', [SettingController::class, 'mainsubcategories_dashboard5_edit'])->name('mainsubcategories_dashboard5_edit');

    Route::post('/post_mainsubcategories_dashboard5_add', [SettingController::class, 'post_mainsubcategories_dashboard5_add'])->name('post_mainsubcategories_dashboard5_add');
    Route::post('/post_mainsubcategories_dashboard5_edit', [SettingController::class, 'post_mainsubcategories_dashboard5_edit'])->name('post_mainsubcategories_dashboard5_edit');
    Route::delete('/delete_mainsubcategories_dashboard5/{id}', [SettingController::class, 'delete_mainsubcategories_dashboard5'])->name('delete_mainsubcategories_dashboard5');
});

Route::prefix('order')->group(function () {
    Route::get('order_dashboard', [OrderController::class, 'order_dashboard'])->name('order_dashboard');
    Route::get('order_dashboard_traveler/{id}', [OrderController::class, 'order_dashboard_traveler'])->name('order_dashboard_traveler');
    Route::get('order_dashboard_traveler_v/{id}', [OrderController::class, 'order_dashboard_traveler_v'])->name('order_dashboard_traveler_v');
    Route::get('order_dashboard_traveler_all/{id}', [OrderController::class, 'order_dashboard_traveler_all'])->name('order_dashboard_traveler_all');

    // Route::get('order_dashboard2', [OrderController::class, 'order_dashboard'])->name('order_dashboard');

    Route::get('order_dashboard_all', [OrderController::class, 'order_dashboard_all'])->name('order_dashboard_all');
    Route::get('order_dashboard_voucher', [OrderController::class, 'order_dashboard_voucher'])->name('order_dashboard_voucher');

    Route::get('/editOrder/{id}', [OrderController::class, 'editOrder'])->name('editOrder');
    Route::post('/post_editOrder', [OrderController::class, 'post_editOrder'])->name('post_editOrder');

    Route::post('update_order_email', [OrderController::class, 'update_order_email'])->name('update_order_email');
    Route::post('/add_tracking_number', [OrderController::class, 'addTrackingNumber'])->name('add_tracking_number');
    Route::post('/update_tracking_number_traveler', [OrderController::class, 'updateTrackingNumberTraveler'])->name('update_tracking_number_traveler');
    Route::post('/update_tracking_number', [OrderController::class, 'updateTrackingNumber'])->name('update_tracking_number');
    Route::post('/send_voucher_email', [OrderController::class, 'send_voucher_email'])->name('send_voucher_email');
    Route::post('/send_eticket_email', [OrderController::class, 'send_eticket_email'])->name('send_eticket_email');

    Route::get('order_account_dashboard', [OrderController::class, 'order_account_dashboard'])->name('order_account_dashboard');

    Route::get('orderdashboar_eticket', [OrderController::class, 'orderEticket_dashboard'])->name('orderdashboar_eticket');
    Route::get('currency_daily_list', [OrderController::class, 'currency_daily_list'])->name('currency_daily_list');

    Route::get('/exportExcel', [OrderController::class, 'exportExcel'])->name('exportExcel');
    Route::post('/exportReceipt', [OrderController::class, 'exportReceipt'])->name('export.receipt');
    Route::post("/resend_email", [OrderController::class, 'resend_email'])->name('resend_email');
});

Route::prefix('api')->group(function () {
    Route::get("timestamplinktivitytest/{id}", [ApiController::class, 'timestamplinktivitytest'])->where('id', '.*')->name('timestamplinktivitytest');
    Route::get("timestamplinktivity/{id}", [ApiController::class, 'timestamplinktivity'])->where('id', '.*')->name('timestamplinktivity');
    Route::post("get_order", [ApiController::class, 'get_order'])->name('get_order');
    Route::get("getproductplan/{id}", [ApiController::class, 'getproductplan'])->name('getproductplan');

    Route::post("/uploade_img_profile", [ApiController::class, 'uploade_img_profile'])->name('uploade_img_profile');
    Route::post("/uploade_img_map", [ApiController::class, 'uploade_img_map'])->name('uploade_img_map');
    Route::post("/uploade_products_reviews", [ApiController::class, 'uploade_img_products_reviews'])->name('uploade_products_reviews');
    Route::post("/upload_video_products_reviews", [ApiController::class, 'upload_video_products_reviews'])->name('upload_video_products_reviews');

    Route::post('/download_order_voucher', [OrderController::class, 'download_order_voucher'])->name('download_order_voucher');


    Route::get("getQrCodetourism_trip/{id}", [ApiController::class, 'getQrCodetourism_trip'])->name('getQrCodetourism_trip');
    Route::get("getQrCodeCoupon/{id}", [ApiController::class, 'getQrCodeCoupon'])->name('getQrCodeCoupon');
    Route::get("/generatePDF/{id}", [ApiController::class, 'generatePDF'])->name('generatePDF');

    Route::get('/gallery', [ApiController::class, 'gallery'])->name('gallery');

    Route::get("/test", [ApiController::class, 'test'])->name('test');

    Route::post("/upload_customize_ticket_pdf", [OrderController::class, 'upload_customize_ticket_pdf'])->name('upload_customize_ticket_pdf');
    Route::post("/send_email_customize_ticket_pdf", [OrderController::class, 'send_email_customize_ticket_pdf'])->name('send_email_customize_ticket_pdf');


});

Route::prefix('popular_products')->group(function () {
    Route::get("popular_products_dashboard", [PopularProductController::class, 'popular_products_dashboard'])->name('popular_products_dashboard');
    Route::get("popular_products_add", [PopularProductController::class, 'popular_products_add'])->name('popular_products_add');

    Route::get("popular_trip_dashboard", [PopularProductController::class, 'popular_trip_dashboard'])->name('popular_trip_dashboard');
    Route::get("recommend_trip_dashboard", [PopularProductController::class, 'recommend_trip_dashboard'])->name('recommend_trip_dashboard');


    Route::post("recommend_trip_add", [PopularProductController::class, 'recommend_trip_add'])->name('recommend_trip_add');
    Route::post("popular_trip_add", [PopularProductController::class, 'popular_trip_add'])->name('popular_trip_add');
    Route::post("post_popular_products_add", [PopularProductController::class, 'post_popular_products_add'])->name('post_popular_products_add');

    Route::delete('/deletepopulartrip/{id}', [PopularProductController::class, 'deletepopulartrip'])->name('deletepopulartrip');
    Route::delete('/deletepopular/{id}', [PopularProductController::class, 'deletepopular'])->name('deletepopular');
    Route::delete('/deleterecommendtrip/{id}', [PopularProductController::class, 'deleterecommendtrip'])->name('deleterecommendtrip');


});

Route::prefix('setting')->group(function () {
    Route::get("country_dashboard", [SettingController::class, 'country_dashboard'])->name('country_dashboard');
    Route::get("country_add", [SettingController::class, 'country_add'])->name('country_add');
    Route::get("country_edit/{id}", [SettingController::class, 'country_edit'])->name('country_edit');

    Route::post("post_country_add", [SettingController::class, 'post_country_add'])->name('post_country_add');
    Route::post("update_country", [SettingController::class, 'update_country'])->name('update_country');
    Route::delete('/deletecountry/{id}', [SettingController::class, 'deletecountry'])->name('deletecountry');

    Route::prefix('gallery')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('gallery.index'); // แสดงรายการรูปภาพใน Gallery
        Route::post('/upload', [GalleryController::class, 'upload'])->name('gallery.upload'); // อัปโหลดรูปภาพ
        Route::delete('/delete/{id}', [GalleryController::class, 'delete'])->name('gallery.delete'); // ลบรูปภาพ
    });

});

Route::prefix('package_product')->group(function () {
        Route::get("package_product_dashboard", [PackageProductController::class, 'package_product_dashboard'])->name('package_product_dashboard');
        Route::get("package_product_list/{id}", [PackageProductController::class, 'package_product_list'])->name('package_product_list');
        Route::get("package_product_add", [PackageProductController::class, 'package_product_add'])->name('package_product_add');
        Route::get("package_product_edit/{id}", [PackageProductController::class, 'package_product_edit'])->name('package_product_edit');

        Route::post("post_package_product_edit", [PackageProductController::class, 'post_package_product_edit'])->name('post_package_product_edit');
        Route::post("post_package_product_add", [PackageProductController::class, 'post_package_product_add'])->name('post_package_product_add');
        Route::delete('/delete_package_product/{id}', [PackageProductController::class, 'delete_package_product'])->name('delete_package_product');
        Route::post('/post_package_pic_status_home', [PackageProductController::class, 'post_package_pic_status_home'])->name('post_package_pic_status_home');
        Route::post('/post_update_package_status', [PackageProductController::class, 'post_update_package_status'])->name('post_update_package_status');
        Route::post('/post_update_package_statustomaster', [PackageProductController::class, 'post_update_package_statustomaster'])->name('post_update_package_statustomaster');
});

Route::prefix('trip_planner')->group(function () {
    Route::get("region_trip_dashboard", [TripPlannerController::class, 'region_trip_dashboard'])->name('region_trip_dashboard');


    Route::get("province_trip_dashboard", [TripPlannerController::class, 'province_trip_dashboard'])->name('province_trip_dashboard');
    Route::get("province_trip_add", [TripPlannerController::class, 'province_trip_add'])->name('province_trip_add');
    Route::get("province_trip_edit/{id}", [TripPlannerController::class, 'province_trip_edit'])->name('province_trip_edit');

    Route::post("post_province_trip_add", [TripPlannerController::class, 'post_province_trip_add'])->name('post_province_trip_add');
    Route::post("update_province_trip", [TripPlannerController::class, 'update_province_trip'])->name('update_province_trip');
    Route::delete('/deleteprovince_trip/{id}', [TripPlannerController::class, 'deleteprovince_trip'])->name('deleteprovince_trip');

    Route::get("city_trip_dashboard", [TripPlannerController::class, 'city_trip_dashboard'])->name('city_trip_dashboard');
    Route::get("city_trip_add", [TripPlannerController::class, 'city_trip_add'])->name('city_trip_add');
    Route::get("city_trip_edit/{id}", [TripPlannerController::class, 'city_trip_edit'])->name('city_trip_edit');

    Route::post("post_city_trip_add", [TripPlannerController::class, 'post_city_trip_add'])->name('post_city_trip_add');
    Route::post("update_post_city_trip", [TripPlannerController::class, 'update_post_city_trip'])->name('update_post_city_trip');
    Route::delete('/deletecity_trip/{id}', [TripPlannerController::class, 'deletecity_trip'])->name('deletecity_trip');

    Route::get("attribute_trip_dashboard", [TripPlannerController::class, 'attribute_trip_dashboard'])->name('attribute_trip_dashboard');
    Route::get("attribute_trip", [TripPlannerController::class, 'attribute_trip'])->name('attribute_trip');

    Route::post("post_attribute_trip_add", [TripPlannerController::class, 'post_attribute_trip_add'])->name('post_attribute_trip_add');
    Route::post("post_attribute_trip_edit", [TripPlannerController::class, 'post_attribute_trip_edit'])->name('post_attribute_trip_edit');
    Route::delete('/deleteattribute_trip/{id}', [TripPlannerController::class, 'deleteattribute_trip'])->name('deleteattribute_trip');


    Route::get("tourism_trip_dashboard", [TripPlannerController::class, 'tourism_trip_dashboard'])->name('tourism_trip_dashboard');
    Route::get("tourism_trip_add", [TripPlannerController::class, 'tourism_trip_add'])->name('tourism_trip_add');
    Route::get("tourism_trip_edit/{id}", [TripPlannerController::class, 'tourism_trip_edit'])->name('tourism_trip_edit');

    Route::post("post_tourism_trip_add", [TripPlannerController::class, 'post_tourism_trip_add'])->name('post_tourism_trip_add');
    Route::post("update_tourism_trip", [TripPlannerController::class, 'update_tourism_trip'])->name('update_tourism_trip');
    Route::delete('/deletetourism_trip/{id}', [TripPlannerController::class, 'deletetourism_trip'])->name('deletetourism_trip');

    Route::get("hotel_trip_dashboard", [TripPlannerController::class, 'hotel_trip_dashboard'])->name('hotel_trip_dashboard');
    Route::get("hotel_trip_add", [TripPlannerController::class, 'hotel_trip_add'])->name('hotel_trip_add');
    Route::get("hotel_trip_edit/{id}", [TripPlannerController::class, 'hotel_trip_edit'])->name('hotel_trip_edit');

    Route::post("post_hotel_trip_add", [TripPlannerController::class, 'post_hotel_trip_add'])->name('post_hotel_trip_add');
    Route::post("update_hotel_trip", [TripPlannerController::class, 'update_hotel_trip'])->name('update_hotel_trip');
    Route::delete('/deletehotel_trip/{id}', [TripPlannerController::class, 'deletehotel_trip'])->name('deletehotel_trip');

    Route::get("travel_type_dashboard", [TripPlannerController::class, 'travel_type_dashboard'])->name('travel_type_dashboard');
    Route::get("travel_type_add", [TripPlannerController::class, 'travel_type_add'])->name('travel_type_add');
    Route::get("travel_type_edit/{id}", [TripPlannerController::class, 'travel_type_edit'])->name('travel_type_edit');

    Route::post("post_travel_type_add", [TripPlannerController::class, 'post_travel_type_add'])->name('post_travel_type_add');
    Route::post("post_travel_type_edit", [TripPlannerController::class, 'post_travel_type_edit'])->name('post_travel_type_edit');

    Route::get("train_station_trip_dashboard", [TripPlannerController::class, 'train_station_trip_dashboard'])->name('train_station_trip_dashboard');
    Route::get("train_station_trip_add", [TripPlannerController::class, 'train_station_trip_add'])->name('train_station_trip_add');
    Route::get("train_station_trip_edit/{id}", [TripPlannerController::class, 'train_station_trip_edit'])->name('train_station_trip_edit');


    Route::post("post_train_station_trip_add", [TripPlannerController::class, 'post_train_station_trip_add'])->name('post_train_station_trip_add');
    Route::post("post_train_station_trip_edit", [TripPlannerController::class, 'post_train_station_trip_edit'])->name('post_train_station_trip_edit');
    Route::delete('/deletetrain_station_trip/{id}', [TripPlannerController::class, 'deletetrain_station_trip'])->name('deletetrain_station_trip');

    Route::get("transport_trip_dashboard", [TripPlannerController::class, 'transport_trip_dashboard'])->name('transport_trip_dashboard');
    Route::get("transport_trip_add", [TripPlannerController::class, 'transport_trip_add'])->name('transport_trip_add');
    Route::get("transport_trip_edit/{id}", [TripPlannerController::class, 'transport_trip_edit'])->name('transport_trip_edit');

    Route::post("transport_trip_edit", [TripPlannerController::class, 'post_transport_trip_edit'])->name('post_transport_trip_edit');
    Route::post("transport_trip_add", [TripPlannerController::class, 'post_transport_trip_add'])->name('post_transport_trip_add');
    Route::delete('/deletetransport_trip/{id}', [TripPlannerController::class, 'deletetransport_trip'])->name('deletetransport_trip');

    Route::get("trip_planner_model_dashboard", [TripPlannerController::class, 'trip_planner_model_dashboard'])->name('trip_planner_model_dashboard');
    Route::get("trip_planner_model_add", [TripPlannerController::class, 'trip_planner_model_add'])->name('trip_planner_model_add');
    Route::get("trip_planner_model_edit/{id}", [TripPlannerController::class, 'trip_planner_model_edit'])->name('trip_planner_model_edit');


    Route::post("post_trip_planner_model_add", [TripPlannerController::class, 'post_trip_planner_model_add'])->name('post_trip_planner_model_add');
    Route::delete('/deletetrip_planner_model/{id}', [TripPlannerController::class, 'deletetrip_planner_model'])->name('deletetrip_planner_model');
    Route::post("post_trip_planner_model_edit", [TripPlannerController::class, 'post_trip_planner_model_edit'])->name('post_trip_planner_model_edit');

    Route::get('/group_detail_edit', [PackageProductController::class, 'group_detail_edit'])->name('group_detail_edit');
    Route::post('/post_group_detail_edit', [PackageProductController::class, 'post_group_detail_edit'])->name('post_group_detail_edit');

    Route::get("trip_planner_model_esim_dashboard", [TripPlannerController::class, 'trip_planner_model_esim_dashboard'])->name('trip_planner_model_esim_dashboard');
    Route::get("trip_planner_model_esim_add", [TripPlannerController::class, 'trip_planner_model_esim_add'])->name('trip_planner_model_esim_add');
    Route::post('/trip_planner_store_esim', [TripPlannerController::class, 'trip_planner_store_esim'])->name('trip_planner_store_esim');

    Route::get("trip_planner_model_esim_edit/{id}", [TripPlannerController::class, 'trip_planner_model_esim_edit'])->name('trip_planner_model_esim_edit');
    Route::put('/trip_planner_model_esim_update/{id}', [TripPlannerController::class, 'trip_planner_model_esim_update'])->name('trip_planner_model_esim_update');
    Route::delete('/trip_planner_model_esim_delete/{id}', [TripPlannerController::class, 'trip_planner_model_esim_delete'])->name('trip_planner_model_esim_delete');

});

Route::prefix('users_view')->group(function () {
    Route::get("users_view_dashboard", [UserController::class, 'users_view_dashboard'])->name('users_view_dashboard');
    Route::get("/users_view_users_order/{id}", [UserController::class, 'users_view_users_order'])->name('users_view_users_order');
    Route::get('/users_view_orderlist/{id}', [UserController::class, 'users_view_orderlist'])->name('users_view_orderlist');
    Route::get("/users_view_recordpoint/{id}", [UserController::class, 'users_view_recordpoint'])->name('users_view_recordpoint');


    // Route::get("userview_add", [UserController::class, 'userview_add'])->name('userview_add');
    // Route::get("userview_edit/{id}", [UserController::class, 'userview_edit'])->name('userview_edit');

    // Route::post("post_userview_add", [UserController::class, 'post_userview_add'])->name('post_userview_add');
    // Route::post("userview_country", [UserController::class, 'update_userview'])->name('update_userview');
    // Route::delete('/deleteuserview/{id}', [UserController::class, 'deleteuserview'])->name('deleteuserview');

});

Route::prefix('users_company')->group(function () {
    Route::get("users_company_dashboard", [UserController::class, 'users_company_dashboard'])->name('users_company_dashboard');

    Route::get("users_company_add", [UserController::class, 'users_company_add'])->name('users_company_add');
    Route::get("users_company_edit/{id}", [UserController::class, 'users_company_edit'])->name('users_company_edit');
    Route::post("update_users_company", [UserController::class, 'update_users_company'])->name('update_users_company');

    Route::post("post_users_company_add", [UserController::class, 'post_users_company_add'])->name('post_users_company_add');
    Route::post("users_company_country", [UserController::class, 'update_users_company'])->name('update_users_company');
    Route::delete('/deleteusers_company/{id}', [UserController::class, 'deleteusers_company'])->name('deleteusers_company');

});

Route::prefix('users_trip')->group(function () {
    Route::get("users_trip_dashboard", [UserController::class, 'users_trip_dashboard'])->name('users_trip_dashboard');
    Route::get("users_trip_list/{id}", [UserController::class, 'users_trip_list'])->name('users_trip_list');
    Route::get("users_trip_list_detail/{id}", [UserController::class, 'users_trip_list_detail'])->name('users_trip_list_detail');
    Route::get("users_trip_product/{id}", [UserController::class, 'users_trip_product'])->name('users_trip_product');
    Route::delete('/deleteusers_trip/{id}', [UserController::class, 'deleteusers_trip'])->name('deleteusers_trip');

});

Route::prefix('rate_point')->group(function () {
    Route::get("rate_point_dashboard", [UserController::class, 'rate_point_dashboard'])->name('rate_point_dashboard');
    Route::get("rate_point_edit/{id}", [UserController::class, 'rate_point_edit'])->name('rate_point_edit');
    Route::post("update_rate_point", [UserController::class, 'update_rate_point'])->name('update_rate_point');
    Route::delete('/deleterate_point/{id}', [UserController::class, 'deleterate_point'])->name('deleterate_point');
});
Route::prefix('record_point')->group(function () {
    Route::get("record_point_dashboard", [UserController::class, 'record_point_dashboard'])->name('record_point_dashboard');
    Route::get("record_point_edit/{id}", [UserController::class, 'record_point_edit'])->name('record_point_edit');
    Route::post("update_record_point", [UserController::class, 'update_record_point'])->name('update_record_point');
    Route::delete('/deleterecord_point/{id}', [UserController::class, 'deleterecord_point'])->name('deleterecord_point');
});


Route::prefix('withdrawals')->group(function () {
    Route::get("withdrawals_dashboard", [UserController::class, 'withdrawals_dashboard'])->name('withdrawals_dashboard');
    Route::get("withdrawals_edit/{id}", [UserController::class, 'withdrawals_edit'])->name('withdrawals_edit');
    Route::post("update_withdrawals", [UserController::class, 'update_withdrawals'])->name('update_withdrawals');
    Route::post('store_withdrawals', [UserController::class, 'storeWithdrawals'])->name('store_withdrawals');
    Route::delete('/deletewithdrawals/{id}', [UserController::class, 'deletewithdrawals'])->name('deletewithdrawals');
});

Route::prefix('banner')->group(function () {
    // Operating API
    Route::post("add_banner_c2b", [BannerController::class, 'add_banner_c2b'])->name('add_banner_c2b');
    Route::put('update_banner_c2b', [BannerController::class, 'update_banner_c2b'])->name('update_banner_c2b');
    Route::delete('delete_banner_c2b/{id}', [BannerController::class, 'delete_banner_c2b'])->name('delete_banner_c2b');
    Route::post("add_youtube_link_c2b", [BannerController::class, 'add_youtube_link_c2b'])->name('add_youtube_link_c2b');
    Route::put('update_youtube_link_c2b', [BannerController::class, 'update_youtube_link_c2b'])->name('update_youtube_link_c2b');
    Route::post("add_youtube_embed_c2b", [BannerController::class, 'add_youtube_embed_c2b'])->name('add_youtube_embed_c2b');
    Route::put('update_youtube_embed_c2b', [BannerController::class, 'update_youtube_embed_c2b'])->name('update_youtube_embed_c2b');
    Route::post("add_tiktok_id_c2b", [BannerController::class, 'add_tiktok_id_c2b'])->name('add_tiktok_id_c2b');
    Route::put('update_tiktok_id_c2b', [BannerController::class, 'update_tiktok_id_c2b'])->name('update_tiktok_id_c2b');
    Route::post("add_item_c2b", [BannerController::class, 'add_item_c2b'])->name('add_item_c2b');
    Route::put('update_item_c2b', [BannerController::class, 'update_item_c2b'])->name('update_item_c2b');

    //Home page
    Route::get("home_page_dashboard", [BannerController::class, 'home_page_dashboard'])->name('home_page_dashboard');
    Route::get("home_page_dashboard_banner_1", [BannerController::class, 'home_page_dashboard_banner_1'])->name('home_page_dashboard_banner_1');
    Route::post("reorder_banner_by_id", [BannerController::class, 'reorder_banner_by_id'])->name('reorder_banner_by_id');
    Route::get("home_page_dashboard_banner_2", [BannerController::class, 'home_page_dashboard_banner_2'])->name('home_page_dashboard_banner_2');
    Route::get("home_page_dashboard_banner_2", [BannerController::class, 'home_page_dashboard_banner_2'])->name('home_page_dashboard_banner_2');
    Route::get("home_page_dashboard_banner_promotions", [BannerController::class, 'home_page_dashboard_banner_promotions'])->name('home_page_dashboard_banner_promotions');
    Route::get("home_page_dashboard_banner_youtube_playlist", [BannerController::class, 'home_page_dashboard_banner_youtube_playlist'])->name('home_page_dashboard_banner_youtube_playlist');
    Route::get("home_page_dashboard_discounts", [BannerController::class, 'home_page_dashboard_discounts'])->name('home_page_dashboard_discounts');
    Route::get("edit_home_page_dashboard_discounts/{id}", [BannerController::class, 'edit_home_page_dashboard_discounts'])->name('edit_home_page_dashboard_discounts');

    //Travel page
    Route::get("travel_page_dashboard", [BannerController::class, 'travel_page_dashboard'])->name('travel_page_dashboard');
    Route::get("travel_page_dashboard_train_banner_1", [BannerController::class, 'travel_page_dashboard_train_banner_1'])->name('travel_page_dashboard_train_banner_1');
    Route::get("travel_page_dashboard_ticket_banner_1", [BannerController::class, 'travel_page_dashboard_ticket_banner_1'])->name('travel_page_dashboard_ticket_banner_1');
    Route::get("travel_page_dashboard_ticket_banner_2", [BannerController::class, 'travel_page_dashboard_ticket_banner_2'])->name('travel_page_dashboard_ticket_banner_2');
    Route::get("travel_page_dashboard_banner_youtube_video", [BannerController::class, 'travel_page_dashboard_banner_youtube_video'])->name('travel_page_dashboard_banner_youtube_video');
    Route::get("travel_page_dashboard_train_usage_review_video", [BannerController::class, 'travel_page_dashboard_train_usage_review_video'])->name('travel_page_dashboard_train_usage_review_video');

    //Attraction page
    Route::get("attraction_page_dashboard", [BannerController::class, 'attraction_page_dashboard'])->name('attraction_page_dashboard');
    Route::get("attraction_page_dashboard_banner_1", [BannerController::class, 'attraction_page_dashboard_banner_1'])->name('attraction_page_dashboard_banner_1');

    //Promotion page
    Route::get("promotion_page_dashboard", [BannerController::class, 'promotion_page_dashboard'])->name('promotion_page_dashboard');
    Route::get("promotion_page_dashboard_banner_1", [BannerController::class, 'promotion_page_dashboard_banner_1'])->name('promotion_page_dashboard_banner_1');
    Route::get("promotion_page_dashboard_promotion", [BannerController::class, 'promotion_page_dashboard_promotion'])->name('promotion_page_dashboard_promotion');

    //Flashsale page
    Route::get("flashsale_page_dashboard", [BannerController::class, 'flashsale_page_dashboard'])->name('flashsale_page_dashboard');
    Route::get("flashsale_page_dashboard_banner_1", [BannerController::class, 'flashsale_page_dashboard_banner_1'])->name('flashsale_page_dashboard_banner_1');

    //Coupon page
    Route::get("coupon_page_dashboard", [BannerController::class, 'coupon_page_dashboard'])->name('coupon_page_dashboard');
    Route::get("coupon_page_dashboard_banner_1", [BannerController::class, 'coupon_page_dashboard_banner_1'])->name('coupon_page_dashboard_banner_1');

    //Onlinefair page
    Route::get("onlinefair_page_dashboard", [BannerController::class, 'onlinefair_page_dashboard'])->name('onlinefair_page_dashboard');
    Route::get("onlinefair_page_dashboard_banner_1", [BannerController::class, 'onlinefair_page_dashboard_banner_1'])->name('onlinefair_page_dashboard_banner_1');

    //Tripplanner page
    Route::get("tripplanner_page_dashboard", [BannerController::class, 'tripplanner_page_dashboard'])->name('tripplanner_page_dashboard');
    Route::get("tripplanner_page_dashboard_banner_1", [BannerController::class, 'tripplanner_page_dashboard_banner_1'])->name('tripplanner_page_dashboard_banner_1');
    Route::get("tripplanner_page_dashboard_banner_2", [BannerController::class, 'tripplanner_page_dashboard_banner_2'])->name('tripplanner_page_dashboard_banner_2');

    // Route::delete('delete_home_banner_image/{id}', [BannerController::class, 'delete_home_banner_image'])->name('delete_home_banner_image');
    // Route::get('home_page_reviews', [BannerController::class, 'home_page_reviews'])->name('home_page_reviews');
    // Route::post('add_home_page_reviews', [BannerController::class, 'add_home_page_reviews'])->name('add_home_page_reviews');
    // Route::delete('delete_home_page_reviews/{id}', [BannerController::class, 'delete_home_page_reviews'])->name('delete_home_page_reviews');
    // Route::post("upload_home_page_videos_reviews", [BannerController::class, 'upload_home_page_videos_reviews'])->name('upload_home_page_videos_reviews');
    // Route::delete("delete_home_page_videos_reviews/{id}", [BannerController::class, 'delete_home_page_videos_reviews'])->name('delete_home_page_videos_reviews');
    // Route::post('update_home_page_videos_reviews', [BannerController::class, 'update_home_page_videos_reviews'])->name('update_home_page_videos_reviews');
    // Route::post('upload_home_page_promotion_image', [BannerController::class, 'upload_home_page_promotion_image'])->name('upload_home_page_promotion_image');
    // Route::delete('delete_home_page_promotion_image/{id}', [BannerController::class, 'delete_home_page_promotion_image'])->name('delete_home_page_promotion_image');
    // Route::post('add_home_page_coupons', [BannerController::class, 'add_home_page_coupons'])->name('add_home_page_coupons');
    // Route::delete('delete_home_page_coupons/{id}', [BannerController::class, 'delete_home_page_coupons'])->name('delete_home_page_coupons');
});

Route::prefix('variable')->group(function () {
    Route::get("variable_dashboard", [VariableController::class, 'variable_dashboard'])->name('variable_dashboard');
    Route::post("add_variable", [VariableController::class, 'add_variable'])->name('add_variable');
    Route::post("edit_variable", [VariableController::class, 'edit_variable'])->name('edit_variable');
    Route::delete('delete_variable/{id}', [VariableController::class, 'delete_variable'])->name('delete_variable');
    Route::post('variable/add/{page}', [VariableController::class, 'addVariableToPage'])->name('variable.addToPage');
    Route::get('variables/{page}', [VariableController::class, 'viewVariablesByPage'])->name('view_variables_by_page');
    Route::post('/add-page', [VariableController::class, 'addPage'])->name('add_page');

});

Route::prefix('online_fair')->group(function () {
    Route::get("online_fair_dashboard", [OnlineFairController::class, 'online_fair_dashboard'])->name('online_fair_dashboard');
    Route::get("add_online_fair", [OnlineFairController::class, 'add_online_fair'])->name('add_online_fair');
    Route::post("store_online_fair", [OnlineFairController::class, 'store_online_fair'])->name('store_online_fair');
    Route::post('update_online_fair_status', [OnlineFairController::class, 'update_online_fair_status'])->name('update_online_fair_status');
    Route::get('edit/{id}', [OnlineFairController::class, 'edit_online_fair'])->name('edit_online_fair');
    Route::post('update/{id}', [OnlineFairController::class, 'update_online_fair'])->name('update_online_fair');
    Route::delete('delete/{id}', [OnlineFairController::class, 'delete_online_fair'])->name('delete_online_fair');
});

Route::prefix('article')->group(function () {
    Route::get("article_dashboard", [ArticleController::class, 'article_dashboard'])->name('article_dashboard');
    Route::get("add_article", [ArticleController::class, 'add_article'])->name('add_article');
    Route::post("store_article", [ArticleController::class, 'store_article'])->name('store_article');
    Route::post('update_article_status', [ArticleController::class, 'update_article_status'])->name('update_article_status');
    Route::get("edit_article/{id}", [ArticleController::class, 'edit_article'])->name('edit_article');
    Route::post('update_article/{id}', [ArticleController::class, 'update_article'])->name('update_article');
    Route::delete('delete_article/{id}', [ArticleController::class, 'delete_article'])->name('delete_article');

    Route::get("article_website_template", [ArticleController::class, 'article_website_template'])->name('article_website_template');
    Route::post('store_article_website_index_section', [ArticleController::class, 'store_article_website_index_section'])->name('store_article_website_index_section');
});

Route::prefix('discount_code')->group(function () {
    Route::get("discount_code_dashboard", [DiscountCodeController::class, 'discount_code_dashboard'])->name('discount_code_dashboard');
    Route::post('store_discount_code', [DiscountCodeController::class, 'store_discount_code'])->name('store_discount_code');
    Route::put('update_discount_code', [DiscountCodeController::class, 'update_discount_code'])->name('update_discount_code');
    Route::delete('delete_discount_code/{id}', [DiscountCodeController::class, 'delete_discount_code'])->name('delete_discount_code');

});

Route::prefix('ai')->group(function () {
    Route::get("scraper_page", [AIController::class, 'scraper_page'])->name('scraper_page');
    Route::post('post_scrape', [AIController::class, 'post_scrape'])->name('post_scrape');
    Route::get("package_chat_dachboard", [AIController::class, 'package_chat_dachboard'])->name('package_chat_dachboard');
    Route::get("add_package_chat", [AIController::class, 'add_package_chat'])->name('add_package_chat');
    Route::get("editpackage_chat/{id}", [AIController::class, 'editpackage_chat'])->name('editpackage_chat');
    Route::get("setline", [AIController::class, 'setline'])->name('setline');

    Route::get("product_data_dashboard", [AIController::class, 'product_data_dashboard'])->name('product_data_dashboard');
    Route::get("edit_product_data/{id}" , [AIController::class, 'edit_product_data'])->name("edit_product_data");
    Route::post("post_edit_product_data" , [AIController::class, 'post_edit_product_data'])->name('post_edit_product_data');




    Route::post("post_add_package_chat", [AIController::class, 'post_add_package_chat'])->name('post_add_package_chat');
    Route::post("post_edit_package_chat", [AIController::class, 'post_edit_package_chat'])->name('post_edit_package_chat');
    Route::post('/remove_package_chat_image', [AIController::class, 'remove_package_chat_image'])->name('remove_package_chat_image');

    Route::post('/post_add_setline', [AIController::class, 'post_add_setline'])->name('post_add_setline');

});
Route::prefix('hotel_hokuto')->group(function () {
    Route::get("hotel_hokuto_dashboard", [HotelHokutoController::class, 'hotel_hokuto_dashboard'])->name('hotel_hokuto_dashboard');
    Route::get("add_hotel_hokuto/{id}", [HotelHokutoController::class, 'add_hotel_hokuto'])->name('add_hotel_hokuto');
    Route::get("addproductHotel", [HotelHokutoController::class, 'addproductHotel'])->name('addproductHotel');
    Route::post("post_productHotel", [HotelHokutoController::class, 'post_productHotel'])->name('post_productHotel');
    Route::post("post_add_hotel_hokuto", [HotelHokutoController::class, 'post_add_hotel_hokuto'])->name('post_add_hotel_hokuto');
    Route::post("post_hotel_hakuto_add", [HotelHokutoController::class, 'post_hotel_hakuto_add'])->name('post_hotel_hakuto_add');
    Route::post("post_hotel_hakuto_edit", [HotelHokutoController::class, 'post_hotel_hakuto_edit'])->name('post_hotel_hakuto_edit');
    Route::post('update_hotel_hokuto', [HotelHokutoController::class, 'update_hotel_hokuto'])->name('update_hotel_hokuto');
    Route::delete('delete_hotel_hokuto/{id}', [HotelHokutoController::class, 'delete_hotel_hokuto'])->name('delete_hotel_hokuto');

    Route::get("attraction_dashboard", [HotelHokutoController::class, 'attraction_dashboard'])->name('attraction_dashboard');
    Route::get("attraction_add", [HotelHokutoController::class, 'attraction_add'])->name('attraction_add');
    Route::get("attraction_edit/{id}", [HotelHokutoController::class, 'attraction_edit'])->name('attraction_edit');
    Route::post("post_attraction_add", [HotelHokutoController::class, 'post_attraction_add'])->name('post_attraction_add');
    Route::post("post_attraction_edit/{id}", [HotelHokutoController::class, 'post_attraction_edit'])->name('post_attraction_edit');
    Route::delete('attraction_delete/{id}', [HotelHokutoController::class, 'attraction_delete'])->name('attraction_delete');
    Route::get("attraction_list/{id}", [HotelHokutoController::class, 'attraction_list'])->name('attraction_list');
});

// Image deletion routes
Route::post('/delete-cover-image', [ImageController::class, 'deleteCoverImage'])->name('delete.cover.image');
Route::post('/delete-plan-image', [ImageController::class, 'deletePlanImage'])->name('delete.plan.image');




// Route::get('/test', [ApiController::class, 'test'])->name('test');
// Route::get('/test2', [ApiController::class, 'test2'])->name('test2');


