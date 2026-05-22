<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\campaign_deliveriesController;
use App\Http\Controllers\Admin\campaignsController;
use App\Http\Controllers\Admin\CampManagerController;
use App\Http\Controllers\Admin\CampsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DistributionController;
use App\Http\Controllers\Admin\document_deliveryController;
use App\Http\Controllers\Admin\donorsController;
use App\Http\Controllers\Admin\familiesController;
use App\Http\Controllers\Admin\FamilyDistributionController;
use App\Http\Controllers\Admin\FamilyImportController;
use App\Http\Controllers\Admin\givingsController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ItemsController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\Search_deliveriesController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Home\complanintsController;
use App\Http\Controllers\Home\HomeController;
use Illuminate\Support\Facades\Route;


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


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('complaint/',        [complanintsController::class, 'index'])->name('create');


Route::middleware('auth:admin')->group(function () {
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::group(['prefix' => 'profile',], function () {
            Route::get('profile/{id}', [AdminsController::class, 'edit_profile'])->name('profile');
            // Route::get('edit_profile/{id}', [AdminsController::class, 'edit_profile'])->name('profile.edit');
            Route::put('profile/update/{id}', [AdminsController::class, 'profile_updete'])->name('profile.update');
        });
        Route::group([
            'prefix' => 'complaints',
            'middleware' => ['checkRoles:super_admin']
        ], function () {
            Route::get('/',        action: [complanintsController::class, 'index'])->name('complaints.index');
            Route::post('/AjaxDT',    [complanintsController::class, 'AjaxDT']);
            Route::get('/delete/{id}', [complanintsController::class, 'delete'])->name('complaints.delete');
            Route::get('/feedback/{id}', [complanintsController::class, 'feedback'])->name('complaints.feedback');
            Route::post('/feedback/{id}', [complanintsController::class, 'updateFeedback'])->name('complaints.updateFeedback');
        });



        //categories Routes:
        Route::group(['prefix' => 'categories',  'middleware' => ['checkRoles:super_admin']], function () {
            Route::get('/', action: [CategoriesController::class, 'index'])->name('categories.index');
            Route::post('/AjaxDT', [CategoriesController::class, 'AjaxDT']);
            Route::get('/create', [CategoriesController::class, 'create'])->name('categories.create');
            Route::post('/store', [CategoriesController::class, 'store'])->name('categories.store');
            Route::get('/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');
            Route::post('/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');
            Route::get('/delete/{id}', [CategoriesController::class, 'delete'])->name('categories.delete');
        });


        Route::group(['prefix' => 'admins',  'middleware' => ['checkRoles:super_admin']], function () {
            Route::get('/', action: [AdminsController::class, 'index'])->name('admins.index');
            Route::post('/AjaxDT', action: [AdminsController::class, 'AjaxDT']);
            Route::get('/create', [AdminsController::class, 'create'])->name('admins.create');
            Route::post('/store', [AdminsController::class, 'store'])->name('admins.store');
            Route::get('/edit/{id}', [AdminsController::class, 'edit'])->name('admins.edit');
            Route::post('/update/{id}', [AdminsController::class, 'update'])->name('admins.update');
            Route::get('/delete/{id}', [AdminsController::class, 'delete'])->name('admins.delete');
            Route::get('/show/{id}', [AdminsController::class, 'show'])->name('admins.show');

            //for adopt families
            Route::get('approve-families/', action: [AdminsController::class, 'approve_families'])->name('aprrover-families.index');
            Route::post('/approve-families/AjaxDT', action: [AdminsController::class, 'approve_families_AjaxDT']);
            Route::post('/bulk-family-status', [AdminsController::class, 'bulk_family_status']);
            Route::get('/activate-family/{id}', [AdminsController::class, 'activate_family']);
            Route::get('/family-view/{id}', [AdminsController::class, 'family_view']);
            Route::get('/reject-family/{id}', [AdminsController::class, 'reject_family']);

            Route::get('/get_camps', [AdminsController::class, 'get_camps'])->name('get_camps');
            Route::get('/get_doners', [AdminsController::class, 'get_doners'])->name('get_doners');
        });

        Route::group([
            'prefix' => 'camp-manager',
            'middleware' => ['checkRoles:camp_manager']
        ], function () {

            Route::get('/', [CampManagerController::class, 'dashboard'])->name('camp_manager.dashboard');

            Route::get('/families', [CampManagerController::class, 'families'])->name('camp_manager.families');

            Route::get('/staff', [CampManagerController::class, 'staff'])->name('camp_manager.staff');
        });
        Route::group(['prefix' => 'campaigns',   'middleware' => ['checkRoles:super_admin,camp_manager  ']], function () {
            Route::get('/',        [CampaignsController::class, 'index'])->name('campaigns.index');
            Route::post('/AjaxDT',  [CampaignsController::class, 'AjaxDT']);
            Route::get('/create',  [CampaignsController::class, 'create'])->name('campaigns.create');
            Route::post('/store',  [campaignsController::class, 'store'])->name('campaigns.store');
            Route::get('/edit/{id}',   [CampaignsController::class, 'edit'])->name('campaigns.edit');
            Route::post('/update/{id}', [CampaignsController::class, 'update'])->name('campaigns.update');
            Route::get('/delete/{id}', [CampaignsController::class, 'delete'])->name('campaigns.delete');
            Route::get('/category_quantity/{id}', [CampaignsController::class, 'category_quantity'])->name('category_quantity');
            Route::get('/givings-by-category/{category_id}', [CampaignsController::class, 'byCategory']);
            Route::get('/familiy_quantity/{id}', [CampaignsController::class, 'familiy_quantity'])->name('familiy_quantity');
            Route::post('/preview', [campaignsController::class, 'preview'])
                ->name('campaigns.preview');
            Route::post('/check', [campaignsController::class, 'checkCampaign'])
                ->name('campaigns.check');
            Route::get('/get-items-by-category', [campaignsController::class, 'getItemsByCategory']);
            Route::post('/preview-families', [CampaignsController::class, 'AjaxPreviewFamilies'])
                ->name('campaigns.previewFamilies');
        });




        // Route::group(['prefix' => 'warehouse', 'middleware' => ['checkRoles:super_admin']], function () {

        //     Route::get(
        //         '/{campaign}/camp/{camp}/deliver',
        //         [WarehouseController::class, 'warehouseDeliveryForm']
        //     )->name('warehouse.deliver.form');


        //     Route::post(
        //         '/deliver-store',
        //         [WarehouseController::class, 'storeCampDelivery']
        //     )->name('warehouse.deliver.store');
        // });

        Route::group(['prefix' => 'distribution', 'middleware' => ['checkRoles:super_admin,field_staff']], function () {

            // 1️⃣ عرض الحملات الجاهزة
            Route::get('/', [DistributionController::class, 'index'])
                ->name('distribution.index');
            Route::post('/AjaxDT', [DistributionController::class, 'AjaxDT'])
                ->name('distribution.AjaxDT');

            // 2️⃣ تفاصيل الحملة (المخيمات)
            Route::get('/campaign/{id}', [DistributionController::class, 'show'])
                ->name('distribution.show');

            // 3️⃣ تسليم المخيم
            Route::get('/campaign/{campaign}/camp/{camp}', [DistributionController::class, 'camp'])
                ->name('distribution.camp');

            // 4️⃣ AJAX الأسر داخل المخيم
            Route::post('/campaign/{campaign}/camp/{camp}/families', [DistributionController::class, 'campFamilies'])
                ->name('distribution.camp.families');

            // 5️⃣ تسليم أسرة
            Route::post('/approve-family', [DistributionController::class, 'approveFamily'])
                ->name('distribution.approve.family');

            Route::post(
                '/camp-deliver',
                [DistributionController::class, 'storeCampDelivery']
            )->name('distribution.camp.deliver');

            Route::get('/stats/{campaign}', [DistributionController::class, 'stats']);

            Route::post('/campaign/{id}/camps-dt', [DistributionController::class, 'campsDT'])
                ->name('distribution.camps.dt');
        });


        Route::group(['prefix' => 'camps',  'middleware' => ['checkRoles:super_admin']], function () {
            Route::get('/',        [campsController::class, 'index'])->name('camps.index');
            Route::post('/AjaxDT', action: [campsController::class, 'AjaxDT']);
            Route::get('/show/{id}', [CampsController::class, 'show'])->name('camps.show');
            Route::get('/create',  [campsController::class, 'create'])->name('camps.create');
            Route::post('/store',  [campsController::class, 'store'])->name('camps.store');
            Route::get('/edit/{id}',   [campsController::class, 'edit'])->name('camps.edit');
            Route::post('/update/{id}', [CampsController::class, 'update'])->name('camps.update');
            Route::get('/delete/{id}', [campsController::class, 'delete'])->name('camps.delete');
            Route::get('/export-families-template/{id}', [CampsController::class, 'exportFamiliesTemplate']);
        });


        Route::group(['prefix' => 'families', 'as' => 'families.', 'middleware' => ['checkRoles:super_admin,field_staff']], function () {

            /* ===============================
    | CRUD الأسر
    =============================== */
            Route::get('/', [familiesController::class, 'index'])->name('index');
            Route::post('/AjaxDT', [familiesController::class, 'AjaxDT']);
            Route::get('/create', [familiesController::class, 'create'])->name('create');
            Route::post('/store', [familiesController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [familiesController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [familiesController::class, 'update'])->name('update');
            Route::get('/delete/{id}', [familiesController::class, 'delete'])->name('delete');
            Route::get('/show/{id}', [familiesController::class, 'show'])->name('show');

            /* ===============================
    | الأطفال
    =============================== */
            Route::get(
                '{family}/children/create',
                [familiesController::class, 'createNewChild']
            )->name('children.create');

            Route::post(
                '{family}/children',
                [familiesController::class, 'storeNewChild']
            )->name('children.store');

            /* ===============================
    | الزوجات
    =============================== */
            Route::get(
                '{family}/wives/create',
                [familiesController::class, 'createNewWife']
            )->name('wives.create');

            Route::post(
                '{family}/wives',
                [familiesController::class, 'storeNewWife']
            )->name('wives.store');

            /* ===============================
    | Import Excel
    =============================== */
            Route::prefix('import')
                ->as('import.')
                ->group(function () {

                    Route::get('/', [FamilyImportController::class, 'index'])
                        ->name('index');

                    Route::get('/template', [FamilyImportController::class, 'downloadTemplate'])
                        ->name('template');

                    Route::post('/upload', [FamilyImportController::class, 'upload'])
                        ->name('upload');

                    Route::get('/preview/{import}', [FamilyImportController::class, 'preview'])
                        ->name('preview');

                    Route::post('/execute/{import}', [FamilyImportController::class, 'execute'])
                        ->name('execute');

                    Route::get('/report/{import}', [FamilyImportController::class, 'report'])
                        ->name('report');
                    Route::post('/updated-dt', [FamilyImportController::class, 'updatedRecordsDT'])
                        ->name('updated.dt');
                });
        });


        Route::group(['prefix' => 'givings',  'middleware' => ['checkRoles:super_admin']], function () {
            Route::get('/',        [givingsController::class, 'index'])->name('givings.index');
            Route::post('/AjaxDT', [givingsController::class, 'AjaxDT']);
            Route::get('/create',  [givingsController::class, 'create'])->name('givings.create');
            Route::post('/store',  [givingsController::class, 'store'])->name('givings.store');
            Route::get('/edit/{id}',   [givingsController::class, 'edit'])->name('givings.edit');
            Route::post('/update/{id}', [givingsController::class, 'update'])->name('givings.update');
            Route::get('/delete/{id}', [givingsController::class, 'delete'])->name('givings.delete');
            Route::get('/show/{id}', [givingsController::class, 'show'])->name('givings.show');
            Route::post('/show/AjaxDT/{id}', [givingsController::class, 'AjaxDTShow'])->name('givings.show.ajax');
            Route::get('/pdf/{id}', [givingsController::class, 'exportPdf'])->name('givings.pdf');
        });


        Route::group(['prefix' => 'donors',  'middleware' => ['checkRoles:super_admin']], function () {
            Route::get('/',        [donorsController::class, 'index'])->name('donors.index');
            Route::post('/AjaxDT', action: [donorsController::class, 'AjaxDT']);
            Route::get('/create',  [donorsController::class, 'create'])->name('donors.create');
            Route::post('/store',  [donorsController::class, 'store'])->name('donors.store');
            Route::get('/edit/{id}',   [donorsController::class, 'edit'])->name('donors.edit');
            Route::post('/update/{id}', [donorsController::class, 'update'])->name('donors.update');
            Route::get('/delete/{id}', [donorsController::class, 'delete'])->name('donors.delete');
        });




        Route::group(['prefix' => 'campaign_deliveries', 'middleware' => ['checkRoles:super_admin,field_staff']], function () {

            Route::get('/', [campaign_deliveriesController::class, 'index'])
                ->name('campaign_deliveries.index');

            Route::post('/AjaxDT', [campaign_deliveriesController::class, 'AjaxDT']);

            Route::get('/show/{id}', [campaign_deliveriesController::class, 'show'])
                ->name('campaign_deliveries.show');

            // 🔥 خليها (تقارير)
            Route::get('/Search', [campaign_deliveriesController::class, 'Search'])
                ->name('campaign_deliveries.Search');

            Route::post('/Search-AjaxDT', [campaign_deliveriesController::class, 'Search_AjaxDT']);

            // 🔥 camps
            Route::post(
                '/campaign-deliveries/{id}/camps',
                [campaign_deliveriesController::class, 'campsAjax']
            )
                ->name('campaign.camps.ajax');
        });

        Route::group(['prefix' => 'family_distribution', 'middleware' => ['checkRoles:super_admin,field_staff']], function () {

            Route::get(
                '/{campaign_id}/camp/{camp_id}',
                [FamilyDistributionController::class, 'campFamiliesIndex']
            )->name('campaign.camp.families');

            // 🔥
            Route::post(
                '/AjaxDT',
                [FamilyDistributionController::class, 'campFamiliesAjaxDTIndex']
            );

            Route::post(
                '/deliver',
                [FamilyDistributionController::class, 'deliverFamilies']
            )->name('campaign.families.deliver');

            Route::post(
                '/fail',
                [FamilyDistributionController::class, 'markIncomplete']
            )->name('campaign.families.fail');

            Route::get(
                '/stats',
                [FamilyDistributionController::class, 'campFamiliesStats']
            )->name('campaign.families.state');

            Route::post('/fail', [FamilyDistributionController::class, 'failFamilies'])
                ->name('campaign.families.fail');

            Route::post('/eligible', [FamilyDistributionController::class, 'eligibleFamilies'])
                ->name('campaign.families.eligible');

            Route::post('/reassign', [FamilyDistributionController::class, 'reassignFamily'])
                ->name('campaign.families.reassign');
            Route::post('/delivery-log-ajax', [FamilyDistributionController::class, 'deliveryLogAjax'])
                ->name('delivery.log.ajax');
        });

        Route::group(['prefix' => 'inventory', 'middleware' => ['checkRoles:super_admin']], function () {

            Route::get('/', [InventoryController::class, 'index'])->name('inventory.index');
            Route::post('/AjaxDT', [InventoryController::class, 'AjaxDT'])->name('inventory.ajax');
            Route::get('/show/{id}', [InventoryController::class, 'show'])->name('inventory.show');
            Route::get('/create',  [InventoryController::class, 'create'])->name('inventory.create');

            Route::post('/withdraw', [InventoryController::class, 'withdraw'])
                ->name('inventory.withdraw');
            Route::get('/get-givings', [InventoryController::class, 'getGivings']);
            Route::get('/stats', [InventoryController::class, 'stats']);
            Route::get('/transaction/{id}', [InventoryController::class, 'showTransaction'])
                ->name('inventory.transaction.show');
            Route::post('/show/AjaxDT/{id}', [InventoryController::class, 'AjaxDTShow'])
                ->name('inventory.show.ajax');
            Route::post('/ledger/AjaxDT/{id}', [InventoryController::class, 'ledgerAjax'])->name('inventory.ledger.ajax');
        });

                Route::group(['prefix' => 'document_delivery', 'middleware' => ['checkRoles:super_admin,media']], function () {

                    Route::get('/', [document_deliveryController::class, 'index'])
                        ->name('document_delevery.index'); // ✅ مهم جداً

                    Route::post('/AjaxDT', [document_deliveryController::class, 'AjaxDT'])
                        ->name('document_delevery.AjaxDT');

                    Route::get('/show/{id}', [document_deliveryController::class, 'show'])
                        ->name('document_delevery.show');

                    Route::post('/store', [document_deliveryController::class, 'store'])
                        ->name('document_delevery.store');
                });



        Route::group(['prefix' => 'reports', 'middleware' => ['checkRoles:super_admin']], function () {

            // 🔹 تقارير المتبرعين
            Route::get('/donors', [ReportController::class, 'donors'])
                ->name('reports.donors');

            Route::get('/donors/show/{id}', [ReportController::class, 'donorDetails'])
                ->name('reports.donor.details');

            Route::post('/donors/details/AjaxDT', [ReportController::class, 'donorDetailsAjax'])
                ->name('reports.donors.details.ajax');

            Route::post('/donors/AjaxDT', [ReportController::class, 'donorsAjax'])
                ->name('reports.donors.ajax');

            Route::get('/reports/donors/pdf/{id}', [ReportController::class, 'donorPdf'])
                ->name('reports.donor.pdf');
            Route::get('/reports/donors/detailed-pdf/{id}', [ReportController::class, 'donorDetailedPdf'])
                ->name('reports.donor.detailed.pdf');

            // 🔹 تقارير الحملات
            Route::get('/campaigns', [ReportController::class, 'campaigns'])
                ->name('reports.campaigns');

            Route::post('/campaigns/AjaxDT', [ReportController::class, 'campaignsAjax'])
                ->name('reports.campaigns.ajax');
            Route::get('/campaigns/{id}', [ReportController::class, 'campaignDetails'])
                ->name('reports.campaigns.details');
            Route::get('/campaign/pdf/{campaign}/{camp}', [ReportController::class, 'campaignFamiliesPdf'])
                ->name('campaign.pdf');

            // 🔹 تقارير المخزون
            Route::get('/inventory', [ReportController::class, 'inventory'])
                ->name('reports.inventory');

            Route::post('/inventory/AjaxDT', [ReportController::class, 'inventoryAjax'])
                ->name('reports.inventory.ajax');

            Route::get('/inventory-movements', [ReportController::class, 'inventoryMovements'])
                ->name('reports.inventory.movements');

            Route::post('/inventory-movements/AjaxDT', [ReportController::class, 'inventoryMovementsAjax'])
                ->name('reports.inventory.movements.ajax');

            Route::get('/inventory-movements/pdf', [ReportController::class, 'inventoryMovementsPdf'])
                ->name('reports.inventory.pdf');
        });

        Route::group(['prefix' => 'items', 'middleware' => ['checkRoles:super_admin']], function () {

            Route::get('/',        [ItemsController::class, 'index'])->name('items.index');
            Route::post('/AjaxDT', [ItemsController::class, 'AjaxDT']);

            Route::get('/create',  [ItemsController::class, 'create'])->name('items.create');
            Route::post('/store',  [ItemsController::class, 'store'])->name('items.store');

            Route::get('/edit/{id}',   [ItemsController::class, 'edit'])->name('items.edit');
            Route::post('/update/{id}', [ItemsController::class, 'update'])->name('items.update');

            Route::get('/delete/{id}', [ItemsController::class, 'delete'])->name('items.delete');
        });
    });





    Route::post('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');
});




Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('admin.login');
    Route::post('admin/login', [LoginController::class, 'store'])->name('admin.login.store');
    Route::get('/create',        [complanintsController::class, 'create'])->name('complaints.create');
    Route::post('/store',        [complanintsController::class, 'store'])->name('complaints.store');
});
