"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.leaves, function (leave) {
                return (
                    (!filter.leave ||
                        leave.leave
                            .toLowerCase()
                            .includes(filter.leave.toLowerCase())) &&
                    (!filter.leave ||
                        leave.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingleave) {
            this.leaves.push(insertingleave);
        },

        upleaveItem: function (updatingleave) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingleave) {
            var leaveIndex = $.inArray(deletingleave, this.leaves);
            if (leaveIndex > -1) this.leaves.splice(leaveIndex, 1);
        },
    };

    window.db = db;

    db.leaves = [
        {
            leave_type: "Annual Leave",
            max_count: 21,
        },
        {
            leave_type: "Sick Leave",
            max_count: 10,
        },
        {
            leave_type: "Emergency Leave",
            max_count: 5,
        },
    ];
})();
