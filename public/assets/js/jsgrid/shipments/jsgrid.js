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
      { name: "invoice_no", title: "Invoice No.", type: "text", width: 120 },
      {
        name: "customer_name",
        title: "Customer name",
        type: "text",
        width: 150,
      },
      {
        name: "contact_number",
        title: "Contact Number",
        type: "text",
        width: 120,
      },
      { name: "location", title: "Location", type: "text", width: 120 },
      {
        name: "delivery_person",
        title: "Delivery Person",
        type: "text",
        width: 130,
      },
      {
        name: "shipping_status",
        title: "Shipping Status",
        type: "text",
        width: 120,
      },
      {
        name: "payment_status",
        title: "Payment Status",
        type: "text",
        width: 120,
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
