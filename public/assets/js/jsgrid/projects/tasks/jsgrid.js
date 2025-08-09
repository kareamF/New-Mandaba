// jsgrid table JS

(function ($) {
    "use strict";
    $("#taskScenario").jsGrid({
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
            { name: "Project", type: "text", title: "Project", width: 100 },
            { name: "Subject", type: "text", title: "Subject", width: 150 },
            {
                name: "AssignedTo",
                type: "text",
                title: "Assigned To",
                width: 120,
            },
            {
                name: "Priority",
                type: "select",
                title: "Priority",
                items: ["Low", "Medium", "High"],
                valueField: "",
                textField: "",
            },
            {
                name: "StartDate",
                type: "text",
                title: "Start Date",
                width: 100,
            },
            { name: "DueDate", type: "text", title: "Due Date", width: 100 },
            {
                name: "Status",
                type: "select",
                title: "Status",
                items: ["Not Started", "In Progress", "Completed"],
                valueField: "",
                textField: "",
            },
            {
                name: "AssignedBy",
                type: "text",
                title: "Assigned By",
                width: 120,
            },
            {
                name: "CustomField1",
                type: "text",
                title: "Custom Field 1",
                width: 100,
            },
            {
                name: "CustomField2",
                type: "text",
                title: "Custom Field 2",
                width: 100,
            },
            {
                name: "CustomField3",
                type: "text",
                title: "Custom Field 3",
                width: 100,
            },
            {
                name: "CustomField4",
                type: "text",
                title: "Custom Field 4",
                width: 100,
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
                return db.tasks;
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
        db.tasks = $.map(db.tasks, function (task) {
            return $.inArray(task, deletingClients) > -1 ? null : task;
        });
    };
})(jQuery);
