"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.sources, function (source) {
                return (
                    (!filter.source ||
                        source.source
                            .toLowerCase()
                            .includes(filter.source.toLowerCase())) &&
                    (!filter.source ||
                        source.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingsource) {
            this.sources.push(insertingsource);
        },

        upsourceItem: function (updatingsource) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingsource) {
            var sourceIndex = $.inArray(deletingsource, this.sources);
            if (sourceIndex > -1) this.sources.splice(sourceIndex, 1);
        },
    };

    window.db = db;

    db.sources = [
        {
            source: "Facebook",
            description: "Leads from Facebook campaigns",
        },
        {
            source: "Website",
            description: "Leads from contact forms",
        },
        {
            source: "Referral",
            description: "Client referred by another",
        },
    ];
})();
