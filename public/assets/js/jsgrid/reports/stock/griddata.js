"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.brands, function (brand) {
                return (
                    (!filter.brand ||
                        brand.brand
                            .toLowerCase()
                            .includes(filter.brand.toLowerCase())) &&
                    (!filter.brand ||
                        brand.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingbrand) {
            this.brands.push(insertingbrand);
        },

        updateItem: function (updatingbrand) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingbrand) {
            var brandIndex = $.inArray(deletingbrand, this.brands);
            if (brandIndex > -1) this.brands.splice(brandIndex, 1);
        },
    };

    window.db = db;

    db.brands = [
        {
            sku: "SKU-001",
            product: "Laptop",
            variation: "16GB RAM",
            category: "Electronics",
            location: "Cairo Warehouse",
            inventory: "Main Stock",
            unitSellingPrice: 15000,
            currentStock: 10,
            stockValuePurchase: 120000,
            stockValueSale: 150000,
        },
        {
            sku: "SKU-002",
            product: "Mobile Phone",
            variation: "128GB",
            category: "Mobiles",
            location: "Alex Store",
            inventory: "Display",
            unitSellingPrice: 8000,
            currentStock: 5,
            stockValuePurchase: 35000,
            stockValueSale: 40000,
        },
    ];
})();
