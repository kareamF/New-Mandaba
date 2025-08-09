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
      name: "Main Office Account",
      account_type: "Bank",
      account_sub_type: "Savings",
      account_number: "123456789",
      note: "Main operational account",
      balance: 10500.75,
      account_details: "National Bank, Cairo Branch",
      added_by: "Kareem",
    },
    {
      name: "Petty Cash",
      account_type: "Cash",
      account_sub_type: "On Hand",
      account_number: "N/A",
      note: "Used for daily expenses",
      balance: 750.0,
      account_details: "Drawer 1 - Admin Desk",
      added_by: "Sara",
    },
  ];
})();
