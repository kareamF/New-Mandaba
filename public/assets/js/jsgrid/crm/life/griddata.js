"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.lifes, function (life) {
                return (
                    (!filter.life ||
                        life.life
                            .toLowerCase()
                            .includes(filter.life.toLowerCase())) &&
                    (!filter.life ||
                        life.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertinglife) {
            this.lifes.push(insertinglife);
        },

        uplifeItem: function (updatinglife) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletinglife) {
            var lifeIndex = $.inArray(deletinglife, this.lifes);
            if (lifeIndex > -1) this.lifes.splice(lifeIndex, 1);
        },
    };

    window.db = db;

    db.lifes = [
        {
            life_stage: "Lead",
            description: "Potential client, not contacted yet",
        },
        {
            life_stage: "Prospect",
            description: "Contacted and interested",
        },
        {
            life_stage: "Customer",
            description: "Converted and active client",
        },
        {
            life_stage: "Inactive",
            description: "No longer engaged",
        },
    ];
})();
