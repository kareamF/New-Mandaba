"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.clients, function (client) {
        return (
          (!filter.recipe ||
            client.recipe
              .toLowerCase()
              .includes(filter.recipe.toLowerCase())) &&
          (!filter.category ||
            client.category
              .toLowerCase()
              .includes(filter.category.toLowerCase())) &&
          (!filter.sub_category ||
            client.sub_category
              .toLowerCase()
              .includes(filter.sub_category.toLowerCase())) &&
          (!filter.quantity ||
            client.quantity
              .toLowerCase()
              .includes(filter.quantity.toLowerCase())) &&
          (!filter.price ||
            client.price.toLowerCase().includes(filter.price.toLowerCase())) &&
          (!filter.unit_price ||
            client.unit_price
              .toLowerCase()
              .includes(filter.unit_price.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingClient) {
      this.clients.push(insertingClient);
    },

    updateItem: function (updatingClient) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingClient) {
      var clientIndex = $.inArray(deletingClient, this.clients);
      if (clientIndex > -1) this.clients.splice(clientIndex, 1);
    },
  };

  window.db = db;

  db.clients = [
    {
      date: "2024-06-01",
      reference_no: "PUR-1001",
      location: "Main Branch",
      inventory: "Warehouse A",
      supplier: "ABC Supplies",
      purchase_status: "Received",
      payment_status: "Paid",
      total_amount: "5000",
      total_paid: "5000",
      purchase_due: "0",
      purchase_return_due: "0",
    },
    {
      date: "2024-06-10",
      reference_no: "PUR-1002",
      location: "Outlet 2",
      inventory: "Warehouse B",
      supplier: "XYZ Traders",
      purchase_status: "Pending",
      payment_status: "Partial",
      total_amount: "3000",
      total_paid: "1500",
      purchase_due: "1500",
      purchase_return_due: "200",
    },
    {
      date: "2024-06-10",
      reference_no: "PUR-1002",
      location: "Outlet 2",
      inventory: "Warehouse B",
      supplier: "XYZ Traders",
      purchase_status: "Pending",
      payment_status: "Partial",
      total_amount: "3000",
      total_paid: "6000",
      purchase_due: "6000",
      purchase_return_due: "200",
    },
  ];
})();
