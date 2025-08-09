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
      invoice_no: "INV-2001",
      customer_name: "Ahmed Nabil",
      contact_number: "01012345678",
      location: "Giza",
      delivery_person: "Omar Hamed",
      shipping_status: "Delivered",
      payment_status: "Paid",
    },
    {
      date: "2025-07-02",
      invoice_no: "INV-2002",
      customer_name: "Laila Mostafa",
      contact_number: "01123456789",
      location: "Cairo",
      delivery_person: "Hassan Fathi",
      shipping_status: "Pending",
      payment_status: "Partial",
    },
    {
      date: "2025-07-03",
      invoice_no: "INV-2003",
      customer_name: "Karim Tarek",
      contact_number: "01234567890",
      location: "October City",
      delivery_person: "Mona Adel",
      shipping_status: "Shipped",
      payment_status: "Unpaid",
    },
    {
      date: "2025-07-04",
      invoice_no: "INV-2004",
      customer_name: "Nour El Din",
      contact_number: "01512345678",
      location: "Nasr City",
      delivery_person: "Youssef H.",
      shipping_status: "Returned",
      payment_status: "Paid",
    },
  ];
})();
