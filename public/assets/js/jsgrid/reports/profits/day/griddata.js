"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.days, function (day) {
        return (
          (!filter.day ||
            day.day.toLowerCase().includes(filter.day.toLowerCase())) &&
          (!filter.day ||
            day.gross.toLowerCase().includes(filter.gross.toLowerCase()))
        );
      });
    },

    insertItem: function (insertingday) {
      this.days.push(insertingday);
    },

    updayItem: function (updatingday) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletingday) {
      var dayIndex = $.inArray(deletingday, this.days);
      if (dayIndex > -1) this.days.splice(dayIndex, 1);
    },
  };

  window.db = db;

  db.days = [
    {
      day: "Monday",
      gross: "$2000.00",
    },
    {
      day: "Tuesday",
      gross: "$10000.00",
    },
    {
      day: "wednesday",
      gross: "$5000.00",
    },
    {
      day: "Thursday",
      gross: "$30000.00",
    },
  ];
})();
