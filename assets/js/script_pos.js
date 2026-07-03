// Product Search
$("#searchp").on("keyup", function () {
  var seterm = $(this).val().toLowerCase();

  $(".products_list").each(function () {
    let match = $(this).text().toLowerCase().indexOf(seterm) > -1;
    $(this).closest(".col-lg-3, .col-md-4, .col-sm-6").toggle(match);
  });
});
