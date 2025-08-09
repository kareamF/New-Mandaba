"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.shiftattendences, function (client) {
                return (
                    (!filter.shiftattendence ||
                        shiftattendence.shiftattendence
                            .toLowerCase()
                            .includes(filter.shiftattendence.toLowerCase())) &&
                    (!filter.shiftattendence ||
                        shiftattendence.shiftattendence
                            .toLowerCase()
                            .includes(filter.shiftattendence.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.shiftattendences.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.shiftattendences.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.shiftattendences = [
        { Shift: "Morning", Present: 12, Absent: 3 },
        { Shift: "Evening", Present: 9, Absent: 1 },
        { Shift: "Night", Present: 7, Absent: 2 },
    ];
})();
