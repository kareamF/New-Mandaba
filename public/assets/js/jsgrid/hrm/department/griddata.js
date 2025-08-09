"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.departments, function (department) {
                return (
                    (!filter.department ||
                        department.department
                            .toLowerCase()
                            .includes(filter.department.toLowerCase())) &&
                    (!filter.department ||
                        department.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingdepartment) {
            this.departments.push(insertingdepartment);
        },

        updepartmentItem: function (updatingdepartment) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingdepartment) {
            var departmentIndex = $.inArray(
                deletingdepartment,
                this.departments
            );
            if (departmentIndex > -1)
                this.departments.splice(departmentIndex, 1);
        },
    };

    window.db = db;

    db.departments = [
        {
            department: "Ahmed Ali",
            department_id: "1",
            describtion: "Cairo HQ",
        },
    ];
})();
