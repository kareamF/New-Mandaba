"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.contactReports, function (contactReport) {
                return (
                    (!filter.contactReport ||
                        contactReport.contactReport
                            .toLowerCase()
                            .includes(filter.contactReport.toLowerCase())) &&
                    (!filter.contactReport ||
                        contactReport.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingcontactReport) {
            this.contactReports.push(insertingcontactReport);
        },

        updateItem: function (updatingcontactReport) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingcontactReport) {
            var contactReportIndex = $.inArray(
                deletingcontactReport,
                this.contactReports
            );
            if (contactReportIndex > -1)
                this.contactReports.splice(contactReportIndex, 1);
        },
    };

    window.db = db;

    db.contactReports = [
        {
            contact: "Omar Farouk",
            scheduled: 3,
            open: 2,
            cancelled: 1,
            completed: 4,
            others: 0,
            total_followups: 10,
        },
        {
            contact: "Nourhan Adel",
            scheduled: 1,
            open: 1,
            cancelled: 0,
            completed: 6,
            others: 1,
            total_followups: 9,
        },
    ];
})();
