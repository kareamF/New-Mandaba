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
      reference_no: "REF1001",
      customer_name: "Ahmed Ali",
      contact_number: "01012345678",
      location: "Giza",
      inventory: "Main Warehouse",
      total_items: 5,
      added_by: "Admin",
    },
    {
      date: "2025-07-02",
      reference_no: "REF1002",
      customer_name: "Sara Youssef",
      contact_number: "01123456789",
      location: "Cairo",
      inventory: "Branch A",
      total_items: 8,
      added_by: "Staff1",
    },
    {
      date: "2025-07-03",
      reference_no: "REF1003",
      customer_name: "Mohamed Samir",
      contact_number: "01234567890",
      location: "6 October",
      inventory: "Main Warehouse",
      total_items: 3,
      added_by: "Admin",
    },
    {
      date: "2025-07-04",
      reference_no: "REF1004",
      customer_name: "Hassan Tarek",
      contact_number: "01512345678",
      location: "Nasr City",
      inventory: "Branch B",
      total_items: 4,
      added_by: "Staff2",
    },
  ];
})();
