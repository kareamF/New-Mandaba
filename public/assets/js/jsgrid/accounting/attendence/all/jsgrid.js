// jsgrid table JS

(function ($) {
    "use strict";
    $("#allScenario").jsGrid({
        width: "100%",
        filtering: true,
        editing: true,
        inserting: false,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        pageButtonCount: 5,
        deleteConfirm: "Do you really want to delete the item?",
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

            { name: "Date", type: "text", title: "Date", width: 100 },
            { name: "Employee", type: "text", title: "Employee", width: 120 },
            { name: "ClockIn", type: "text", title: "Clock In", width: 70 },
            { name: "ClockOut", type: "text", title: "Clock Out", width: 70 },
            {
                name: "WorkDuration",
                type: "text",
                title: "Work Duration",
                width: 100,
            },
            {
                name: "IPAddress",
                type: "text",
                title: "IP Address",
                width: 110,
            },
            { name: "all", type: "text", title: "all", width: 90 },
            { type: "control", title: "Action", width: 50 },
        ],
    });

    $("#batchDelete").jsGrid({
        width: "100%",
        autoload: true,
        confirmDeleting: false,
        paging: true,
        controller: {
            loadData: function () {
                return db.alls;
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
        db.alls = $.map(db.alls, function (all) {
            return $.inArray(all, deletingClients) > -1 ? null : all;
        });
    };
})(jQuery);
