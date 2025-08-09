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
            { name: "name", title: "Name", type: "text", width: 100 },
            {
                name: "location_id",
                title: "Location ID",
                type: "text",
                width: 80,
            },
            { name: "landmark", title: "Landmark", type: "text", width: 100 },
            { name: "city", title: "City", type: "text", width: 70 },
            { name: "zip_code", title: "Zip Code", type: "text", width: 70 },
            { name: "state", title: "State", type: "text", width: 80 },
            { name: "country", title: "Country", type: "text", width: 80 },
            {
                name: "price_group",
                title: "Price Group",
                type: "text",
                width: 80,
            },
            {
                name: "invoice_scheme",
                title: "Invoice Scheme",
                type: "text",
                width: 100,
            },
            {
                name: "invoice_layout_pos",
                title: "Layout for POS",
                type: "text",
                width: 100,
            },
            {
                name: "invoice_layout_sale",
                title: "Layout for Sale",
                type: "text",
                width: 100,
            },
            {
                title: "Action",
                width: 130,
                align: "center",
                itemTemplate: function (_, item) {
                    return $("<div>").append(
                        $("<button>")
                            .addClass("btn btn-sm btn-primary me-1")
                            .text("Edit")
                            .on("click", function () {
                                alert("Edit clicked for: " + item.name);
                            }),
                        $("<button>")
                            .addClass("btn btn-sm btn-secondary me-1")
                            .text("Settings")
                            .on("click", function () {
                                alert("Settings for: " + item.name);
                            }),
                        $("<button>")
                            .addClass("btn btn-sm btn-danger")
                            .text("Deactivate")
                            .on("click", function () {
                                alert("Deactivating: " + item.name);
                            })
                    );
                },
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
