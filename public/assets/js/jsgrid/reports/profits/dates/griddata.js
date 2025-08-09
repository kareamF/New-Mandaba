"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.dates, function (date) {
        return (
          (!filter.date ||
            date.date.toLowerCase().includes(filter.date.toLowerCase())) &&
          (!filter.date ||
            date.gross.toLowerCase().includes(filter.gross.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingdate) {
      this.dates.push(insertingdate);
    },

    updateItem: function (updatingdate) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingdate) {
      var dateIndex = $.inArray(deletingdate, this.dates);
      if (dateIndex > -1) this.dates.splice(dateIndex, 1);
    },
  };

  window.db = db;

  db.dates = [
    {
      date: "07/20/2025",
      gross: "$20.00",
    },
    {
      date: "07/20/2025",
      gross: "$100.00",
    },
  ];
})();
