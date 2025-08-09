// jsgrid table JS

(function ($) {
    "use strict";
    $("#pyrollGroupScenario").jsGrid({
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

            { name: "Name", type: "text", title: "Name", width: 120 },
            {
                name: "Status",
                type: "text",
                title: "Status",
                width: 90,
                itemTemplate: function (value) {
                    const color = value === "Completed" ? "green" : "orange";
                    return $("<span>").css("color", color).text(value);
                },
            },
            {
                name: "PaymentStatus",
                type: "text",
                title: "Payment Status",
                width: 100,
                itemTemplate: function (value) {
                    const color = value === "Paid" ? "green" : "red";
                    return $("<span>").css("color", color).text(value);
                },
            },
            {
                name: "GrossAmount",
                type: "text",
                title: "Total Gross Amount",
                width: 130,
            },
            { name: "AddedBy", type: "text", title: "Added By", width: 90 },
            { name: "Location", type: "text", title: "Location", width: 100 },
            {
                name: "CreatedAt",
                type: "text",
                title: "Created At",
                width: 100,
            },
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
                return db.payrollgroups;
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
        db.payrollgroups = $.map(db.payrollgroups, function (payrollgroup) {
            return $.inArray(payrollgroup, deletingClients) > -1
                ? null
                : payrollgroup;
        });
    };
})(jQuery);
