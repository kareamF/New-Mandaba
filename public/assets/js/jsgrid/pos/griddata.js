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
      date: "2025-07-01",
      invoice_no: "INV1001",
      customer_name: "Ahmed Ali",
      contact_number: "01012345678",
      location: "Giza",
      inventory: "Main Warehouse",
      payment_status: "Paid",
      payment_method: "Cash",
      total_amount: 1500.0,
      total_paid: 1500.0,
      sell_due: 0.0,
      sell_return_due: 0.0,
      shipping_status: "Delivered",
      total_items: 5,
      added_by: "Admin",
      sell_note: "Urgent delivery",
      staff_note: "Handled by Kareem",
      shipping_details: "Shipped via Aramex",
    },
    {
      date: "2025-07-02",
      invoice_no: "INV1002",
      customer_name: "Sara Youssef",
      contact_number: "01123456789",
      location: "Cairo",
      inventory: "Branch A",
      payment_status: "Partial",
      payment_method: "Card",
      total_amount: 2000.0,
      total_paid: 1000.0,
      sell_due: 1000.0,
      sell_return_due: 0.0,
      shipping_status: "Pending",
      total_items: 8,
      added_by: "Staff1",
      sell_note: "Gift wrap",
      staff_note: "Awaiting restock",
      shipping_details: "To be shipped via DHL",
    },
    {
      date: "2025-07-03",
      invoice_no: "INV1003",
      customer_name: "Mohamed Samir",
      contact_number: "01234567890",
      location: "6 October",
      inventory: "Main Warehouse",
      payment_status: "Unpaid",
      payment_method: "Bank Transfer",
      total_amount: 3000.0,
      total_paid: 0.0,
      sell_due: 3000.0,
      sell_return_due: 0.0,
      shipping_status: "Cancelled",
      total_items: 3,
      added_by: "Admin",
      sell_note: "",
      staff_note: "Customer will reorder",
      shipping_details: "Cancelled by customer",
    },
    {
      date: "2025-07-04",
      invoice_no: "INV1004",
      customer_name: "Hassan Tarek",
      contact_number: "01512345678",
      location: "Nasr City",
      inventory: "Branch B",
      payment_status: "Paid",
      payment_method: "Cash",
      total_amount: 1200.0,
      total_paid: 1200.0,
      sell_due: 0.0,
      sell_return_due: 200.0,
      shipping_status: "Returned",
      total_items: 4,
      added_by: "Staff2",
      sell_note: "Customer returned item",
      staff_note: "Refund processed",
      shipping_details: "Returned via courier",
    },
  ];
})();
