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
      name: "Summer Sale",
      starts_at: "2025-07-01",
      ends_at: "2025-07-15",
      discount_amount: 20,
      priority: 1,
      brand: "Nike",
      category: "Footwear",
      products: "Air Max, ZoomX",
      location: "All Branches",
    },
    {
      name: "Back to School",
      starts_at: "2025-08-01",
      ends_at: "2025-08-31",
      discount_amount: 15,
      priority: 2,
      brand: "Adidas",
      category: "Backpacks",
      products: "School Bag A, School Bag B",
      location: "Cairo Branch",
    },
    {
      name: "Winter Clearance",
      starts_at: "2025-01-10",
      ends_at: "2025-01-31",
      discount_amount: 50,
      priority: 3,
      brand: "North Face",
      category: "Jackets",
      products: "Jacket 101, Jacket 202",
      location: "Outlet Only",
    },
    {
      name: "New Year Deal",
      starts_at: "2025-12-25",
      ends_at: "2026-01-05",
      discount_amount: 10,
      priority: 4,
      brand: "Generic",
      category: "All Categories",
      products: "All Products",
      location: "Online",
    },
  ];
})();
