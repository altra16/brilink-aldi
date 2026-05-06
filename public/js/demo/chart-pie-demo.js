document.addEventListener('DOMContentLoaded', function () {
  const bulanSelect = document.getElementById('bulan');
  const tahunSelect = document.getElementById('tahun');
  const chartCanvas = document.getElementById('myPieChart');
  let pieChart = null;

  function fetchPieChartData(bulan, tahun) {
      fetch(`/dashboard/get-saldo?bulan=${bulan}&tahun=${tahun}`)
          .then(response => response.json())
          .then(data => {
              if (pieChart) {
                  pieChart.destroy();
              }

              pieChart = new Chart(chartCanvas, {
                  type: 'doughnut',
                  data: {
                      labels: ['Saldo Cash', 'Saldo Rekening', 'Total Saldo', 'Laba'],
                      datasets: [{
                          data: [
                              data.saldoCash, 
                              data.saldoRekening, 
                              data.totalSaldo, 
                              data.totalLaba
                          ],
                          backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                          hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf', '#dda20a'],
                          hoverBorderColor: "rgba(234, 236, 244, 1)",
                      }]
                  },
                  options: {
                      maintainAspectRatio: false,
                      tooltips: {
                          backgroundColor: "rgb(255,255,255)",
                          bodyFontColor: "#858796",
                          borderColor: '#dddfeb',
                          borderWidth: 1,
                          xPadding: 15,
                          yPadding: 15,
                          displayColors: true,
                          caretPadding: 10,
                      },
                      cutoutPercentage: 80,
                  },
              });
          })
          .catch(error => console.error('Error fetching data:', error));
  }

  // Fetch data when month or year changes
  bulanSelect.addEventListener('change', () => {
      fetchPieChartData(bulanSelect.value, tahunSelect.value);
  });

  tahunSelect.addEventListener('change', () => {
      fetchPieChartData(bulanSelect.value, tahunSelect.value);
  });

  // Fetch initial data for current month and year
  const currentMonth = new Date().getMonth() + 1;
  const currentYear = new Date().getFullYear();
  bulanSelect.value = currentMonth;
  tahunSelect.value = currentYear;

  fetchPieChartData(currentMonth, currentYear);
});
