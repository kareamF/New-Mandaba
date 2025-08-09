// jsgrid table JS

(function ($) {
    "use strict";
    $("#followScenario").jsGrid({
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
            { name: "contact", type: "text", title: "Contact", width: 100 },
            {
                name: "start_datetime",
                type: "text",
                title: "Start Datetime",
                width: 120,
            },
            {
                name: "end_datetime",
                type: "text",
                title: "End Datetime",
                width: 120,
            },
            { name: "status", type: "text", title: "Status", width: 80 },
            {
                name: "follow_up_type",
                type: "text",
                title: "Follow Up Type",
                width: 100,
            },
            {
                name: "followup_category",
                type: "text",
                title: "Followup Category",
                width: 120,
            },
            {
                name: "assigned_to",
                type: "text",
                title: "Assigned to",
                width: 100,
            },
            {
                name: "description",
                type: "text",
                title: "Description",
                width: 150,
            },
            {
                name: "additional_info",
                type: "text",
                title: "Additional Info",
                width: 150,
            },
            { name: "title", type: "text", title: "Title", width: 100 },
            { name: "added_by", type: "text", title: "Added By", width: 80 },
            { name: "added_on", type: "text", title: "Added On", width: 90 },
        ],
    });

    $("#batchDelete").jsGrid({
        width: "100%",
        autoload: true,
        confirmDeleting: false,
        paging: true,
        controller: {
            loadData: function () {
                return db.categories;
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
        db.categories = $.map(db.categories, function (category) {
            return $.inArray(category, deletingClients) > -1 ? null : category;
        });
    };
})(jQuery);
