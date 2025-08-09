// jsgrid table JS

(function ($) {
    "use strict";
    $("#purchaseScenario").jsGrid({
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
            { name: "date", title: "Date", type: "text", width: 90 },
            {
                name: "reference",
                title: "Reference No",
                type: "text",
                width: 120,
            },
            { name: "location", title: "Location", type: "text", width: 100 },
            { name: "supplier", title: "Supplier", type: "text", width: 120 },
            {
                name: "purchase_status",
                title: "Purchase Status",
                type: "text",
                width: 100,
            },
            {
                name: "payment_status",
                title: "Payment Status",
                type: "text",
                width: 100,
            },
            {
                name: "grand_total",
                title: "Grand Total",
                type: "text",
                width: 100,
            },
            {
                name: "payment_due",
                title: "Payment Due",
                type: "text",
                width: 100,
            },
            { name: "added_by", title: "Added By", type: "text", width: 80 },
            { type: "control", title: "Action", width: 70 },
        ],
    });

    $("#batchDelete").jsGrid({
        width: "100%",
        autoload: true,
        confirmDeleting: false,
        paging: true,
        controller: {
            loadData: function () {
                return db.purchases;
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
        db.purchases = $.map(db.purchases, function (purchase) {
            return $.inArray(purchase, deletingClients) > -1 ? null : purchase;
        });
    };
})(jQuery);
