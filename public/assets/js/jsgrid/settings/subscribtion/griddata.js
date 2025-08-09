"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.clients, function (client) {
                return (
                    (!filter.category ||
                        client.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.code ||
                        client.code
                            .toLowerCase()
                            .includes(filter.code.toLowerCase())) &&
                    (!filter.description ||
                        client.description
                            .toLowerCase()
                            .includes(filter.description.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.clients.push(insertingClient);
        },
        updateItem: function (updatingClient) {},

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            this.clients.splice(clientIndex, 1);
        },
    };
    window.db = db;
    db.clients = [
        {
            package_name: "Premium Plan",
            start_date: "2025-01-01",
            trial_end_date: "2025-01-15",
            end_date: "2026-01-01",
            price: "$99.00",
            paid_via: "Credit Card",
            transaction_id: "TXN123456789",
            status: "Active",
            created_at: "2025-01-01",
            created_by: "Admin",
        },
        {
            package_name: "Basic Plan",
            start_date: "2024-06-01",
            trial_end_date: "2024-06-14",
            end_date: "2025-06-01",
            price: "$49.00",
            paid_via: "PayPal",
            transaction_id: "TXN987654321",
            status: "Expired",
            created_at: "2024-06-01",
            created_by: "Support",
        },
    ];
})();
