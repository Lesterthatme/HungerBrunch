const ctx1 = document.getElementById('chart-1').getContext('2d');
const myChart = new Chart(ctx1, {
    type: 'polarArea',
    data: {
        labels: ["Expired", "Stocks", "Total"],
        datasets: [{
            label: 'Products',
            data: [320, 6000, 6320 ],
            backgroundColor: [
                "rgba(255, 99, 132, 1)",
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
        labels: ["Return", "Distributor","Waste", "Sales"],
        datasets: [{
            label: 'Tracks',
            data: [300, 500, 150, 700],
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

const ctx3 = document.getElementById('chart-3').getContext('2d');
const myChart3 = new Chart(ctx3, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb","March", "April","May", "June","July", "Aug","Sept", "Oct","Nov", "Dec"],
        datasets: [{
            label: 'Sales Report',
            data: [1000, 500, 100, 600, 200, 2000, 1100, 800, 1600, 300, 1800, 400],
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

const ctx4 = document.getElementById('chart-4').getContext('2d');
const myChart4 = new Chart(ctx4, {
    type: 'doughnut',
    data: {
        labels: ["Hygiene", "Packaging","Food Taste"],
        datasets: [{
            label: 'Ratings',
            data: [85, 90, 92],
            backgroundColor: [
                "pink",
                "lightblue",
                "lightyellow",
            ],
        },
    ],
    },
    options: {
        responsive: true, 
    },
});
