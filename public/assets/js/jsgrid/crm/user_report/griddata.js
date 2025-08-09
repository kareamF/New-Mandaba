"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.userReports, function (userReport) {
                return (
                    (!filter.userReport ||
                        userReport.userReport
                            .toLowerCase()
                            .includes(filter.userReport.toLowerCase())) &&
                    (!filter.userReport ||
                        userReport.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertinguserReport) {
            this.userReports.push(insertinguserReport);
        },

        updateItem: function (updatinguserReport) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletinguserReport) {
            var userReportIndex = $.inArray(
                deletinguserReport,
                this.userReports
            );
            if (userReportIndex > -1)
                this.userReports.splice(userReportIndex, 1);
        },
    };

    window.db = db;

    db.userReports = [
        {
            user: "Ahmed Ali",
            scheduled: 5,
            open: 3,
            cancelled: 1,
            completed: 10,
            others: 2,
            total_followups: 21,
        },
    ];
})();
