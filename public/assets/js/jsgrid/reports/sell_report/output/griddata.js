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
            product: "Tablet",
            sku: "TAB-112",
            customerName: "Sara Adel",
            invoiceNo: "INV-3010",
            date: "2025-07-24",
            purchaseRefNo: "PUR-786",
            supplierName: "Smart Supplies Ltd.",
            quantity: 3,
        },
        {
            product: "USB Cable",
            sku: "USB-009",
            customerName: "Youssef Magdy",
            invoiceNo: "INV-3011",
            date: "2025-07-25",
            purchaseRefNo: "PUR-787",
            supplierName: "Cable World",
            quantity: 10,
        },
    ];
})();
