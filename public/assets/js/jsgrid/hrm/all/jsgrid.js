// jsgrid table JS

(function ($) {
    "use strict";
    $("#allleavesScenario").jsGrid({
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
            { name: "ref_no", type: "text", title: "Reference No", width: 100 },
            {
                name: "leave_type",
                type: "text",
                title: "Leave Type",
                width: 120,
            },
            { name: "employee", type: "text", title: "Employee", width: 150 },
            { name: "date", type: "text", title: "Date", width: 150 },
            { name: "reason", type: "text", title: "Reason", width: 150 },
            {
                name: "status",
                type: "select",
                title: "Status",
                items: [
                    { Name: "Pending", Id: "Pending" },
                    { Name: "Approved", Id: "Approved" },
                    { Name: "Rejected", Id: "Rejected" },
                ],
                valueField: "Id",
                textField: "Name",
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
                return db.allleaves;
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
        db.allleaves = $.map(db.allleaves, function (allleave) {
            return $.inArray(allleave, deletingClients) > -1 ? null : allleave;
        });
    };
})(jQuery);
