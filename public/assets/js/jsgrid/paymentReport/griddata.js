"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.clients, function (client) {
        return (
          (!filter.category ||
            client.category
              .toLowerCase()
              .includes(filter.category.toLowerCase())) &&
          (!filter.code ||
            client.code.toLowerCase().includes(filter.code.toLowerCase())) &&
          (!filter.description ||
            client.description
              .toLowerCase()
              .includes(filter.description.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingClient) {
      this.clients.push(insertingClient);
    },
    updateItem: function (updatingClient) {},

    deleteItem: function (deletingClient) {
      var clientIndex = $.inArray(deletingClient, this.clients);
      this.clients.splice(clientIndex, 1);
    },
  };
  window.db = db;
  db.countries = [
    { Name: "India", Id: 0 },
    { Name: "United States", Id: 1 },
    { Name: "Canada", Id: 2 },
    { Name: "United Kingdom", Id: 3 },
    { Name: "France", Id: 4 },
    { Name: "Brazil", Id: 5 },
    { Name: "China", Id: 6 },
    { Name: "Russia", Id: 7 },
  ];
  db.clients = [
    {
      date: "2025-07-17",
      payment_ref_no: "PAY-20250717-001",
      invoice_ref_no: "INV-1542",
      amount: 1200.0,
      payment_type: "Bank Transfer",
      account: "Main Office Account",
      description: "Payment for July services",
    },
    {
      date: "2025-07-16",
      payment_ref_no: "PAY-20250716-002",
      invoice_ref_no: "EXP-558",
      amount: 250.0,
      payment_type: "Cash",
      account: "Petty Cash",
      description: "Courier expense",
    },
  ];
})();
