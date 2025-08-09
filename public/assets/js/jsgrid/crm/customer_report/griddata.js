"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.customers, function (customer) {
                return (
                    (!filter.customer ||
                        customer.customer
                            .toLowerCase()
                            .includes(filter.customer.toLowerCase())) &&
                    (!filter.customer ||
                        customer.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingcustomer) {
            this.customers.push(insertingcustomer);
        },

        updateItem: function (updatingcustomer) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingcustomer) {
            var customerIndex = $.inArray(deletingcustomer, this.customers);
            if (customerIndex > -1) this.customers.splice(customerIndex, 1);
        },
    };

    window.db = db;

    db.customers = [
        { converted_by: "Ahmed Hassan", total: 12 },
        { converted_by: "Sara Nabil", total: 8 },
        { converted_by: "System", total: 5 },
    ];
})();
