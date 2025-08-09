"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.pays, function (client) {
                return (
                    (!filter.pay ||
                        pay.pay
                            .toLowerCase()
                            .includes(filter.pay.toLowerCase())) &&
                    (!filter.pay ||
                        pay.pay
                            .toLowerCase()
                            .includes(filter.pay.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.pays.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.pays.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.pays = [
        {
            Description: "Late penalty",
            Type: "Deduction",
            Amount: "200 EGP",
            ApplicableDate: "2025-07-25",
            Employee: "Ahmed Ali",
        },
        {
            Description: "Bonus",
            Type: "Allowance",
            Amount: "500 EGP",
            ApplicableDate: "2025-07-30",
            Employee: "Sara Mostafa",
        },
    ];
})();
