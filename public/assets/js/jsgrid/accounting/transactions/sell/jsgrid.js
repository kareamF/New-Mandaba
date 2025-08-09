// jsgrid table JS

(function ($) {
    "use strict";
    $("#sellScenario").jsGrid({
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
            { name: "date", title: "Date", type: "text", width: 80 },
            {
                name: "invoice_no",
                title: "Invoice No.",
                type: "text",
                width: 90,
            },
            {
                name: "customer_name",
                title: "Customer Name",
                type: "text",
                width: 130,
            },
            {
                name: "contact_number",
                title: "Contact Number",
                type: "text",
                width: 110,
            },
            { name: "location", title: "Location", type: "text", width: 100 },
            {
                name: "payment_status",
                title: "Payment Status",
                type: "text",
                width: 90,
            },
            {
                name: "payment_method",
                title: "Payment Method",
                type: "text",
                width: 100,
            },
            {
                name: "total_amount",
                title: "Total Amount",
                type: "text",
                width: 100,
            },
            {
                name: "total_paid",
                title: "Total Paid",
                type: "text",
                width: 90,
            },
            {
                name: "sell_return_due",
                title: "Sell Return Due",
                type: "text",
                width: 110,
            },
            { name: "added_by", title: "Added By", type: "text", width: 80 },
            { name: "sell_note", title: "Sell Note", type: "text", width: 120 },
            {
                name: "staff_note",
                title: "Staff Note",
                type: "text",
                width: 120,
            },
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
                return db.sells;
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
        db.sells = $.map(db.sells, function (sell) {
            return $.inArray(sell, deletingClients) > -1 ? null : sell;
        });
    };
})(jQuery);
