const ctx = document.getElementById("myChart");
let myChart; // store chart instance

function loadChart(year) {
  $.ajax({
    url: "bargraph.php",
    type: "GET",
    data: { year: year },
    success: function (result) {
      let value = JSON.parse(result);

      let total = new Array(12).fill(0);

      value.forEach(item => {
        total[item.month - 1] = item.total;
      });

      // destroy old chart before creating new one
      if (myChart) {
        myChart.destroy();
      }

      myChart = new Chart(ctx, {
        type: "bar",
        data: {
          labels: [
            "Jan","Feb","Mar","Apr","May","Jun",
            "Jul","Aug","Sep","Oct","Nov","Dec"
          ],
          datasets: [{
  label: "Total Sales (" + year + ")",
  data: total,
  borderWidth: 1,
  backgroundColor: PRIMARY_COLOR + "99",
  borderColor: PRIMARY_COLOR,
}]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: { beginAtZero: true }
          }
        }
      });
    }
  });
}

$(document).ready(function () {
  let selectedYear = $("#yearFilter").val();
  loadChart(selectedYear);

  $("#yearFilter").change(function () {
    loadChart($(this).val());
  });
});