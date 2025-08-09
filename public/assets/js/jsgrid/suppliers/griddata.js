"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.clients, function (client) {
        return (
          (!filter.Name || client.Name.indexOf(filter.Name) > -1) &&
          (!filter.Age || client.Age === filter.Age) &&
          (!filter.Address || client.Address.indexOf(filter.Address) > -1) &&
          (!filter.Country || client.Country === filter.Country) &&
          (filter.Married === undefined || client.Married === filter.Married)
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
      id: "1",
      buisness: "daboos inc",
      Email: "daboos@gmail.com",
      name: "daboos",
      tax: "123456",
      pay: "30 days",
      balance: "1000",
      advance: "200",
      due: "800",
      added: "2024-06-01",
      address: "Cairo, Egypt",
      mobile: "01000000000",
      total: "500",
      totReturn: "50",
    },
    {
      id: "2",
      buisness: "kaream group",
      Email: "kaream@gmail.com",
      name: "kaream",
      tax: "789012",
      pay: "15 days",
      balance: "2000",
      advance: "500",
      due: "1500",
      added: "2024-06-10",
      address: "Alexandria, Egypt",
      mobile: "01111111111",
      total: "700",
      totReturn: "100",
    },
  ];
})();
