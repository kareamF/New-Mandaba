"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.revokes, function (revoke) {
                return (
                    (!filter.revoke ||
                        revoke.revoke
                            .toLowerCase()
                            .includes(filter.revoke.toLowerCase())) &&
                    (!filter.revoke ||
                        revoke.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingrevoke) {
            this.revokes.push(insertingrevoke);
        },

        uprevokeItem: function (updatingrevoke) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingrevoke) {
            var revokeIndex = $.inArray(deletingrevoke, this.revokes);
            if (revokeIndex > -1) this.revokes.splice(revokeIndex, 1);
        },
    };

    window.db = db;

    db.revokes = [
        {
            revoke_code: "RVK-001",
            revoked_for: "John Doe",
            allocation_code: "AL-001",
            asset_name: "Laptop",
            series_model: "Dell XPS 13",
            quantity: 1,
            revoked_at: "2025-08-07",
            revoked_by: "Admin",
            asset_category: "Electronics",
            reason: "Device upgrade",
        },
    ];
})();
