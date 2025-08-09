"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.customers, function (customer) {
        return (
          (!filter.customer ||
            customer.customer
              .toLowerCase()
              .includes(filter.customer.toLowerCase())) &&
          (!filter.customer ||
            customer.gross.toLowerCase().includes(filter.gross.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingcustomer) {
      this.customers.push(insertingcustomer);
    },

    upcustomerItem: function (updatingcustomer) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingcustomer) {
      var customerIndex = $.inArray(deletingcustomer, this.customers);
      if (customerIndex > -1) this.customers.splice(customerIndex, 1);
    },
  };

  window.db = db;

  db.customers = [
    {
      customer: "NTC",
      gross: "$20.00",
    },
    {
      customer: "PWC",
      gross: "$100.00",
    },
  ];
})();
