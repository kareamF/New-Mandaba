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
            customerGroup: "customer Group.",
            totalSale: 10000,
        },
    ];
})();
