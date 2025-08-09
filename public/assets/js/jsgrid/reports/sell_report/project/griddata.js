"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.projects, function (project) {
                return (
                    (!filter.recipe ||
                        project.recipe
                            .toLowerCase()
                            .includes(filter.recipe.toLowerCase())) &&
                    (!filter.category ||
                        project.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.sub_category ||
                        project.sub_category
                            .toLowerCase()
                            .includes(filter.sub_category.toLowerCase())) &&
                    (!filter.quantity ||
                        project.quantity
                            .toLowerCase()
                            .includes(filter.quantity.toLowerCase())) &&
                    (!filter.price ||
                        project.price
                            .toLowerCase()
                            .includes(filter.price.toLowerCase())) &&
                    (!filter.unit_price ||
                        project.unit_price
                            .toLowerCase()
                            .includes(filter.unit_price.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingproject) {
            this.projects.push(insertingproject);
        },

        updateItem: function (updatingproject) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingproject) {
            var projectIndex = $.inArray(deletingproject, this.projects);
            if (projectIndex > -1) this.projects.splice(projectIndex, 1);
        },
    };

    window.db = db;

    db.projects = [
        {
            category: "Electronics",
            currentStock: 150,
            totalUnitSold: 350,
            total: 500,
        },
        {
            category: "Accessories",
            currentStock: 80,
            totalUnitSold: 120,
            total: 200,
        },
    ];
})();
