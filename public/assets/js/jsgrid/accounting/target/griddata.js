"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.targets, function (target) {
                return (
                    (!filter.target ||
                        target.target
                            .toLowerCase()
                            .includes(filter.target.toLowerCase())) &&
                    (!filter.target ||
                        target.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingtarget) {
            this.targets.push(insertingtarget);
        },

        updateItem: function (updatingtarget) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingtarget) {
            var targetIndex = $.inArray(deletingtarget, this.targets);
            if (targetIndex > -1) this.targets.splice(targetIndex, 1);
        },
    };

    window.db = db;

    db.targets = [
        {
            user: "Awesome Shop",
        },
        {
            user: "Chocolate Cake",
        },
    ];
})();
