<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard.dashboard-02');
})->name('dashboard');
//users
// Route::get('/users', function () {
//     return view('dashboard.users.users');
// })->name('users.index');
Route::get('/roles', function () {
    return view('dashboard.users.Roles');
})->name('users.roles');
Route::get('/sales/commission', function () {
    return view('dashboard.users.sales_commission');
})->name('users.sales_commission');
//contacts
Route::get('/suppliers', function () {
    return view('dashboard.contacts.suppliers');
})->name('contacts.suppliers');
Route::get('/customers', function () {
    return view('dashboard.contacts.customers');
})->name('contacts.customers');
Route::get('/customer-group', function () {
    return view('dashboard.contacts.customer_groups');
})->name('contacts.customer_groups');
Route::get('/tags', function () {
    return view('dashboard.contacts.tags');
})->name('contacts.tags');
Route::get('/contacts/import', function () {
    return view('dashboard.contacts.import');
})->name('contacts.import');

Route::get('/products', function () {
    return view('dashboard.products.list');
})->name('products.index');
Route::get('/product/add', function () {
    return view('dashboard.products.add');
})->name('products.add');
Route::prefix('grid')->group(function () {

    Route::get('/lists', function () {
        return view('dashboard.users.grid.users');
    })->name('users.index');
    Route::get('/roles', function () {
        return view('dashboard.users.grid.roles');
    })->name('users.grid.roles');
    Route::get('/sales', function () {
        return view('dashboard.users.grid.sales-agents');
    })->name('users.grid.sales');
    Route::get('/suppliers', function () {
        return view('dashboard.contacts.grid.suppliers');
    })->name('contacts.grid.suppliers');
    Route::get('/customers', function () {
        return view('dashboard.contacts.grid.customers');
    })->name('contacts.grid.customers');
    Route::get('/products', function () {
    return view('dashboard.products.list');
})->name('products.index');
Route::get('/categories', function () {
    return view('dashboard.products.categories');
})->name('categories.index');
Route::get('/variations', function () {
    return view('dashboard.products.variations');
})->name('variations.index');
Route::get('/selling-price-group', function () {
    return view('dashboard.products.sellingPrice');
})->name('sellingPrice.index');
Route::get('/units', function () {
    return view('dashboard.products.units');
})->name('units.index');
Route::get('/brands', function () {
    return view('dashboard.products.brands');
})->name('brands.index');
Route::get('/warranties', function () {
    return view('dashboard.products.warranties');
})->name('warranties.index');
Route::get('/manifacture', function () {
    return view('dashboard.manifacture');
})->name('manifacture');
Route::get('/purchase/list', function () {
    return view('dashboard.purchases.list');
})->name('purchases.list');
Route::get('/purchases/return', function () {
    return view('dashboard.purchases.purchaseReturn');
})->name('purchases.purchaseReturn');
Route::get('/shell/sales', function () {
    return view('dashboard.shell.sales');
})->name('sales.index');
Route::get('/pos', function () {
    return view('dashboard.shell.pos');
})->name('pos.index');
Route::get('/drafts', function () {
    return view('dashboard.shell.drafts');
})->name('drafts.index');
Route::get('/quotations', function () {
    return view('dashboard.shell.quotations');
})->name('quotations.index');
Route::get('/sales_return', function () {
    return view('dashboard.shell.salesReturn');
})->name('salesReturn.index');
Route::get('/shipments', function () {
    return view('dashboard.shell.shipments');
})->name('shipments.index');
Route::get('/discount', function () {
    return view('dashboard.shell.discount');
})->name('discount.index');
Route::get('/inventory', function () {
    return view('dashboard.inventory.index');
})->name('inventory.index');
Route::get('/stock-transfer', function () {
    return view('dashboard.inventory.stock');
})->name('stock.transfer');
Route::get('/stock-adjustment', function () {
    return view('dashboard.inventory.adjustment');
})->name('stock.adjustment');
Route::get('/expenses/index', function () {
    return view('dashboard.expenses.index');
})->name('expenses.index');
Route::get('/expenses/category', function () {
    return view('dashboard.expenses.category');
})->name('category.index');
Route::get('/account/index', function () {
    return view('dashboard.account.index');
})->name('account.index');
Route::get('/account/cash', function () {
    return view('dashboard.account.cash');
})->name('account.cash');
Route::get('/account/report', function () {
    return view('dashboard.account.report');
})->name('account.report');
});
Route::get('/backups', function () {
    return view('dashboard.backup');
})->name('dashboard.backup');
Route::get('/modules', function () {
    return view('dashboard.modules');
})->name('dashboard.modules');
Route::get('/notifications', function () {
    return view('dashboard.notification');
})->name('dashboard.notifications');
Route::get('/crm', function () {
    return view('dashboard.crm');
})->name('dashboard.crm');
Route::get('/hrm', function () {
    return view('dashboard.hrm');
})->name('dashboard.hrm');
Route::get('/accounting', function () {
    return view('dashboard.accounting');
})->name('dashboard.accounting');
Route::get('/clients', function () {
    return view('dashboard.clients');
})->name('connector.clients');
Route::get('/essentials', function () {
    return view('dashboard.essentials');
})->name('dashboard.essentials');
Route::get('/buisness_location', function () {
    return view('dashboard.settings.blocation');
})->name('settings.blocation');
Route::get('/invoice', function () {
    return view('dashboard.settings.invoice');
})->name('settings.invoice');

