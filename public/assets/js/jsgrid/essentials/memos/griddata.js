"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.memos, function (memo) {
                return (
                    (!filter.memo ||
                        memo.memo
                            .toLowerCase()
                            .includes(filter.memo.toLowerCase())) &&
                    (!filter.memo ||
                        memo.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingmemo) {
            this.memos.push(insertingmemo);
        },

        upmemoItem: function (updatingmemo) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingmemo) {
            var memoIndex = $.inArray(deletingmemo, this.memos);
            if (memoIndex > -1) this.memos.splice(memoIndex, 1);
        },
    };

    window.db = db;

    db.memos = [
        {
            heading: "Project Kickoff",
            description: "Initial meeting with stakeholders.",
            created_date: "2025-07-30",
        },
        {
            heading: "Bug Fix Plan",
            description: "Plan to fix urgent UI bugs.",
            created_date: "2025-07-28",
        },
    ];
})();
