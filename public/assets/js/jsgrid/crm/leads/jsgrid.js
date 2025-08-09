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
            { type: "control", title: "Action", width: 50 },
            {
                name: "contact_id",
                type: "text",
                title: "Contact ID",
                width: 70,
            },
            { name: "name", type: "text", title: "Name", width: 100 },
            { name: "mobile", type: "text", title: "Mobile", width: 100 },
            { name: "email", type: "text", title: "Email", width: 150 },
            { name: "source", type: "text", title: "Source", width: 80 },
            {
                name: "last_follow_up",
                type: "text",
                title: "Last follow up",
                width: 100,
            },
            {
                name: "upcoming_follow_up",
                type: "text",
                title: "Upcoming follow up",
                width: 110,
            },
            {
                name: "life_stage",
                type: "text",
                title: "Life Stage",
                width: 90,
            },
            {
                name: "assigned_to",
                type: "text",
                title: "Assigned to",
                width: 90,
            },
            { name: "address", type: "text", title: "Address", width: 150 },
            {
                name: "tax_number",
                type: "text",
                title: "Tax number",
                width: 100,
            },
            { name: "added_on", type: "text", title: "Added On", width: 100 },
            {
                name: "custom1",
                type: "text",
                title: "Custom Field 1",
                width: 100,
            },
            {
                name: "custom2",
                type: "text",
                title: "Custom Field 2",
                width: 100,
            },
            {
                name: "custom3",
                type: "text",
                title: "Custom Field 3",
                width: 100,
            },
            {
                name: "custom4",
                type: "text",
                title: "Custom Field 4",
                width: 100,
            },
            {
                name: "custom5",
                type: "text",
                title: "Custom Field 5",
                width: 100,
            },
            {
                name: "custom6",
                type: "text",
                title: "Custom Field 6",
                width: 100,
            },
            {
                name: "custom7",
                type: "text",
                title: "Custom Field 7",
                width: 100,
            },
            {
                name: "custom8",
                type: "text",
                title: "Custom Field 8",
                width: 100,
            },
            {
                name: "custom9",
                type: "text",
                title: "Custom Field 9",
                width: 100,
            },
            {
                name: "custom10",
                type: "text",
                title: "Custom Field 10",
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
