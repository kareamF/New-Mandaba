"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.alls, function (client) {
                return (
                    (!filter.all ||
                        all.all
                            .toLowerCase()
                            .includes(filter.all.toLowerCase())) &&
                    (!filter.all ||
                        all.all
                            .toLowerCase()
                            .includes(filter.all.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.alls.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.alls.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.alls = [
        {
            Date: "2025-07-30",
            Employee: "Kareem Shareef",
            ClockIn: "09:00",
            ClockOut: "17:00",
            WorkDuration: "8h 0m",
            IPAddress: "192.168.1.10",
            Shift: "Morning",
        },
        {
            Date: "2025-07-30",
            Employee: "Sara Mostafa",
            ClockIn: "14:00",
            ClockOut: "22:00",
            WorkDuration: "8h 0m",
            IPAddress: "192.168.1.23",
            Shift: "Evening",
        },
    ];
})();
