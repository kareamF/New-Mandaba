"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.invoices, function (invoice) {
        return (
          (!filter.invoice ||
            invoice.invoice
              .toLowerCase()
              .includes(filter.invoice.toLowerCase())) &&
          (!filter.invoice ||
            invoice.gross.toLowerCase().includes(filter.gross.toLowerCase()))
        );
      });
    },

    insertItem: function (insertinginvoice) {
      this.invoices.push(insertinginvoice);
    },

    updateItem: function (updatinginvoice) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletinginvoice) {
      var invoiceIndex = $.inArray(deletinginvoice, this.invoices);
      if (invoiceIndex > -1) this.invoices.splice(invoiceIndex, 1);
    },
  };

  window.db = db;

  db.invoices = [
    {
      invoice: "Awesome Shop",
      gross: "$20.00",
    },
    {
      invoice: "Chocolate Cake",
      gross: "$100.00",
    },
  ];
})();
