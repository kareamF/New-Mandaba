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
      {
        name: "product_image",
        title: "Product Image",
        width: 100,
        sorting: false,
        filtering: false,
        itemTemplate: function (value, item) {
          return $("<img>")
            .attr("src", item.product_image) // ← تأكد أن الحقل فيه رابط صورة
            .css({
              width: "50px",
              height: "50px",
              objectFit: "cover",
              borderRadius: "4px",
            });
        },
      },
      { name: "product", title: "Product", type: "text", width: 150 },
      {
        name: "business_location",
        title: "Business Location",
        type: "text",
        width: 150,
      },
      {
        name: "unit_purchase_price",
        title: "Unit Purchase Price",
        type: "text",
        width: 150,
      },
      {
        name: "selling_price",
        title: "Selling Price",
        type: "text",
        width: 150,
      },
      {
        name: "current_stock",
        title: "Current Stock",
        type: "text",
        width: 120,
      },
      { name: "product_type", title: "Product Type", type: "text", width: 150 },
      { name: "category", title: "Category", type: "text", width: 150 },
      { name: "brand", title: "Brand", type: "text", width: 150 },
      { name: "tax", title: "Tax", type: "text", width: 100 },
      { name: "sku", title: "SKU", type: "text", width: 150 },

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
