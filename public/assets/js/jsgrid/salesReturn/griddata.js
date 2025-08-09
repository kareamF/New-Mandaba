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
      invoice_no: "INV-1001",
      parent_sale: "N/A",
      customer_name: "Ahmed Ali",
      location: "Giza",
      inventory: "Main Warehouse",
      payment_status: "Paid",
      total_amount: 1500.0,
      payment_due: "0.00",
    },
    {
      date: "2025-07-02",
      invoice_no: "INV-1002",
      parent_sale: "INV-0999",
      customer_name: "Sara Youssef",
      location: "Cairo",
      inventory: "Branch A",
      payment_status: "Partial",
      total_amount: 2000.0,
      payment_due: "500.00",
    },
    {
      date: "2025-07-03",
      invoice_no: "INV-1003",
      parent_sale: "N/A",
      customer_name: "Mohamed Samir",
      location: "6 October",
      inventory: "Main Warehouse",
      payment_status: "Unpaid",
      total_amount: 3000.0,
      payment_due: "3000.00",
    },
    {
      date: "2025-07-04",
      invoice_no: "INV-1004",
      parent_sale: "INV-1002",
      customer_name: "Hassan Tarek",
      location: "Nasr City",
      inventory: "Branch B",
      payment_status: "Paid",
      total_amount: 1200.0,
      payment_due: "0.00",
    },
  ];
})();
