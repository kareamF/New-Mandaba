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
      reference_no: "EXP-1001",
      recurring_details: "Monthly subscription",
      expense_category: "Utilities",
      sub_category: "Internet",
      location: "Cairo",
      payment_status: "Paid",
      tax: 15.0,
      total_amount: 250.0,
      payment_due: 0.0,
      expense_for: "Office",
      contact: "Vodafone Egypt",
      expense_note: "July internet bill",
      added_by: "Kareem",
    },
    {
      date: "2025-07-16",
      reference_no: "EXP-1002",
      recurring_details: "One-time",
      expense_category: "Supplies",
      sub_category: "Stationery",
      location: "Giza",
      payment_status: "Due",
      tax: 10.0,
      total_amount: 120.0,
      payment_due: 120.0,
      expense_for: "Admin",
      contact: "Al-Ahram Stationery",
      expense_note: "Pens & notebooks",
      added_by: "Sara",
    },
  ];
})();
