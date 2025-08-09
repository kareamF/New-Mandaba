// jsgrid table JS

(function ($) {
    "use strict";
    $("#outputScenario").jsGrid({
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
                name: "invoiceNo",
                type: "text",
                title: "Invoice No.",
                width: 110,
            },
            {
                name: "customerName",
                type: "text",
                title: "Customer Name",
                width: 120,
            },
            { name: "location", type: "text", title: "Location", width: 100 },
            {
                name: "paymentStatus",
                type: "text",
                title: "Payment Status",
                width: 90,
                itemTemplate: function (value) {
                    const color =
                        {
                            Paid: "green",
                            Partial: "orange",
                            Unpaid: "red",
                        }[value] || "gray";

                    return $("<span>")
                        .text(value)
                        .css({
                            color: "white",
                            backgroundColor: color,
                            padding: "3px 6px",
                            borderRadius: "4px",
                            fontSize: "0.9em",
                        });
                },
            },
            {
                name: "totalAmount",
                type: "number",
                title: "Total Amount",
                width: 90,
            },
            {
                name: "totalPaid",
                type: "number",
                title: "Total Paid",
                width: 90,
            },
            {
                name: "totalRemaining",
                type: "number",
                title: "Total Remaining",
                width: 90,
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
                return db.outputs;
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
        deleteoutputsFromDb(selectedItems);
        var $grid = $("#batchDelete");
        $grid.jsGrid("option", "pageIndex", 1);
        $grid.jsGrid("loadData");
        selectedItems = [];
    };
    var deleteoutputsFromDb = function (deletingoutputs) {
        db.outputs = $.map(db.outputs, function (output) {
            return $.inArray(output, deletingoutputs) > -1 ? null : output;
        });
    };
})(jQuery);
