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
        title: "Actions",
        align: "center",
        width: 120,
        sorting: false,
        filtering: false,
        itemTemplate: function (_, item) {
          return $("<div>")
            .addClass("btn-group")
            .append(
              $("<button>")
                .attr("type", "button")
                .addClass(
                  "tw-dw-btn tw-dw-btn-xs tw-dw-btn-outline tw-dw-btn-info tw-w-max dropdown-toggle"
                )
                .attr("data-toggle", "dropdown")
                .attr("aria-expanded", "false")
                .html(
                  `Actions <span class="caret"></span><span class="sr-only">Toggle Dropdown</span>`
                )
            )
            .append(
              $("<ul>")
                .addClass("dropdown-menu dropdown-menu-left")
                .attr("role", "menu")
                .append(
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .addClass("pay_purchase_due")
                      .html(
                        '<i class="fas fa-money-bill-alt" aria-hidden="true"></i> Pay'
                      )
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .html(
                        '<i class="fas fa-eye" aria-hidden="true"></i> View'
                      )
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .addClass("edit_contact_button")
                      .html('<i class="glyphicon glyphicon-edit"></i> Edit')
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .addClass("delete_contact_button")
                      .html('<i class="glyphicon glyphicon-trash"></i> Delete')
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .addClass("update_contact_status")
                      .html('<i class="fas fa-power-off"></i> Deactivate')
                  ),
                  $("<li>").addClass("divider"),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .html(
                        '<i class="fas fa-scroll" aria-hidden="true"></i> Ledger'
                      )
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .html(
                        '<i class="fas fa-arrow-circle-down" aria-hidden="true"></i> Purchases'
                      )
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .html(
                        '<i class="fas fa-hourglass-half" aria-hidden="true"></i> Stock Report'
                      )
                  ),
                  $("<li>").append(
                    $("<a>")
                      .attr("href", "#")
                      .html(
                        '<i class="fas fa-paperclip" aria-hidden="true"></i> Documents &amp; Note'
                      )
                  )
                )
            );
        },
      },
      { name: "date", title: "Date", type: "text", width: 100 },
      { name: "invoice_no", title: "Invoice No.", type: "text", width: 100 },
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
      { name: "inventory", title: "Inventory", type: "text", width: 120 },
      {
        name: "payment_status",
        title: "Payment Status",
        type: "text",
        width: 120,
      },
      {
        name: "payment_method",
        title: "Payment Method",
        type: "text",
        width: 120,
      },
      {
        name: "total_amount",
        title: "Total amount",
        type: "number",
        width: 100,
      },
      { name: "total_paid", title: "Total paid", type: "number", width: 100 },
      { name: "sell_due", title: "Sell Due", type: "number", width: 100 },
      {
        name: "sell_return_due",
        title: "Sell Return Due",
        type: "number",
        width: 120,
      },
      {
        name: "shipping_status",
        title: "Shipping Status",
        type: "text",
        width: 120,
      },
      { name: "total_items", title: "Total Items", type: "number", width: 90 },
      { name: "added_by", title: "Added By", type: "text", width: 100 },
      { name: "sell_note", title: "Sell note", type: "text", width: 150 },
      { name: "staff_note", title: "Staff note", type: "text", width: 150 },
      {
        name: "shipping_details",
        title: "Shipping Details",
        type: "text",
        width: 180,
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
