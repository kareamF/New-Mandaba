"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.recuringfollow, function (client) {
                return (
                    (!filter.recuringfollow ||
                        recuringfollow.recuringfollow
                            .toLowerCase()
                            .includes(filter.recuringfollow.toLowerCase())) &&
                    (!filter.recuringfollow ||
                        recuringfollow.recuringfollow
                            .toLowerCase()
                            .includes(filter.recuringfollow.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingClient) {
            this.recuringfollow.push(insertingClient);
        },

        updateItem: function (updatingClient) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingClient) {
            var clientIndex = $.inArray(deletingClient, this.clients);
            if (clientIndex > -1) this.recuringfollow.splice(clientIndex, 1);
        },
    };

    window.db = db;

    db.recuringfollow = [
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
