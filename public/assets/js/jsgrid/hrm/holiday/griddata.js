"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.holidays, function (holiday) {
                return (
                    (!filter.holiday ||
                        holiday.holiday
                            .toLowerCase()
                            .includes(filter.holiday.toLowerCase())) &&
                    (!filter.holiday ||
                        holiday.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingholiday) {
            this.holidays.push(insertingholiday);
        },

        upholidayItem: function (updatingholiday) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingholiday) {
            var holidayIndex = $.inArray(deletingholiday, this.holidays);
            if (holidayIndex > -1) this.holidays.splice(holidayIndex, 1);
        },
    };

    window.db = db;

    db.holidays = [
        {
            Name: "Ahmed Ali",
            Date: "2025-07-29",
            Location: "Cairo HQ",
            Note: "Met client and discussed renewal terms.",
        },
    ];
})();
