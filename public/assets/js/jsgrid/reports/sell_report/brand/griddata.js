"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.brands, function (brand) {
                return (
                    (!filter.recipe ||
                        brand.recipe
                            .toLowerCase()
                            .includes(filter.recipe.toLowerCase())) &&
                    (!filter.category ||
                        brand.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.sub_category ||
                        brand.sub_category
                            .toLowerCase()
                            .includes(filter.sub_category.toLowerCase())) &&
                    (!filter.quantity ||
                        brand.quantity
                            .toLowerCase()
                            .includes(filter.quantity.toLowerCase())) &&
                    (!filter.price ||
                        brand.price
                            .toLowerCase()
                            .includes(filter.price.toLowerCase())) &&
                    (!filter.unit_price ||
                        brand.unit_price
                            .toLowerCase()
                            .includes(filter.unit_price.toLowerCase()))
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
            brand: "Samsung",
            currentStock: 120,
            totalUnitSold: 380,
            total: 500,
        },
        {
            brand: "Logitech",
            currentStock: 60,
            totalUnitSold: 140,
            total: 200,
        },
    ];
})();
