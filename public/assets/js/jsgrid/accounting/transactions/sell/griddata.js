"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.sells, function (sell) {
                return (
                    (!filter.sell ||
                        sell.sell
                            .toLowerCase()
                            .includes(filter.sell.toLowerCase())) &&
                    (!filter.sell ||
                        sell.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingsell) {
            this.sells.push(insertingsell);
        },

        upsellItem: function (updatingsell) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingsell) {
            var sellIndex = $.inArray(deletingsell, this.sells);
            if (sellIndex > -1) this.sells.splice(sellIndex, 1);
        },
    };

    window.db = db;

    db.sells = [
        {
            date: "2025-08-01",
            invoice_no: "INV-001",
            customer_name: "Ahmed Mostafa",
            contact_number: "01012345678",
            location: "Cairo Branch",
            payment_status: "Paid",
            payment_method: "Cash",
            total_amount: "EGP 1,000",
            total_paid: "EGP 1,000",
            sell_return_due: "EGP 0",
            added_by: "Admin",
            sell_note: "Urgent delivery",
            staff_note: "Handled by Ali",
        },
        {
            date: "2025-08-02",
            invoice_no: "INV-002",
            customer_name: "Mona Hassan",
            contact_number: "01198765432",
            location: "Alex Office",
            payment_status: "Partial",
            payment_method: "Card",
            total_amount: "EGP 2,500",
            total_paid: "EGP 1,500",
            sell_return_due: "EGP 1,000",
            added_by: "Manager",
            sell_note: "",
            staff_note: "Follow up on balance",
        },
    ];
})();
