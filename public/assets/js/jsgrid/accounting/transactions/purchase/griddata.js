"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.purchases, function (purchase) {
                return (
                    (!filter.purchase ||
                        purchase.purchase
                            .toLowerCase()
                            .includes(filter.purchase.toLowerCase())) &&
                    (!filter.purchase ||
                        purchase.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingpurchase) {
            this.purchases.push(insertingpurchase);
        },

        uppurchaseItem: function (updatingpurchase) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingpurchase) {
            var purchaseIndex = $.inArray(deletingpurchase, this.purchases);
            if (purchaseIndex > -1) this.purchases.splice(purchaseIndex, 1);
        },
    };

    window.db = db;

    db.purchases = [
        {
            date: "2025-08-01",
            reference: "REF-1001",
            location: "Cairo Branch",
            supplier: "ABC Suppliers",
            purchase_status: "Received",
            payment_status: "Paid",
            grand_total: "EGP 10,000",
            payment_due: "EGP 0",
            added_by: "Admin",
        },
        {
            date: "2025-08-02",
            reference: "REF-1002",
            location: "Alex Branch",
            supplier: "XYZ Trading",
            purchase_status: "Pending",
            payment_status: "Partial",
            grand_total: "EGP 5,000",
            payment_due: "EGP 2,000",
            added_by: "Kareem",
        },
    ];
})();
