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
      { name: "date", title: "Date", type: "text", width: 100 },
      { name: "reference_no", title: "Reference No", type: "text", width: 120 },
      {
        name: "location_from",
        title: "Location (From)",
        type: "text",
        width: 130,
      },
      { name: "stock_from", title: "Stock (From)", type: "text", width: 120 },
      { name: "location_to", title: "Location (To)", type: "text", width: 130 },
      { name: "stock_to", title: "Stock (To)", type: "text", width: 120 },
      { name: "status", title: "Status", type: "text", width: 100 },
      {
        name: "shipping_charges",
        title: "Shipping Charges",
        type: "number",
        width: 120,
      },
      {
        name: "total_amount",
        title: "Total Amount",
        type: "number",
        width: 100,
      },
      { name: "notes", title: "Additional Notes", type: "text", width: 200 },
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
