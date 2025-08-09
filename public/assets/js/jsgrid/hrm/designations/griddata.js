"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.designations, function (designation) {
                return (
                    (!filter.designation ||
                        designation.designation
                            .toLowerCase()
                            .includes(filter.designation.toLowerCase())) &&
                    (!filter.designation ||
                        designation.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingdesignation) {
            this.designations.push(insertingdesignation);
        },

        updesignationItem: function (updatingdesignation) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingdesignation) {
            var designationIndex = $.inArray(
                deletingdesignation,
                this.designations
            );
            if (designationIndex > -1)
                this.designations.splice(designationIndex, 1);
        },
    };

    window.db = db;

    db.designations = [
        {
            designation: "Ahmed Ali",
            designation_id: "1",
            describtion: "Cairo HQ",
        },
    ];
})();
