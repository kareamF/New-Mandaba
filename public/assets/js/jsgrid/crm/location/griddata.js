"use strict";
(function () {
  var db = {
    loadData: function (filter) {
      return $.grep(this.locations, function (location) {
        return (
          (!filter.location ||
            location.location
              .toLowerCase()
              .includes(filter.location.toLowerCase())) &&
          (!filter.location ||
            location.gross.toLowerCase().includes(filter.gross.toLowerCase()))
        );
      });
    },

    insertItem: function (insertinglocation) {
      this.locations.push(insertinglocation);
    },

    updateItem: function (updatinglocation) {
      // يمكنك إضافة منطق التعديل هنا إذا أردت
    },

    deleteItem: function (deletinglocation) {
      var locationIndex = $.inArray(deletinglocation, this.locations);
      if (locationIndex > -1) this.locations.splice(locationIndex, 1);
    },
  };

  window.db = db;

  db.locations = [
    {
      location: "Awesome Shop",
      gross: "$20.00",
    },
    {
      location: "Chocolate Cake",
      gross: "$100.00",
    },
  ];
})();
