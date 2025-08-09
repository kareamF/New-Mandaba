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
            name: "Main Branch",
            location_id: "LOC001",
            landmark: "Near Central Park",
            city: "Cairo",
            zip_code: "12345",
            state: "Cairo",
            country: "Egypt",
            price_group: "Default",
            invoice_scheme: "Standard",
            invoice_layout_pos: "POS Layout A",
            invoice_layout_sale: "Sale Layout B",
        },
    ];
})();
