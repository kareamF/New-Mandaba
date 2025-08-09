"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.allpayrolls, function (client) {
                return (
                    (!filter.allpayroll ||
                        allpayroll.allpayroll
                            .toLowerCase()
                            .includes(filter.allpayroll.toLowerCase())) &&
                    (!filter.allpayroll ||
                        allpayroll.allpayroll
                            .toLowerCase()
                            .includes(filter.allpayroll.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.allpayrolls.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.allpayrolls.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.allpayrolls = [
        {
            Employee: "Ahmed Ali",
            Department: "Finance",
            Designation: "Accountant",
            MonthYear: "07/2025",
            RefNo: "REF001",
            TotalAmount: "4500 EGP",
            PaymentStatus: "Paid",
        },
        {
            Employee: "ibrahim Mostafa",
            Department: "HR",
            Designation: "Recruiter",
            MonthYear: "07/2025",
            RefNo: "REF002",
            TotalAmount: "4200 EGP",
            PaymentStatus: "Pending",
        },
    ];
})();
