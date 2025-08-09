// jsgrid table JS

(function ($) {
    "use strict";
    $("#todoScenario").jsGrid({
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
            { name: "added_on", type: "text", title: "Added On", width: 100 },
            { name: "task_id", type: "text", title: "Task ID", width: 80 },
            { name: "task", type: "text", title: "Task", width: 150 },
            { name: "status", type: "text", title: "Status", width: 100 },
            {
                name: "start_date",
                type: "text",
                title: "Start Date",
                width: 100,
            },
            { name: "end_date", type: "text", title: "End Date", width: 100 },
            {
                name: "estimated_hours",
                type: "number",
                title: "Estimated Hours",
                width: 80,
            },
            {
                name: "assigned_by",
                type: "text",
                title: "Assigned By",
                width: 120,
            },
            {
                name: "assigned_to",
                type: "text",
                title: "Assigned To",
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
                return db.todos;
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
        db.todos = $.map(db.todos, function (todo) {
            return $.inArray(todo, deletingClients) > -1 ? null : todo;
        });
    };
})(jQuery);
