"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.categories, function (client) {
        return (
          (!filter.category ||
            category.category
              .toLowerCase()
              .includes(filter.category.toLowerCase())) &&
          (!filter.category ||
            category.category
              .toLowerCase()
              .includes(filter.category.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingClient) {
      this.categories.push(insertingClient);
    },

    updateItem: function (updatingClient) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingClient) {
      var clientIndex = $.inArray(deletingClient, this.clients);
      if (clientIndex > -1) this.categories.splice(clientIndex, 1);
    },
  };

  window.db = db;

  db.categories = [
    {
      category: "Main Course",
      gross: "Chicken",
    },
    {
      category: "Dessert",
      gross: "Cake",
    },
  ];
})();