Route::get('/barcode', function () {
    return view('dashboard.settings.barcode');
})->name('settings.barcode');
Route::get('/printer', function () {
    return view('dashboard.settings.printer');
})->name('settings.printer');
Route::get('/subscribtion', function () {
    return view('dashboard.settings.subscribtion');
})->name('settings.subscribtion');

Route::get('/asset-management', function () {
    return view('dashboard.assets');
})->name('dashboard.assets');

Route::get('/projects', function () {
    return view('dashboard.projects');
})->name('dashboard.projects');

Route::prefix('reports')->group(function () {
    Route::get('/profit', function () {
       return view('dashboard.reports.profit');
    })->name('reports.profit');
    Route::get('/purchase', function () {
       return view('dashboard.reports.purchase');
    })->name('reports.purchase');
        Route::get('/tax', function () {
       return view('dashboard.reports.tax');
    })->name('reports.tax');
    Route::get('/customers', function () {
       return view('dashboard.reports.customers');
    })->name('reports.customers');
    Route::get('/customer_groups', function () {
       return view('dashboard.reports.customer_groups');
    })->name('reports.customer_groups');
    Route::get('/opening_stock', function () {
       return view('dashboard.reports.opening_stock');
    })->name('reports.opening_stock');
    Route::get('/stock_adjustment', function () {
       return view('dashboard.reports.stock_adjustment');
    })->name('reports.stock_adjustment');
    Route::get('/items', function () {
       return view('dashboard.reports.items');
    })->name('reports.items');
    Route::get('/product_purchase', function () {
       return view('dashboard.reports.product_purchase');
    })->name('reports.product_purchase');
    Route::get('/product_sell', function () {
       return view('dashboard.reports.product_sell');
    })->name('reports.product_sell');
    Route::get('/purchase_payment', function () {
       return view('dashboard.reports.purchase_payment');
    })->name('reports.purchase_payment');
    Route::get('/sell_payment', function () {
       return view('dashboard.reports.sell_payment');
    })->name('reports.sell_payment');  
    Route::get('/register', function () {
       return view('dashboard.reports.register');
    })->name('reports.register');    
    Route::get('/repres', function () {
       return view('dashboard.reports.sales_representative');
    })->name('reports.repres');  
    Route::get('/stock', function () {
       return view('dashboard.reports.stock_report');
    })->name('reports.stock');     
});