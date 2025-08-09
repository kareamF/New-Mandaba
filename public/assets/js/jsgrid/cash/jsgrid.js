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
      { name: "account", title: "Account", type: "text", width: 120 },
      { name: "description", title: "Description", type: "text", width: 150 },
      {
        name: "payment_method",
        title: "Payment Method",
        type: "text",
        width: 100,
      },
      {
        name: "payment_details",
        title: "Payment details",
        type: "text",
        width: 150,
      },
      { name: "debit", title: "Debit", type: "number", width: 80 },
      { name: "credit", title: "Credit", type: "number", width: 80 },
      {
        name: "account_balance",
        title: "Account Balance",
        type: "number",
        width: 100,
      },
      {
        name: "total_balance",
        title: "Total Balance",
        type: "number",
        width: 100,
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
