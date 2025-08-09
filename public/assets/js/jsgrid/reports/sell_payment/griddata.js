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
            referenceNo: "RCPT-001",
            paidOn: "2025-07-24",
            amount: 1200,
            customer: "Mohamed Tarek",
            customerGroup: "Retail",
            paymentMethod: "Cash",
            sell: "INV-1005",
        },
        {
            referenceNo: "RCPT-002",
            paidOn: "2025-07-25",
            amount: 750,
            customer: "Sara Hassan",
            customerGroup: "Wholesale",
            paymentMethod: "Bank Transfer",
            sell: "INV-1006",
        },
    ];
})();
