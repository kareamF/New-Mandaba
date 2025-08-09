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
            { name: "date", type: "text", title: "Date", width: 80 },
            {
                name: "referenceNo",
                type: "text",
                title: "Reference No",
                width: 100,
            },
            { name: "location", type: "text", title: "Location", width: 100 },
            { name: "inventory", type: "text", title: "Inventory", width: 100 },
            {
                name: "adjustmentType",
                type: "text",
                title: "Adjustment type",
                width: 100,
            },
            {
                name: "totalAmount",
                type: "number",
                title: "Total Amount",
                width: 90,
            },
            {
                name: "totalRecovered",
                type: "number",
                title: "Total amount recovered",
                width: 120,
            },
            { name: "reason", type: "text", title: "Reason", width: 150 },
            { name: "addedBy", type: "text", title: "Added By", width: 90 },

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
                return db.projects;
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
        deleteprojectsFromDb(selectedItems);
        var $grid = $("#batchDelete");
        $grid.jsGrid("option", "pageIndex", 1);
        $grid.jsGrid("loadData");
        selectedItems = [];
    };
    var deleteprojectsFromDb = function (deletingprojects) {
        db.projects = $.map(db.projects, function (project) {
            return $.inArray(project, deletingprojects) > -1 ? null : project;
        });
    };
})(jQuery);
