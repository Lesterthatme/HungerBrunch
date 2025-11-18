const ctx1 = document.getElementById('chart-1').getContext('2d');
const myChart = new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ["Expired", "Stocks", "Total"],
        datasets: [{
            label: 'WEEKLY SALES',
            data: [320, 6000, 6320 ],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
               
                "rgba(54, 162, 235, 1)",
                "rgba(255, 206, 86, 1)",
            ],
        },
    ],
    },
    options: {
        responsive: true, 
    },
});

const ctx2 = document.getElementById('chart-2').getContext('2d');
const myChart2 = new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: ["WEEK 1", "WEEK 2","WEEK 3", "WEEK 4"],
        datasets: [{
            label: 'MONTHLY SALES',
            data: [300, 500, 150, 700],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 205, 86, 0.2)',
            ],
        },
    ],
    },
    options: {
        responsive: true, 
    },
});

const ctx3 = document.getElementById('chart-3').getContext('2d');
const myChart3 = new Chart(ctx3, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb","March", "April","May", "June","July", "Aug","Sept", "Oct","Nov", "Dec"],
        datasets: [{
            label: 'YEARLY SALES',
            data: [1000, 500, 100, 600, 200, 2000, 1100, 800, 1600, 300, 1800, 400],
            minBarLength: '90',
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: [
                "rgba(255, 99, 132, 1)",
                "rgba(54, 162, 235, 1)",
                "rgba(255, 206, 86, 1)",
                "rgba(75, 192, 192, 1)",
            ],
        },
    ],
    },
    options: {
        responsive: true, 
    },
});

