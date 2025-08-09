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
            openTime: "2025-07-25 09:00",
            closeTime: "2025-07-25 17:00",
            location: "Main Branch",
            user: "Ahmed Nabil",
            totalCardSlips: 10,
            totalCheques: 3,
            totalCash: 2500,
            totalBankTransfer: 1500,
            totalAdvancePayment: 200,
            custom1: 100,
            custom2: 0,
            custom3: 50,
            custom4: 0,
            custom5: 0,
            custom6: 0,
            custom7: 0,
            otherPayments: 30,
            total: 4380,
        },
    ];
})();
