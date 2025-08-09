"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.documents, function (document) {
                return (
                    (!filter.document ||
                        document.document
                            .toLowerCase()
                            .includes(filter.document.toLowerCase())) &&
                    (!filter.document ||
                        document.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingdocument) {
            this.documents.push(insertingdocument);
        },

        updateItem: function (updatingdocument) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingdocument) {
            var documentIndex = $.inArray(deletingdocument, this.documents);
            if (documentIndex > -1) this.documents.splice(documentIndex, 1);
        },
    };

    window.db = db;

    db.documents = [
        {
            name: "Employee Handbook",
            description: "PDF guide for all company policies.",
            uploaded_date: "2025-07-28",
        },
        {
            name: "Monthly Report",
            description: "Sales summary for July.",
            uploaded_date: "2025-07-31",
        },
    ];
})();
