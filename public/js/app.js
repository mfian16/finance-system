console.log('Finance System CI4 loaded');

const financeChart = document.getElementById('financeChart');

if (financeChart) {
    const labels = JSON.parse(financeChart.dataset.labels);
    const income = JSON.parse(financeChart.dataset.income);
    const expense = JSON.parse(financeChart.dataset.expense);

    new Chart(financeChart, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: income,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.10)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 3,
                    pointHoverRadius: 5
                },
                {
                    label: 'Pengeluaran',
                    data: expense,
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 40,
                        padding: 15,
                        font: {
                            size: 13
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return new Intl.NumberFormat('id-ID').format(value);
                        }
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },

                x: {
                    grid: {
                        color: '#e2e8f0'
                    }
                }
            }
        }
    });
}