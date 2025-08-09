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
            { name: "product", type: "text", title: "Product", width: 80 },
            { name: "sku", type: "text", title: "SKU", width: 60 },
            {
                name: "description",
                type: "text",
                title: "Description",
                width: 120,
            },
            {
                name: "purchaseDate",
                type: "text",
                title: "Purchase Date",
                width: 90,
            },
            { name: "purchase", type: "text", title: "Purchase", width: 80 },
            { name: "lotNumber", type: "text", title: "Lot Number", width: 80 },
            { name: "supplier", type: "text", title: "Supplier", width: 100 },
            {
                name: "purchasePrice",
                type: "number",
                title: "Purchase Price",
                width: 80,
            },
            { name: "sellDate", type: "text", title: "Sell Date", width: 90 },
            { name: "sale", type: "text", title: "Sale", width: 80 },
            { name: "customer", type: "text", title: "Customer", width: 100 },
            { name: "location", type: "text", title: "Location", width: 100 },
            {
                name: "sellQuantity",
                type: "number",
                title: "Sell Quantity",
                width: 80,
            },
            {
                name: "sellingPrice",
                type: "number",
                title: "Selling Price",
                width: 90,
            },
            { name: "subtotal", type: "number", title: "Subtotal", width: 90 },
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
