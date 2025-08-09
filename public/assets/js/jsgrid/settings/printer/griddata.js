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
            printer_name: "HP Thermal 420",
            connection_type: "Network",
            capability_profile: "Simple",
            characters_per_line: 42,
            ip_address: "192.168.1.50",
            port: 9100,
            path: "/dev/usb/lp0",
        },
        {
            printer_name: "Epson L90",
            connection_type: "USB",
            capability_profile: "Standard",
            characters_per_line: 48,
            ip_address: "192.168.1.51",
            port: 9101,
            path: "/dev/usb/lp1",
        },
    ];
})();
