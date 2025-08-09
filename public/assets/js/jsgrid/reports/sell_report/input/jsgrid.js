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
            { name: "product", type: "text", title: "Product", width: 100 },
            { name: "sku", type: "text", title: "SKU", width: 70 },
            {
                name: "customerName",
                type: "text",
                title: "Customer Name",
                width: 120,
            },
            {
                name: "contactId",
                type: "text",
                title: "Contact ID",
                width: 100,
            },
            {
                name: "invoiceNo",
                type: "text",
                title: "Invoice No.",
                width: 100,
            },
            { name: "date", type: "text", title: "Date", width: 80 },
            { name: "quantity", type: "number", title: "Quantity", width: 60 },
            {
                name: "unitPrice",
                type: "number",
                title: "Unit Price",
                width: 80,
            },
            { name: "discount", type: "number", title: "Discount", width: 60 },
            { name: "tax", type: "number", title: "Tax", width: 60 },
            {
                name: "priceIncTax",
                type: "number",
                title: "Price inc. tax",
                width: 100,
            },
            { name: "total", type: "number", title: "Total", width: 80 },
            {
                name: "paymentMethod",
                type: "text",
                title: "Payment Method",
                width: 100,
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
                return db.clients;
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
        db.clients = $.map(db.clients, function (client) {
            return $.inArray(client, deletingClients) > -1 ? null : client;
        });
    };
})(jQuery);
