// jsgrid table JS

(function ($) {
    "use strict";
    $("#assetScenario").jsGrid({
        width: "100%",
        filtering: true,
        editing: true,
        inserting: false,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        pageButtonCount: 5,
        deleteConfirm: "Do you really want to delete the Tag?",
        controller: db,
        fields: [
            {
                title: "",
                align: "center",
                width: 30,
                sorting: false,
                filtering: false,
                itemTemplate: function (_, item) {
                    return $("<input>")
                        .attr("type", "checkbox")
                        .addClass("row-checkbox")
                        .data("item-id", item.id);
                },
            },
            { name: "code", title: "Asset Code", type: "text", width: 100 },
            { name: "name", title: "Asset Name", type: "text", width: 100 },
            { name: "quantity", title: "Quantity", type: "number", width: 100 },
            { name: "warranty", title: "Warranty", type: "text", width: 100 },
            {
                name: "allocatable",
                title: "Is Allocatable?",
                type: "checkbox",
                width: 50,
            },
            {
                name: "purchase_date",
                title: "Purchase Date",
                type: "text",
                width: 90,
            },
            {
                name: "allocated_qty",
                title: "Allocated Quantity",
                type: "number",
                width: 100,
            },
            {
                name: "unit_price",
                title: "Unit Price",
                type: "number",
                width: 100,
            },
            { name: "model", title: "Series/Model", type: "text", width: 100 },
            {
                name: "image",
                title: "Image",
                itemTemplate: function (val) {
                    return `<img src="${val}" class="asset-thumb" alt="Asset Image" />`;
                },
                width: 100,
            },
            {
                name: "location",
                title: "Business Location",
                type: "text",
                width: 100,
            },
            {
                name: "category",
                title: "Asset Category",
                type: "text",
                width: 90,
            },
            {
                name: "description",
                title: "Description",
                type: "text",
                width: 150,
            },
            { type: "control", title: "Action", width: 100 },
        ],
    });

    $("#batchDelete").jsGrid({
        width: "100%",
        autoload: true,
        confirmDeleting: false,
        paging: true,
        controller: {
            loadData: function () {
                return db.assets;
            },
        },
        fields: [
            {
                headerTemplate: function () {
                    return $("<button>")
                        .attr("type", "button")
                        .text("Delete")
                        .addClass("btn btn-danger btn-sm btn-delete mb-0")
                        .click(function () {
                            deleteSelectedItems();
                        });
                },
                itemTemplate: function (_, item) {
                    return $("<input>")
                        .attr("type", "checkbox")
                        .prop("checked", $.inArray(item, selectedItems) > -1)
                        .on("change", function () {
                            $(this).is(":checked")
                                ? selectItem(item)
                                : unselectItem(item);
                        });
                },
                align: "center",
                width: 100,
            },
        ],
    });
    var selectedItems = [];
    var selectItem = function (item) {
        selectedItems.push(item);
    };
    var unselectItem = function (item) {
        selectedItems = $.grep(selectedItems, function (i) {
            return i !== item;
        });
    };
    var deleteSelectedItems = function () {
        if (!selectedItems.length || !confirm("Are you sure?")) return;
        deleteClientsFromDb(selectedItems);
        var $grid = $("#batchDelete");
        $grid.jsGrid("option", "pageIndex", 1);
        $grid.jsGrid("loadData");
        selectedItems = [];
    };
    var deleteClientsFromDb = function (deletingClients) {
        db.assets = $.map(db.assets, function (asset) {
            return $.inArray(asset, deletingClients) > -1 ? null : asset;
        });
    };
})(jQuery);
