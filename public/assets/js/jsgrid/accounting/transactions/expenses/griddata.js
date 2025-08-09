"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.expenses, function (expense) {
                return (
                    (!filter.expense ||
                        expense.expense
                            .toLowerCase()
                            .includes(filter.expense.toLowerCase())) &&
                    (!filter.expense ||
                        expense.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingexpense) {
            this.expenses.push(insertingexpense);
        },

        upexpenseItem: function (updatingexpense) {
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
            date: "2025-08-01",
            reference_no: "EXP-101",
            recurring: "Monthly",
            category: "Utilities",
            sub_category: "Internet",
            location: "Cairo",
            payment_status: "Paid",
            tax: "14%",
            total_amount: "1500 EGP",
            payment_due: "0 EGP",
            expense_for: "IT Department",
            contact: "Ahmed Khaled",
            expense: "August internet bill",
        },
        {
            date: "2025-08-02",
            reference_no: "EXP-102",
            recurring: "One-Time",
            category: "Maintenance",
            sub_category: "Electrical",
            location: "Alexandria",
            payment_status: "Unpaid",
            tax: "10%",
            total_amount: "2500 EGP",
            payment_due: "2500 EGP",
            expense_for: "Admin",
            contact: "Mona Nabil",
            expense: "Fixing office lighting",
        },
    ];
})();
