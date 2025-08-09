// jsgrid table JS

(function ($) {
    "use strict";
    $("#alllpayrollScenario").jsGrid({
        width: "100%",
        filtering: true,
        editing: true,
        inserting: false,
        sorting: true,
        paging: true,
        autoload: true,
        pageSize: 15,
        pageButtonCount: 5,
        deleteConfirm: "Do you reallpayrolly want to delete the item?",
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

            { name: "Employee", type: "text", title: "Employee", width: 120 },
            {
                name: "Department",
                type: "text",
                title: "Department",
                width: 120,
            },
            {
                name: "Designation",
                type: "text",
                title: "Designation",
                width: 120,
            },
            {
                name: "MonthYear",
                type: "text",
                title: "Month/Year",
                width: 120,
            },
            { name: "RefNo", type: "text", title: "Reference No", width: 100 },
            {
                name: "TotalAmount",
                type: "text",
                title: "Total Amount",
                width: 100,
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
                return db.allpayrolls;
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
        db.allpayrolls = $.map(db.allpayrolls, function (allpayroll) {
            return $.inArray(allpayroll, deletingClients) > -1
                ? null
                : allpayroll;
        });
    };
})(jQuery);
