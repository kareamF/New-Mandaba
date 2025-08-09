"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.tasks, function (task) {
                return (
                    (!filter.task ||
                        task.task
                            .toLowerCase()
                            .includes(filter.task.toLowerCase())) &&
                    (!filter.task ||
                        task.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingtask) {
            this.tasks.push(insertingtask);
        },

        uptaskItem: function (updatingtask) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingtask) {
            var taskIndex = $.inArray(deletingtask, this.tasks);
            if (taskIndex > -1) this.tasks.splice(taskIndex, 1);
        },
    };

    window.db = db;

    db.tasks = [
        {
            Project: "Website Redesign",
            Subject: "Homepage Update",
            AssignedTo: "John Doe",
            Priority: "High",
            StartDate: "2025-08-01",
            DueDate: "2025-08-15",
            Status: "In Progress",
            AssignedBy: "Jane Smith",
            CustomField1: "Value 1",
            CustomField2: "Value 2",
            CustomField3: "Value 3",
            CustomField4: "Value 4",
        },
    ];
})();
