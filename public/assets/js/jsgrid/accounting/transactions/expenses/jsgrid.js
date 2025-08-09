// jsgrid table JS

(function ($) {
    "use strict";
    $("#expenseScenario").jsGrid({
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
            { name: "date", title: "Date", type: "text", width: 90 },
            {
                name: "reference_no",
                title: "Reference No",
                type: "text",
                width: 100,
            },
            {
                name: "recurring",
                title: "Recurring details",
                type: "text",
                width: 120,
            },
            {
                name: "category",
                title: "Expense Category",
                type: "text",
                width: 120,
            },
            {
                name: "sub_category",
                title: "Sub category",
                type: "text",
                width: 120,
            },
            { name: "location", title: "Location", type: "text", width: 100 },
            {
                name: "payment_status",
                title: "Payment Status",
                type: "text",
                width: 110,
            },
            { name: "tax", title: "Tax", type: "text", width: 60 },
            {
                name: "total_amount",
                title: "Total amount",
                type: "text",
                width: 100,
            },
            {
                name: "payment_due",
                title: "Payment due",
                type: "text",
                width: 100,
            },
            {
                name: "expense_for",
                title: "Expense for",
                type: "text",
                width: 110,
            },
            { name: "contact", title: "Contact", type: "text", width: 110 },
            { name: "expense", title: "Expense", type: "text", width: 150 },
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
                return db.expenses;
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
        db.expenses = $.map(db.expenses, function (expense) {
            return $.inArray(expense, deletingClients) > -1 ? null : expense;
        });
    };
})(jQuery);
