"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.accsubs, function (accsub) {
                return (
                    (!filter.accsub ||
                        accsub.accsub
                            .toLowerCase()
                            .includes(filter.accsub.toLowerCase())) &&
                    (!filter.accsub ||
                        accsub.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingaccsub) {
            this.accsubs.push(insertingaccsub);
        },

        upaccsubItem: function (updatingaccsub) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingaccsub) {
            var accsubIndex = $.inArray(deletingaccsub, this.accsubs);
            if (accsubIndex > -1) this.accsubs.splice(accsubIndex, 1);
        },
    };

    window.db = db;

    db.accsubs = [
        {
            sub_type: "Cash on Hand",
            type: "Asset",
            gl_code: "101001",
        },
        {
            sub_type: "Accounts Receivable",
            type: "Asset",
            gl_code: "102002",
        },
        {
            sub_type: "Accounts Payable",
            type: "Liability",
            gl_code: "201001",
        },
    ];
})();
