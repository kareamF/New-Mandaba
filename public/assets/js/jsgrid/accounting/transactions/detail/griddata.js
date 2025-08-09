"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.details, function (detail) {
                return (
                    (!filter.detail ||
                        detail.detail
                            .toLowerCase()
                            .includes(filter.detail.toLowerCase())) &&
                    (!filter.detail ||
                        detail.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingdetail) {
            this.details.push(insertingdetail);
        },

        updetailItem: function (updatingdetail) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingdetail) {
            var detailIndex = $.inArray(deletingdetail, this.details);
            if (detailIndex > -1) this.details.splice(detailIndex, 1);
        },
    };

    window.db = db;

    db.details = [
        {
            detail_type: "Cash on Hand",
            parent_type: "Assets",
            description: "Physical cash available",
        },
        {
            detail_type: "Bank Account",
            parent_type: "Assets",
            description: "Amount in bank accounts",
        },
        {
            detail_type: "Loan Payable",
            parent_type: "Liabilities",
            description: "Outstanding loans",
        },
    ];
})();
