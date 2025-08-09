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
            {
                name: "package_name",
                title: "Package Name",
                type: "text",
                width: 100,
            },
            {
                name: "start_date",
                title: "Start Date",
                type: "text",
                width: 90,
            },
            {
                name: "trial_end_date",
                title: "Trial End Date",
                type: "text",
                width: 100,
            },
            { name: "end_date", title: "End Date", type: "text", width: 90 },
            { name: "price", title: "Price", type: "text", width: 70 },
            { name: "paid_via", title: "Paid Via", type: "text", width: 90 },
            {
                name: "transaction_id",
                title: "Payment Transaction ID",
                type: "text",
                width: 120,
            },
            { name: "status", title: "Status", type: "text", width: 70 },
            {
                name: "created_at",
                title: "Created At",
                type: "text",
                width: 90,
            },
            {
                name: "created_by",
                title: "Created By",
                type: "text",
                width: 80,
            },
            {
                name: "control",
                title: "Control",
                type: "control",
                width: 100,
            },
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
