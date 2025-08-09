"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.pps, function (pp) {
                return (
                    (!filter.pp ||
                        pp.pp
                            .toLowerCase()
                            .includes(filter.pp.toLowerCase())) &&
                    (!filter.pp ||
                        pp.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingpp) {
            this.pps.push(insertingpp);
        },

        upppItem: function (updatingpp) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingpp) {
            var ppIndex = $.inArray(deletingpp, this.pps);
            if (ppIndex > -1) this.pps.splice(ppIndex, 1);
        },
    };

    window.db = db;

    db.pps = [
        {
            date: "2025-08-03",
            payment_ref: "PAY-1001",
            invoice_ref: "INV-2001",
            amount: "EGP 2,500",
            payment_type: "Credit Card",
            description: "Advance payment",
        },
        {
            date: "2025-08-05",
            payment_ref: "PAY-1002",
            invoice_ref: "INV-2003",
            amount: "EGP 3,000",
            payment_type: "Cash",
            description: "Partial payment",
        },
    ];
})();
