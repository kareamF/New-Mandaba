"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.clients, function (client) {
                return (
                    (!filter.recipe ||
                        client.recipe
                            .toLowerCase()
                            .includes(filter.recipe.toLowerCase())) &&
                    (!filter.category ||
                        client.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.sub_category ||
                        client.sub_category
                            .toLowerCase()
                            .includes(filter.sub_category.toLowerCase())) &&
                    (!filter.quantity ||
                        client.quantity
                            .toLowerCase()
                            .includes(filter.quantity.toLowerCase())) &&
                    (!filter.price ||
                        client.price
                            .toLowerCase()
                            .includes(filter.price.toLowerCase())) &&
                    (!filter.unit_price ||
                        client.unit_price
                            .toLowerCase()
                            .includes(filter.unit_price.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.clients.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.clients.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.clients = [
        {
            product: "Smartphone",
            sku: "SP-001",
            customerName: "Omar Said",
            contactId: "CUST-101",
            invoiceNo: "INV-4501",
            date: "2025-07-24",
            quantity: 2,
            unitPrice: 250,
            discount: 20,
            tax: 15,
            priceIncTax: 245,
            total: 490,
            paymentMethod: "Credit Card",
        },
        {
            product: "Headphones",
            sku: "HP-104",
            customerName: "Laila Mahmoud",
            contactId: "CUST-102",
            invoiceNo: "INV-4502",
            date: "2025-07-25",
            quantity: 1,
            unitPrice: 80,
            discount: 5,
            tax: 8,
            priceIncTax: 83,
            total: 83,
            paymentMethod: "Cash",
        },
    ];
})();
