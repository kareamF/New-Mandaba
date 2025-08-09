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
            product: "Laptop",
            sku: "LAP-123",
            description: "15 inch, 16GB RAM",
            purchaseDate: "2025-07-01",
            purchase: "PO-001",
            lotNumber: "LOT-789",
            supplier: "Tech Supplies Inc.",
            purchasePrice: 1000,
            sellDate: "2025-07-20",
            sale: "SO-055",
            customer: "Ahmed Khaled",
            location: "Cairo Branch",
            sellQuantity: 1,
            sellingPrice: 1200,
            subtotal: 1200,
        },
        {
            product: "Mouse",
            sku: "MOU-456",
            description: "Wireless Mouse",
            purchaseDate: "2025-07-05",
            purchase: "PO-002",
            lotNumber: "LOT-790",
            supplier: "Peripheral Zone",
            purchasePrice: 10,
            sellDate: "2025-07-22",
            sale: "SO-056",
            customer: "Mona Tarek",
            location: "Giza Branch",
            sellQuantity: 2,
            sellingPrice: 15,
            subtotal: 30,
        },
    ];
})();
