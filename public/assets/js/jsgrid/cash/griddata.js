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
      account: "Main Office Account",
      description: "Utility Bill Payment",
      payment_method: "Bank Transfer",
      payment_details: "Invoice #4582 - Electricity",
      debit: 500.0,
      credit: 0.0,
      account_balance: 9500.75,
      total_balance: 15000.0,
    },
    {
      date: "2025-07-16",
      account: "Petty Cash",
      description: "Stationery Purchase",
      payment_method: "Cash",
      payment_details: "Al-Ahram Receipt #556",
      debit: 0.0,
      credit: 120.0,
      account_balance: 870.0,
      total_balance: 15000.0,
    },
  ];
})();
