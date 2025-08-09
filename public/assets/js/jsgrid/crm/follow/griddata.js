"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.categories, function (client) {
                return (
                    (!filter.category ||
                        category.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase())) &&
                    (!filter.category ||
                        category.category
                            .toLowerCase()
                            .includes(filter.category.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.categories.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.categories.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.categories = [
        {
            contact: "Mohamed Tarek",
            start_datetime: "2025-07-25 10:00",
            end_datetime: "2025-07-25 10:30",
            status: "Completed",
            follow_up_type: "Call",
            followup_category: "Support",
            assigned_to: "Ahmed",
            description: "Follow-up about payment status",
            additional_info: "Client requested delay",
            title: "Payment Follow-Up",
            added_by: "Admin",
            added_on: "2025-07-24",
        },
    ];
})();
