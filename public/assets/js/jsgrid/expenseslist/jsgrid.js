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
      { name: "reference_no", title: "Reference No", type: "text", width: 100 },
      {
        name: "recurring_details",
        title: "Recurring details",
        type: "text",
        width: 120,
      },
      {
        name: "expense_category",
        title: "Expense Category",
        type: "text",
        width: 120,
      },
      { name: "sub_category", title: "Sub category", type: "text", width: 100 },
      { name: "location", title: "Location", type: "text", width: 100 },
      {
        name: "payment_status",
        title: "Payment Status",
        type: "text",
        width: 100,
      },
      { name: "tax", title: "Tax", type: "number", width: 60 },
      {
        name: "total_amount",
        title: "Total amount",
        type: "number",
        width: 100,
      },
      { name: "payment_due", title: "Payment due", type: "number", width: 100 },
      { name: "expense_for", title: "Expense for", type: "text", width: 100 },
      { name: "contact", title: "Contact", type: "text", width: 120 },
      { name: "expense_note", title: "Expense note", type: "text", width: 150 },
      { name: "added_by", title: "Added By", type: "text", width: 100 },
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
