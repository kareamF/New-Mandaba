"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.production, function (item) {
        return (
          (!filter.date ||
            item.date.toLowerCase().includes(filter.date.toLowerCase())) &&
          (!filter.reference_no ||
            item.reference_no
              .toLowerCase()
              .includes(filter.reference_no.toLowerCase())) &&
          (!filter.location ||
            item.location
              .toLowerCase()
              .includes(filter.location.toLowerCase())) &&
          (!filter.inventory ||
            item.inventory
              .toLowerCase()
              .includes(filter.inventory.toLowerCase())) &&
          (!filter.product ||
            item.product
              .toLowerCase()
              .includes(filter.product.toLowerCase())) &&
          (!filter.quantity ||
            item.quantity.toString().includes(filter.quantity.toString())) &&
          (!filter.total_cost ||
            item.total_cost.toString().includes(filter.total_cost.toString()))
        );
      });
    },

    insertItem: function (insertingItem) {
      this.production.push(insertingItem);
    },

    updateItem: function (updatingItem) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingItem) {
      var index = $.inArray(deletingItem, this.production);
      if (index > -1) this.production.splice(index, 1);
    },
  };

  window.db = db;

  db.production = [
    {
      date: "2025-07-17",
      reference_no: "INV-1001",
      location: "Warehouse A",
      inventory: "Main Stock",
      product: "Samsung A24",
      quantity: 20,
      total_cost: 48000.0,
    },
    {
      date: "2025-07-16",
      reference_no: "INV-1002",
      location: "Shop B",
      inventory: "Electronics",
      product: "iPhone 13",
      quantity: 5,
      total_cost: 50000.0,
    },
  ];
})();
