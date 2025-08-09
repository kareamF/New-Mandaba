"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.outputs, function (output) {
                return (
                    (!filter.recipe ||
                        output.recipe
                            .toLowerCase()
                            .includes(filter.recipe.toLowerCase())) &&
                    (!filter.category ||
                        output.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.sub_category ||
                        output.sub_category
                            .toLowerCase()
                            .includes(filter.sub_category.toLowerCase())) &&
                    (!filter.quantity ||
                        output.quantity
                            .toLowerCase()
                            .includes(filter.quantity.toLowerCase())) &&
                    (!filter.price ||
                        output.price
                            .toLowerCase()
                            .includes(filter.price.toLowerCase())) &&
                    (!filter.unit_price ||
                        output.unit_price
                            .toLowerCase()
                            .includes(filter.unit_price.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingoutput) {
            this.outputs.push(insertingoutput);
        },

        updateItem: function (updatingoutput) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingoutput) {
            var outputIndex = $.inArray(deletingoutput, this.outputs);
            if (outputIndex > -1) this.outputs.splice(outputIndex, 1);
        },
    };

    window.db = db;

    db.outputs = [
        {
            date: "2025-07-25",
            invoiceNo: "INV-20250725-001",
            customerName: "Ali Fathy",
            location: "Cairo Branch",
            paymentStatus: "Paid",
            totalAmount: 1500,
            totalPaid: 1500,
            totalRemaining: 0,
        },
        {
            date: "2025-07-24",
            invoiceNo: "INV-20250724-002",
            customerName: "Lina Mahmoud",
            location: "Alex Branch",
            paymentStatus: "Partial",
            totalAmount: 1200,
            totalPaid: 800,
            totalRemaining: 400,
        },
        {
            date: "2025-07-23",
            invoiceNo: "INV-20250723-003",
            customerName: "Tarek Youssef",
            location: "Giza Branch",
            paymentStatus: "Unpaid",
            totalAmount: 950,
            totalPaid: 0,
            totalRemaining: 950,
        },
    ];
})();
