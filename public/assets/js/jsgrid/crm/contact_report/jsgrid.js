// jsgrid table JS

(function ($) {
    "use strict";
    $("#contactReportScenario").jsGrid({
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
            { name: "contact", type: "text", title: "Contact", width: 120 },
            {
                name: "scheduled",
                type: "number",
                title: "Scheduled",
                width: 80,
            },
            { name: "open", type: "number", title: "Open", width: 60 },
            {
                name: "cancelled",
                type: "number",
                title: "Cancelled",
                width: 80,
            },
            {
                name: "completed",
                type: "number",
                title: "Completed",
                width: 80,
            },
            { name: "others", type: "number", title: "Others", width: 60 },
            {
                name: "total_followups",
                type: "number",
                title: "Total follow ups",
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
                return db.contactReport;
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
        db.contactReport = $.map(db.contactReport, function (contactReport) {
            return $.inArray(contactReport, deletingClients) > -1
                ? null
                : contactReport;
        });
    };
})(jQuery);
