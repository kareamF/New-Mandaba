"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.products, function (product) {
        return (
          (!filter.product ||
            product.product
              .toLowerCase()
              .includes(filter.product.toLowerCase())) &&
          (!filter.business_location ||
            product.business_location
              .toLowerCase()
              .includes(filter.business_location.toLowerCase())) &&
          (!filter.unit_purchase_price ||
            product.unit_purchase_price
              .toLowerCase()
              .includes(filter.unit_purchase_price.toLowerCase())) &&
          (!filter.selling_price ||
            product.selling_price
              .toLowerCase()
              .includes(filter.selling_price.toLowerCase())) &&
          (!filter.current_stock ||
            product.current_stock
              .toLowerCase()
              .includes(filter.current_stock.toLowerCase())) &&
          (!filter.product_type ||
            product.product_type
              .toLowerCase()
              .includes(filter.product_type.toLowerCase())) &&
          (!filter.category ||
            product.category
              .toLowerCase()
              .includes(filter.category.toLowerCase())) &&
          (!filter.brand ||
            product.brand.toLowerCase().includes(filter.brand.toLowerCase())) &&
          (!filter.tax ||
            product.tax.toLowerCase().includes(filter.tax.toLowerCase())) &&
          (!filter.sku ||
            product.sku.toLowerCase().includes(filter.sku.toLowerCase()))
        );
      });
    },

    insertItem: function (item) {
      this.products.push(item);
    },

    updateItem: function (item) {
      // implement update logic here if needed
    },

    deleteItem: function (item) {
      const index = $.inArray(item, this.products);
      if (index > -1) this.products.splice(index, 1);
    },
  };

  window.db = db;

  db.products = [
    {
      product_image: "https://via.placeholder.com/50",
      product: "Laptop",
      business_location: "Cairo Warehouse",
      unit_purchase_price: "1000",
      selling_price: "1200",
      current_stock: "25",
      product_type: "Electronics",
      category: "Computers",
      brand: "Dell",
      tax: "10%",
      sku: "LAP123",
    },
    {
      product_image: "https://via.placeholder.com/50",
      product: "Wireless Mouse",
      business_location: "Alex Branch",
      unit_purchase_price: "50",
      selling_price: "75",
      current_stock: "100",
      product_type: "Accessories",
      category: "Peripherals",
      brand: "Logitech",
      tax: "5%",
      sku: "MSE456",
    },
  ];
})();
