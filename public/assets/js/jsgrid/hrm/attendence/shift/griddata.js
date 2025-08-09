"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.shifts, function (client) {
                return (
                    (!filter.shift ||
                        shift.shift
                            .toLowerCase()
                            .includes(filter.shift.toLowerCase())) &&
                    (!filter.shift ||
                        shift.shift
                            .toLowerCase()
                            .includes(filter.shift.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.shifts.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.shifts.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.shifts = [
        {
            Name: "Ahmed Ali",
            ShiftType: "Morning",
            StartTime: "08:00",
            EndTime: "16:00",
            Holiday: "Friday",
        },
        {
            Name: "Karim Mostafa",
            ShiftType: "Evening",
            StartTime: "14:00",
            EndTime: "22:00",
            Holiday: "Saturday",
        },
    ];
})();
