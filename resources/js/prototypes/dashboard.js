import Chart from 'chart.js/auto';

const brandColor = getComputedStyle(document.documentElement).getPropertyValue('--brand-logo').trim() || '#4f46e5';

const revenue = document.getElementById('revenue-chart');
const payments = document.getElementById('payment-chart');

if (revenue) {
    new Chart(revenue, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{ label: 'Collections (₦)', data: [850000, 1100000, 980000, 1450000, 1320000, 1650000, 1580000, 1900000, 1760000, 2200000, 2100000, 2480000], backgroundColor: brandColor, borderRadius: 4 }],
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { maxTicksLimit: 4, callback: value => `₦${value / 1000000}m` } }, x: { grid: { display: false } } } },
    });
}

if (payments) {
    new Chart(payments, {
        type: 'doughnut',
        data: { labels: ['Fully paid', 'Part paid', 'Unpaid'], datasets: [{ data: [120, 38, 12], backgroundColor: ['#059669', '#4f46e5', '#d97706'], borderWidth: 2 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } },
    });
}
