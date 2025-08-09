"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.expenses, function (expense) {
                return (
                    (!filter.recipe ||
                        expense.recipe
                            .toLowerCase()
                            .includes(filter.recipe.toLowerCase())) &&
                    (!filter.category ||
                        expense.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.sub_category ||
                        expense.sub_category
                            .toLowerCase()
                            .includes(filter.sub_category.toLowerCase())) &&
                    (!filter.quantity ||
                        expense.quantity
                            .toLowerCase()
                            .includes(filter.quantity.toLowerCase())) &&
                    (!filter.price ||
                        expense.price
                            .toLowerCase()
                            .includes(filter.price.toLowerCase())) &&
                    (!filter.unit_price ||
                        expense.unit_price
                            .toLowerCase()
                            .includes(filter.unit_price.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingexpense) {
            this.expenses.push(insertingexpense);
        },

        updateItem: function (updatingexpense) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingexpense) {
            var expenseIndex = $.inArray(deletingexpense, this.expenses);
            if (expenseIndex > -1) this.expenses.splice(expenseIndex, 1);
        },
    };

    window.db = db;

    db.expenses = [
        {
            date: "2025-07-25",
            referenceNo: "EXP-0001",
            expenseCategory: "Utilities",
            location: "Cairo Branch",
            paymentStatus: "Paid",
            totalAmount: 500,
            expenseFor: "Electricity Bill",
            expenseNote: "Paid July electricity",
        },
        {
            date: "2025-07-24",
            referenceNo: "EXP-0002",
            expenseCategory: "Supplies",
            location: "Giza Branch",
            paymentStatus: "Unpaid",
            totalAmount: 1200,
            expenseFor: "Printer Ink",
            expenseNote: "Bulk order of cartridges",
        },
    ];
})();
