"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.allocates, function (allocate) {
                return (
                    (!filter.allocate ||
                        allocate.allocate
                            .toLowerCase()
                            .includes(filter.allocate.toLowerCase())) &&
                    (!filter.allocate ||
                        allocate.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingallocate) {
            this.allocates.push(insertingallocate);
        },

        upallocateItem: function (updatingallocate) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingallocate) {
            var allocateIndex = $.inArray(deletingallocate, this.allocates);
            if (allocateIndex > -1) this.allocates.splice(allocateIndex, 1);
        },
    };

    window.db = db;

    db.allocates = [
        {
            allocation_code: "AL-001",
            allocated_to: "John Doe",
            asset_name: "Laptop",
            series_model: "Dell XPS 13",
            quantity: 1,
            revoked_qty: 0,
            allocated_from: "2025-08-01",
            allocated_upto: "2026-08-01",
            allocated_by: "Admin",
            asset_category: "Electronics",
            reason: "New Hire",
        },
    ];
})();
