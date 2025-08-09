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
      reference_no: "TRF-1001",
      location_from: "Cairo Branch",
      stock_from: "Warehouse A",
      location_to: "Giza Branch",
      stock_to: "Warehouse B",
      status: "Completed",
      shipping_charges: 50.0,
      total_amount: 1500.0,
      notes: "Transferred with no issues",
    },
    {
      date: "2025-07-02",
      reference_no: "TRF-1002",
      location_from: "Alexandria Hub",
      stock_from: "Stockroom 1",
      location_to: "Tanta Branch",
      stock_to: "Stockroom 2",
      status: "Pending",
      shipping_charges: 75.0,
      total_amount: 2200.0,
      notes: "Awaiting driver confirmation",
    },
    {
      date: "2025-07-03",
      reference_no: "TRF-1003",
      location_from: "Main Office",
      stock_from: "Main Warehouse",
      location_to: "Online Fulfillment",
      stock_to: "Shelf 3B",
      status: "In Transit",
      shipping_charges: 30.0,
      total_amount: 1800.0,
      notes: "ETA 2 days",
    },
    {
      date: "2025-07-04",
      reference_no: "TRF-1004",
      location_from: "Heliopolis",
      stock_from: "Cold Storage",
      location_to: "Zayed",
      stock_to: "Branch Storage",
      status: "Cancelled",
      shipping_charges: 0.0,
      total_amount: 0.0,
      notes: "Shipment canceled due to stock error",
    },
  ];
})();
