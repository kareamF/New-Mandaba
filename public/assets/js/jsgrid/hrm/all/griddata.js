"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.allleaves, function (allleave) {
                return (
                    (!filter.allleave ||
                        allleave.allleave
                            .toLowerCase()
                            .includes(filter.allleave.toLowerCase())) &&
                    (!filter.allleave ||
                        allleave.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingallleave) {
            this.allleaves.push(insertingallleave);
        },

        upallleaveItem: function (updatingallleave) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingallleave) {
            var allleaveIndex = $.inArray(deletingallleave, this.allleaves);
            if (allleaveIndex > -1) this.allleaves.splice(allleaveIndex, 1);
        },
    };

    window.db = db;

    db.allleaves = [
        {
            ref_no: "LV001",
            leave_type: "Annual Leave",
            employee: "Ahmed Samir",
            date: "2025-08-01 to 2025-08-07",
            reason: "Vacation",
            status: "Pending",
        },
        {
            ref_no: "LV002",
            leave_type: "Sick Leave",
            employee: "Fatma Ali",
            date: "2025-07-20 to 2025-07-22",
            reason: "Medical issue",
            status: "Approved",
        },
    ];
})();
