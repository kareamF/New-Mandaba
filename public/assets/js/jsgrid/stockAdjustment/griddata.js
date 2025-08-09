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
      date: "2025-07-01",
      reference_no: "ADJ-001",
      location: "Main Branch",
      inventory: "Warehouse A",
      adjustment_type: "Stock Increase",
      total_amount: 5000.0,
      amount_recovered: 5000.0,
      reason: "Inventory recount correction",
      added_by: "Admin",
    },
    {
      date: "2025-07-02",
      reference_no: "ADJ-002",
      location: "Giza Branch",
      inventory: "Store B",
      adjustment_type: "Stock Decrease",
      total_amount: 2500.0,
      amount_recovered: 2000.0,
      reason: "Damaged goods",
      added_by: "Staff1",
    },
    {
      date: "2025-07-03",
      reference_no: "ADJ-003",
      location: "Warehouse West",
      inventory: "Shelf 3C",
      adjustment_type: "Stock Increase",
      total_amount: 3000.0,
      amount_recovered: 3000.0,
      reason: "Uncounted stock found",
      added_by: "Supervisor",
    },
    {
      date: "2025-07-04",
      reference_no: "ADJ-004",
      location: "Alex Hub",
      inventory: "Cold Storage",
      adjustment_type: "Stock Decrease",
      total_amount: 1800.0,
      amount_recovered: 0.0,
      reason: "Expired items",
      added_by: "Admin",
    },
  ];
})();
