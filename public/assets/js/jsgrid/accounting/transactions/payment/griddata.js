"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.payments, function (payment) {
                return (
                    (!filter.payment ||
                        payment.payment
                            .toLowerCase()
                            .includes(filter.payment.toLowerCase())) &&
                    (!filter.payment ||
                        payment.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingpayment) {
            this.payments.push(insertingpayment);
        },

        uppaymentItem: function (updatingpayment) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingpayment) {
            var paymentIndex = $.inArray(deletingpayment, this.payments);
            if (paymentIndex > -1) this.payments.splice(paymentIndex, 1);
        },
    };

    window.db = db;

    db.payments = [
        {
            date: "2025-08-01",
            payment_ref: "PAY-1001",
            invoice_ref: "INV-001",
            amount: "EGP 1,200",
            payment_type: "Bank Transfer",
            description: "Partial payment",
        },
        {
            date: "2025-08-03",
            payment_ref: "PAY-1002",
            invoice_ref: "INV-002",
            amount: "EGP 3,500",
            payment_type: "Cash",
            description: "Full payment",
        },
    ];
})();
