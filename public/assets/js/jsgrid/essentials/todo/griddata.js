"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.todos, function (todo) {
                return (
                    (!filter.todo ||
                        todo.todo
                            .toLowerCase()
                            .includes(filter.todo.toLowerCase())) &&
                    (!filter.todo ||
                        todo.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingtodo) {
            this.todos.push(insertingtodo);
        },

        uptodoItem: function (updatingtodo) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingtodo) {
            var todoIndex = $.inArray(deletingtodo, this.todos);
            if (todoIndex > -1) this.todos.splice(todoIndex, 1);
        },
    };

    window.db = db;

    db.todos = [
        {
            added_on: "2025-07-30",
            task_id: "T001",
            task: "Design Login Page",
            status: "In Progress",
            start_date: "2025-07-29",
            end_date: "2025-08-02",
            estimated_hours: 12,
            assigned_by: "John",
            assigned_to: "Sarah",
        },
        {
            added_on: "2025-07-28",
            task_id: "T002",
            task: "API Integration",
            status: "Completed",
            start_date: "2025-07-25",
            end_date: "2025-07-28",
            estimated_hours: 16,
            assigned_by: "Aly",
            assigned_to: "Kareem",
        },
    ];
})();
