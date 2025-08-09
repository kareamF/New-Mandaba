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
      {
        name: "date",
        title: "Date",
        type: "text",
        width: 120,
      },
      {
        name: "reference_no",
        title: "Reference No",
        type: "text",
        width: 150,
      },
      {
        name: "location",
        title: "Location",
        type: "text",
        width: 150,
      },
      {
        name: "inventory",
        title: "Inventory",
        type: "text",
        width: 150,
      },
      {
        name: "supplier",
        title: "Supplier",
        type: "text",
        width: 150,
      },
      {
        name: "purchase_status",
        title: "Purchase Status",
        type: "text",
        width: 150,
      },
      {
        name: "payment_status",
        title: "Payment Status",
        type: "text",
        width: 150,
      },
      {
        name: "total_amount",
        title: "Total amount",
        type: "text",
        width: 150,
      },
      {
        name: "total_paid",
        title: "Total paid",
        type: "text",
        width: 150,
      },
      {
        name: "purchase_due",
        title: "Purchase Due",
        type: "text",
        width: 150,
      },
      {
        name: "purchase_return_due",
        title: "Purchase Return Due",
        type: "text",
        width: 170,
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
        return db.clients;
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
              $(this).is(":checked") ? selectItem(item) : unselectItem(item);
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
    db.clients = $.map(db.clients, function (client) {
      return $.inArray(client, deletingClients) > -1 ? null : client;
    });
  };
})(jQuery);
