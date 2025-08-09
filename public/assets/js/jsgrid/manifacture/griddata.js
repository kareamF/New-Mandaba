"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.clients, function (client) {
        return (
          (!filter.recipe ||
            client.recipe
              .toLowerCase()
              .includes(filter.recipe.toLowerCase())) &&
          (!filter.category ||
            client.category
              .toLowerCase()
              .includes(filter.category.toLowerCase())) &&
          (!filter.sub_category ||
            client.sub_category
              .toLowerCase()
              .includes(filter.sub_category.toLowerCase())) &&
          (!filter.quantity ||
            client.quantity
              .toLowerCase()
              .includes(filter.quantity.toLowerCase())) &&
          (!filter.price ||
            client.price.toLowerCase().includes(filter.price.toLowerCase())) &&
          (!filter.unit_price ||
            client.unit_price
              .toLowerCase()
              .includes(filter.unit_price.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingClient) {
      this.clients.push(insertingClient);
    },

    updateItem: function (updatingClient) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingClient) {
      var clientIndex = $.inArray(deletingClient, this.clients);
      if (clientIndex > -1) this.clients.splice(clientIndex, 1);
    },
  };

  window.db = db;

  db.clients = [
    {
      recipe: "Grilled Chicken",
      category: "Main Course",
      sub_category: "Chicken",
      quantity: "2",
      price: "100",
      unit_price: "50",
    },
    {
      recipe: "Chocolate Cake",
      category: "Dessert",
      sub_category: "Cake",
      quantity: "1",
      price: "80",
      unit_price: "80",
    },
  ];
})();
