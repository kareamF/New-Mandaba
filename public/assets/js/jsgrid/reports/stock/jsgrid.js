// jsgrid table JS

(function ($) {
    "use strict";
    $("#basicScenario").jsGrid({
        width: "100%",
        filtering: true,
        editing: true,
        inserting: false,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        pageButtonCount: 5,
        deleteConfirm: "Do you really want to delete the Item?",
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
            { name: "sku", type: "text", title: "SKU", width: 80 },
            { name: "product", type: "text", title: "Product", width: 100 },
            { name: "variation", type: "text", title: "Variation", width: 100 },
            { name: "category", type: "text", title: "Category", width: 100 },
            { name: "location", type: "text", title: "Location", width: 120 },
            { name: "inventory", type: "text", title: "Inventory", width: 100 },
            {
                name: "unitSellingPrice",
                type: "number",
                title: "Unit Selling Price",
                width: 100,
            },
            {
                name: "currentStock",
                type: "number",
                title: "Current Stock",
                width: 100,
            },
            {
                name: "stockValuePurchase",
                type: "number",
                title: "Stock Value (By Purchase)",
                width: 120,
            },
            {
                name: "stockValueSale",
                type: "number",
                title: "Stock Value (By Sale)",
                width: 120,
            },
            { type: "control", width: 80 },
        ],
    });

    $("#batchDelete").jsGrid({
        width: "100%",
        autoload: true,
        confirmDeleting: false,
        paging: true,
        controller: {
            loadData: function () {
                return db.brands;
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
                width: 80,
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
        db.brands = $.map(db.brands, function (brand) {
            return $.inArray(brand, deletingClients) > -1 ? null : brand;
        });
    };
})(jQuery);
