"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.knowledges, function (knowledge) {
                return (
                    (!filter.knowledge ||
                        knowledge.knowledge
                            .toLowerCase()
                            .includes(filter.knowledge.toLowerCase())) &&
                    (!filter.knowledge ||
                        knowledge.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingknowledge) {
            this.knowledges.push(insertingknowledge);
        },

        upknowledgeItem: function (updatingknowledge) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingknowledge) {
            var knowledgeIndex = $.inArray(deletingknowledge, this.knowledges);
            if (knowledgeIndex > -1) this.knowledges.splice(knowledgeIndex, 1);
        },
    };

    window.db = db;

    db.knowledges = [
        {
            knowledge: "Ahmed Ali",
            knowledge_id: "1",
            describtion: "Cairo HQ",
        },
    ];
})();
