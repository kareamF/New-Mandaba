"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.payrollgroups, function (client) {
                return (
                    (!filter.payrollgroup ||
                        payrollgroup.payrollgroup
                            .toLowerCase()
                            .includes(filter.payrollgroup.toLowerCase())) &&
                    (!filter.payrollgroup ||
                        payrollgroup.payrollgroup
                            .toLowerCase()
                            .includes(filter.payrollgroup.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.payrollgroups.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.payrollgroups.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.payrollgroups = [
        {
            Name: "Invoice #1234",
            Status: "Completed",
            PaymentStatus: "Paid",
            GrossAmount: "10,500 EGP",
            AddedBy: "Admin",
            Location: "Cairo",
            CreatedAt: "2025-07-29",
        },
        {
            Name: "Invoice #1235",
            Status: "Pending",
            PaymentStatus: "Unpaid",
            GrossAmount: "7,200 EGP",
            AddedBy: "Ahmed",
            Location: "Alexandria",
            CreatedAt: "2025-07-30",
        },
    ];
})();
