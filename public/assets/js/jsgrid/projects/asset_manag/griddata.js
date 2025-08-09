"use strict";
(function () {
    var db = {
        loadData: function (filter) {
            return $.grep(this.assets, function (asset) {
                return (
                    (!filter.asset ||
                        asset.asset
                            .toLowerCase()
                            .includes(filter.asset.toLowerCase())) &&
                    (!filter.asset ||
                        asset.gross
                            .toLowerCase()
                            .includes(filter.gross.toLowerCase()))
                );
            });
        },

        insertItem: function (insertingasset) {
            this.assets.push(insertingasset);
        },

        upassetItem: function (updatingasset) {
            // يمكنك إضافة منطق التعديل هنا إذا أردت
        },

        deleteItem: function (deletingasset) {
            var assetIndex = $.inArray(deletingasset, this.assets);
            if (assetIndex > -1) this.assets.splice(assetIndex, 1);
        },
    };

    window.db = db;

    db.assets = [
        {
            code: "A-001",
            name: "Laptop HP",
            quantity: 5,
            warranty: "2 Years",
            allocatable: true,
            purchase_date: "2024-02-12",
            allocated_qty: 2,
            unit_price: 950,
            model: "ProBook 450 G9",
            image: "https://via.placeholder.com/40",
            location: "Cairo Branch",
            category: "IT Equipment",
            description: "Main office laptops",
        },
        {
            code: "A-002",
            name: "Office Chair",
            quantity: 10,
            warranty: "1 Year",
            allocatable: false,
            purchase_date: "2023-10-01",
            allocated_qty: 10,
            unit_price: 75,
            model: "ErgoComfort X2",
            image: "https://via.placeholder.com/40",
            location: "Alexandria Branch",
            category: "Furniture",
            description: "Ergonomic office chairs",
        },
    ];
})();
