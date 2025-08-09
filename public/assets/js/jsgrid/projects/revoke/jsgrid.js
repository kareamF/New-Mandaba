// jsgrid table JS

(function ($) {
    "use strict";
    $("#revokesScenario").jsGrid({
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
                name: "revoke_code",
                title: "Revoke code",
                type: "text",
                width: 100,
            },
            {
                name: "revoked_for",
                title: "Revoked for",
                type: "text",
                width: 100,
            },
            {
                name: "allocation_code",
                title: "Allocation code",
                type: "text",
                width: 100,
            },
            {
                name: "asset_name",
                title: "Asset name",
                type: "text",
                width: 100,
            },
            {
                name: "series_model",
                title: "Series/Model",
                type: "text",
                width: 100,
            },
            { name: "quantity", title: "Quantity", type: "number", width: 50 },
            {
                name: "revoked_at",
                title: "Revoked at",
                type: "text",
                width: 90,
            },
            {
                name: "revoked_by",
                title: "Revoked by",
                type: "text",
                width: 100,
            },
            {
                name: "asset_category",
                title: "Asset category",
                type: "text",
                width: 100,
            },
            { name: "reason", title: "Reason", type: "text", width: 100 },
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
                return db.revokes;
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
        db.revokes = $.map(db.revokes, function (revoke) {
            return $.inArray(revoke, deletingClients) > -1 ? null : revoke;
        });
    };
})(jQuery);
