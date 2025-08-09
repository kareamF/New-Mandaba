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
            contact_id: "C001",
            name: "Ahmed Ali",
            mobile: "0123456789",
            email: "ahmed@example.com",
            source: "Website",
            last_follow_up: "2025-07-20",
            upcoming_follow_up: "2025-08-01",
            life_stage: "Lead",
            assigned_to: "Sales Team A",
            address: "Cairo, Egypt",
            tax_number: "123456789",
            added_on: "2025-07-10",
            custom1: "Value 1",
            custom2: "Value 2",
            custom3: "Value 3",
            custom4: "",
            custom5: "",
            custom6: "",
            custom7: "",
            custom8: "",
            custom9: "",
            custom10: "",
        },
    ];
})();
