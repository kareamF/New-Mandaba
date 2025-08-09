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
            product: "Monitor",
            sku: "MON-789",
            supplier: "Visual Tech",
            referenceNo: "ADJ-2025-001",
            date: "2025-07-20",
            quantity: 3,
            totalUnitAdjusted: 2,
            unitPurchasePrice: 150,
            subtotal: 300,
        },
        {
            product: "Keyboard",
            sku: "KEY-321",
            supplier: "Key Masters",
            referenceNo: "ADJ-2025-002",
            date: "2025-07-22",
            quantity: 5,
            totalUnitAdjusted: 1,
            unitPurchasePrice: 25,
            subtotal: 25,
        },
    ];
})();
