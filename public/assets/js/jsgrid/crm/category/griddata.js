"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.categorys, function (category) {
                return (
                    (!filter.category ||
                        category.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.category ||
                        category.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingcategory) {
            this.categorys.push(insertingcategory);
        },

        upcategoryItem: function (updatingcategory) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingcategory) {
            var categoryIndex = $.inArray(deletingcategory, this.categorys);
            if (categoryIndex > -1) this.categorys.splice(categoryIndex, 1);
        },
    };

    window.db = db;

    db.categorys = [
        {
            category: "Sales Follow-up",
            description: "Follow-ups related to new sales",
        },
        {
            category: "Technical Support",
            description: "Assisting users with technical issues",
        },
        {
            category: "General Inquiry",
            description: "Responding to general questions",
        },
    ];
})();
