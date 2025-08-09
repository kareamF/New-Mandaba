"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.journals, function (journal) {
                return (
                    (!filter.journal ||
                        journal.journal
                            .toLowerCase()
                            .includes(filter.journal.toLowerCase())) &&
                    (!filter.journal ||
                        journal.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingjournal) {
            this.journals.push(insertingjournal);
        },

        upjournalItem: function (updatingjournal) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingjournal) {
            var journalIndex = $.inArray(deletingjournal, this.journals);
            if (journalIndex > -1) this.journals.splice(journalIndex, 1);
        },
    };

    window.db = db;

    db.journals = [
        {
            location: "New York Branch",
            journal_date: "2025-08-01",
            reference_no: "JN-001",
            total: "$1,200.00",
            added_by: "Admin",
            note: "Monthly closing journal",
        },
        {
            location: "Cairo HQ",
            journal_date: "2025-08-03",
            reference_no: "JN-002",
            total: "$5,000.00",
            added_by: "Manager",
            note: "Audit adjustments",
        },
    ];
})();
