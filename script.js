// script.js

// Make sure the DOM is loaded before rendering charts
document.addEventListener("DOMContentLoaded", function() {
    
    // --- 1. Category Pie Chart ---
    if(document.getElementById('categoryPieChart')) {
        const pieCtx = document.getElementById('categoryPieChart').getContext('2d');
        
        // Extract labels and data from PHP array
        const catLabels = catData.map(item => item.category);
        const catTotals = catData.map(item => item.total);
        
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catTotals,
                    backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#4bc0c0', '#9966ff', '#fd6b19']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    // --- 2. Monthly Bar Chart ---
    if(document.getElementById('monthlyBarChart')) {
        const barCtx = document.getElementById('monthlyBarChart').getContext('2d');
        
        // Extract labels and data from PHP array
        const monthLabels = monthData.map(item => item.month);
        const monthTotals = monthData.map(item => item.total);

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Total Expenses',
                    data: monthTotals,
                    backgroundColor: '#36a2eb'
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