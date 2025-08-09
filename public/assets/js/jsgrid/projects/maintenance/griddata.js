"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.maintenances, function (maintenance) {
                return (
                    (!filter.maintenance ||
                        maintenance.maintenance
                            .toLowerCase()
                            .includes(filter.maintenance.toLowerCase())) &&
                    (!filter.maintenance ||
                        maintenance.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingmaintenance) {
            this.maintenances.push(insertingmaintenance);
        },

        upmaintenanceItem: function (updatingmaintenance) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingmaintenance) {
            var maintenanceIndex = $.inArray(
                deletingmaintenance,
                this.maintenances
            );
            if (maintenanceIndex > -1)
                this.maintenances.splice(maintenanceIndex, 1);
        },
    };

    window.db = db;

    db.maintenances = [
        {
            maintenance_id: "MNT-001",
            asset: "Printer HP 3050",
            status: "Pending",
            priority: "High",
            warranty: "Yes",
            details: "Paper jam issue",
            datetime: "2025-08-07 10:30",
            assigned_to: "Technician A",
            created_by: "Admin",
        },
    ];
})();
