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
            date: "2025-07-26",
            product: "Laptop",
            location: "Warehouse A",
            inventory: "Electronics",
            quantity: 5,
            price: 1200,
            note: "Urgent delivery",
        },
        {
            date: "2025-07-25",
            product: "Mouse",
            location: "Warehouse B",
            inventory: "Accessories",
            quantity: 20,
            price: 15,
            note: "Urgent delivery",
        },
    ];
})();
