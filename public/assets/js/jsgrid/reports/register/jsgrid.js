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
            { name: "openTime", type: "text", title: "Open Time", width: 100 },
            {
                name: "closeTime",
                type: "text",
                title: "Close Time",
                width: 100,
            },
            { name: "location", type: "text", title: "Location", width: 100 },
            { name: "user", type: "text", title: "User", width: 100 },
            {
                name: "totalCardSlips",
                type: "number",
                title: "Total Card Slips",
                width: 80,
            },
            {
                name: "totalCheques",
                type: "number",
                title: "Total Cheques",
                width: 80,
            },
            {
                name: "totalCash",
                type: "number",
                title: "Total Cash",
                width: 80,
            },
            {
                name: "totalBankTransfer",
                type: "number",
                title: "Total Bank Transfer",
                width: 100,
            },
            {
                name: "totalAdvancePayment",
                type: "number",
                title: "Total Advance Payment",
                width: 110,
            },
            {
                name: "custom1",
                type: "number",
                title: "Custom Payment 1",
                width: 90,
            },
            {
                name: "custom2",
                type: "number",
                title: "Custom Payment 2",
                width: 90,
            },
            {
                name: "custom3",
                type: "number",
                title: "Custom Payment 3",
                width: 90,
            },
            {
                name: "custom4",
                type: "number",
                title: "Custom Payment 4",
                width: 90,
            },
            {
                name: "custom5",
                type: "number",
                title: "Custom Payment 5",
                width: 90,
            },
            {
                name: "custom6",
                type: "number",
                title: "Custom Payment 6",
                width: 90,
            },
            {
                name: "custom7",
                type: "number",
                title: "Custom Payment 7",
                width: 90,
            },
            {
                name: "otherPayments",
                type: "number",
                title: "Other Payments",
                width: 90,
            },
            { name: "total", type: "number", title: "Total", width: 80 },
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
