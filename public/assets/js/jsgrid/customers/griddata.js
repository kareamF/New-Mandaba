"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.clients, function (client) {
        return (
          (!filter.id ||
            client.id.toLowerCase().includes(filter.id.toLowerCase())) &&
          (!filter.buisness ||
            client.buisness
              .toLowerCase()
              .includes(filter.buisness.toLowerCase())) &&
          (!filter.Email ||
            client.Email.toLowerCase().includes(filter.Email.toLowerCase())) &&
          (!filter.name ||
            client.name.toLowerCase().includes(filter.name.toLowerCase())) &&
          (!filter.tax ||
            client.tax.toLowerCase().includes(filter.tax.toLowerCase())) &&
          (!filter.pay ||
            client.pay.toLowerCase().includes(filter.pay.toLowerCase())) &&
          (!filter.balance ||
            client.balance
              .toLowerCase()
              .includes(filter.balance.toLowerCase())) &&
          (!filter.advance ||
            client.advance
              .toLowerCase()
              .includes(filter.advance.toLowerCase())) &&
          (!filter.due ||
            client.due.toLowerCase().includes(filter.due.toLowerCase())) &&
          (!filter.added ||
            client.added.toLowerCase().includes(filter.added.toLowerCase())) &&
          (!filter.address ||
            client.address
              .toLowerCase()
              .includes(filter.address.toLowerCase())) &&
          (!filter.mobile ||
            client.mobile
              .toLowerCase()
              .includes(filter.mobile.toLowerCase())) &&
          (!filter.total ||
            client.total.toLowerCase().includes(filter.total.toLowerCase())) &&
          (!filter.totReturn ||
            client.totReturn
              .toLowerCase()
              .includes(filter.totReturn.toLowerCase()))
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
