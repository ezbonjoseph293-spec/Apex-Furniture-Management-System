
<?php

use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Accountant\DashboardController as AccountantDashboardController;
use App\Http\Controllers\Accountant\PaymentController;
use App\Http\Controllers\Accountant\InvoiceController;
use App\Http\Controllers\Client\ClientController as ClientPortalController;
use App\Http\Controllers\Designer\DesignFileController;
use App\Http\Controllers\Admin\DesignerAssignmentController;
use App\Http\Controllers\Designer\DesignerController;
use App\Http\Controllers\Craftsman\CraftsmanController;
use App\Http\Controllers\Admin\ProductionScheduleController;
use App\Http\Controllers\Sales\OrderController;
use App\Http\Controllers\Admin\MaterialTransactionController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductLineController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\AdminSetupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Public routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// One-time administrator setup
Route::middleware('guest')->group(function () {
    Route::get('/initial-admin-setup', [AdminSetupController::class, 'showSetup'])
        ->name('admin.setup');

    Route::post('/initial-admin-setup', [AdminSetupController::class, 'createAdmin'])
        ->middleware('throttle:3,1');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Role-specific dashboards

// Sales Manager routes
Route::middleware(['auth', 'role:sales_manager'])
    ->prefix('sales')
    ->name('sales.')
    ->group(function () {

        Route::get('/dashboard', [OrderController::class, 'dashboard'])
            ->name('dashboard');

        // Order Management
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
            ->name('orders.edit');

        Route::put('/orders/{order}', [OrderController::class, 'update'])
            ->name('orders.update');

        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.update-status');


        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
    });


    Route::middleware(['auth', 'role:designer'])->group(function () {

        // Designer Dashboard
        Route::get('/designer/dashboard', [DesignerController::class, 'dashboard'])
            ->name('designer.dashboard');

        // Upload Design File
        Route::post('/designer/orders/{order}/design-files', [
            DesignFileController::class,
            'store'
        ])->name('designer.design-files.store');

        // Submit Design for Client Review
        Route::patch('/designer/design-files/{designFile}/submit', [
            DesignFileController::class,
            'submit'
        ])->name('designer.design-files.submit');

    });

    Route::middleware(['auth', 'role:craftsman'])->group(function () {
        Route::get('/craftsman/dashboard', [CraftsmanController::class, 'dashboard'])
            ->name('craftsman.dashboard');

        Route::patch(
            '/craftsman/schedules/{schedule}/status',
            [CraftsmanController::class, 'updateProductionStatus']
        )->name('craftsman.schedules.update-status');

        Route::post(
            '/craftsman/schedules/{schedule}/materials/{allocation}/consume',
            [CraftsmanController::class, 'consumeMaterial']
        )->name('craftsman.materials.consume');

    });

    Route::middleware(['auth', 'role:accountant'])->group(function () {

        // Accountant Dashboard
       Route::get('/accountant/dashboard', [AccountantDashboardController::class, 'index'])
        ->name('accountant.dashboard');

        // Invoice Management
        Route::prefix('accountant/invoices')
            ->name('accountant.invoices.')
            ->group(function () {

                Route::get('/', [InvoiceController::class, 'index'])
                    ->name('index');

                Route::get('/create', [InvoiceController::class, 'create'])
                    ->name('create');

                Route::post('/', [InvoiceController::class, 'store'])
                    ->name('store');

                Route::post('/{invoice}/payments', [PaymentController::class, 'store'])
                    ->name('payments.store');

                Route::get('/{invoice}', [InvoiceController::class, 'show'])
                    ->name('show');
            });

            // Payment Receipts
            Route::get('/accountant/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
                ->name('accountant.payments.receipt');

    });

Route::middleware(['auth', 'role:client'])->group(function () {

    // Client Dashboard
    Route::get('/client/dashboard', [
        ClientPortalController::class,
        'dashboard'
    ])->name('client.dashboard');

    // Approve or Request Changes to a Design
    Route::patch('/client/design-files/{designFile}/review', [
        ClientPortalController::class,
        'reviewDesign'
    ])->name('client.design-files.review');


    // View and print an individual payment receipt
    Route::get('/client/payments/{payment}/receipt', [
        ClientPortalController::class,
        'receipt'
    ])->name('client.payments.receipt');


});


// Administrator routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employees.index');

    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->name('employees.create');

    Route::post('/employees', [EmployeeController::class, 'store'])
        ->name('employees.store');

    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
        ->name('employees.edit');

    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
        ->name('employees.update');

    Route::patch('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
        ->name('employees.toggle-status');

    // Client Management
    Route::get('/clients', [ClientController::class, 'index'])
        ->name('clients.index');

    Route::get('/clients/create', [ClientController::class, 'create'])
        ->name('clients.create');

    Route::post('/clients', [ClientController::class, 'store'])
        ->name('clients.store');

    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])
        ->name('clients.edit');

    Route::put('/clients/{client}', [ClientController::class, 'update'])
        ->name('clients.update');

    Route::patch('/clients/{client}/toggle-status', [ClientController::class, 'toggleStatus'])
        ->name('clients.toggle-status');


    // Product Category Management
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('categories.create');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
        ->name('categories.edit');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::patch('/categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])
        ->name('categories.toggle-status');


    // Product Line Management
    Route::get('/product-lines', [ProductLineController::class, 'index'])
        ->name('product-lines.index');

    Route::get('/product-lines/create', [ProductLineController::class, 'create'])
        ->name('product-lines.create');

    Route::post('/product-lines', [ProductLineController::class, 'store'])
        ->name('product-lines.store');

    Route::get('/product-lines/{productLine}/edit', [ProductLineController::class, 'edit'])
        ->name('product-lines.edit');

    Route::put('/product-lines/{productLine}', [ProductLineController::class, 'update'])
        ->name('product-lines.update');

    Route::patch('/product-lines/{productLine}/toggle-status', [ProductLineController::class, 'toggleStatus'])
        ->name('product-lines.toggle-status');


    // Material Management
    Route::get('/materials', [MaterialController::class, 'index'])
        ->name('materials.index');

    Route::get('/materials/create', [MaterialController::class, 'create'])
        ->name('materials.create');

    Route::post('/materials', [MaterialController::class, 'store'])
        ->name('materials.store');

    Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])
        ->name('materials.edit');

    Route::put('/materials/{material}', [MaterialController::class, 'update'])
        ->name('materials.update');

    Route::patch('/materials/{material}/toggle-status', [MaterialController::class, 'toggleStatus'])
        ->name('materials.toggle-status');


    // Material Stock Transactions
    Route::get('/materials/{material}/transactions', [MaterialTransactionController::class, 'index'])
        ->name('materials.transactions.index');

    Route::get('/materials/{material}/transactions/create', [MaterialTransactionController::class, 'create'])
        ->name('materials.transactions.create');

    Route::post('/materials/{material}/transactions', [MaterialTransactionController::class, 'store'])
        ->name('materials.transactions.store');

    // Production Schedule Management
    Route::get('/production-schedules', [ProductionScheduleController::class, 'index'])
        ->name('production-schedules.index');

    Route::get('/production-schedules/availability', [
        ProductionScheduleController::class,
        'availability'
    ])->name('production-schedules.availability');


    Route::get('/production-schedules/create', [ProductionScheduleController::class, 'create'])
        ->name('production-schedules.create');

    Route::post('/production-schedules', [ProductionScheduleController::class, 'store'])
        ->name('production-schedules.store');

    // Designer Assignment Management
    Route::get('/designer-assignments', [
        DesignerAssignmentController::class,
        'index'
    ])->name('designer-assignments.index');

    Route::put('/designer-assignments/{order}', [
        DesignerAssignmentController::class,
        'update'
    ])->name('designer-assignments.update');

    // Reports
    Route::get('/reports/daily-sales', [ReportController::class, 'dailySales'])
        ->name('reports.daily-sales');

    Route::get('/reports/daily-sales/print', [ReportController::class, 'printDailySales'])
    ->name('reports.daily-sales.print');

    Route::get('/reports/production-pipeline', [ReportController::class, 'productionPipeline'])
        ->name('reports.production-pipeline');

    Route::get('/reports/production-pipeline/print', [
        ReportController::class,
        'printProductionPipeline'
    ])->name('reports.production-pipeline.print');

    Route::get('/reports/production-pipeline/export/{format}', [
        ReportController::class,
        'exportProductionPipeline'
    ])->name('reports.production-pipeline.export');


    Route::get('/reports/unpaid-invoices', [ReportController::class, 'unpaidInvoices'])
        ->name('reports.unpaid-invoices');

    Route::get('/reports/unpaid-invoices/print', [
        ReportController::class,
        'printUnpaidInvoices'
    ])->name('reports.unpaid-invoices.print');


    Route::get('/reports/unpaid-invoices/export/{format}', [
        ReportController::class,
        'exportUnpaidInvoices'
    ])->name('reports.unpaid-invoices.export');


    Route::get('/reports/monthly-revenue', [ReportController::class, 'monthlyRevenue'])
        ->name('reports.monthly-revenue');

    Route::get('/reports/monthly-revenue/print', [
        ReportController::class,
        'printMonthlyRevenue'
    ])->name('reports.monthly-revenue.print');

    Route::get('/reports/monthly-revenue/export/{format}', [
        ReportController::class,
        'exportMonthlyRevenue'
    ])->name('reports.monthly-revenue.export');



    Route::get('/reports/daily-sales/export/{format}', [
        ReportController::class,
        'exportDailySales'
    ])->name('reports.daily-sales.export');

});

