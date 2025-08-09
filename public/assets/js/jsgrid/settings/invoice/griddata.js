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
            name: "Default Scheme",
            prefix: "INV",
            numbering_type: "Sequential",
            start_from: "1000",
            invoice_count: 57,
            digit_count: 5,
        },
        {
            name: "POS Scheme",
            prefix: "POS",
            numbering_type: "Random",
            start_from: "200",
            invoice_count: 22,
            digit_count: 4,
        },
    ];
})();
