"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.dateattendences, function (client) {
                return (
                    (!filter.dateattendence ||
                        dateattendence.dateattendence
                            .toLowerCase()
                            .includes(filter.dateattendence.toLowerCase())) &&
                    (!filter.dateattendence ||
                        dateattendence.dateattendence
                            .toLowerCase()
                            .includes(filter.dateattendence.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.dateattendences.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.dateattendences.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.dateattendences = [
        { Date: "Morning", Present: 12, Absent: 3 },
        { Date: "Evening", Present: 9, Absent: 1 },
        { Date: "Night", Present: 7, Absent: 2 },
    ];
})();
