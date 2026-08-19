(() => {
    const dataElement = document.getElementById('dashboard-data');
    if (!dataElement || typeof Chart === 'undefined') return;

    const dashboardData = JSON.parse(dataElement.textContent);
    const translations = dashboardData.translations;

    Chart.defaults.font.family = 'Almarai, sans-serif';
    Chart.defaults.font.size = 10;
    Chart.defaults.color = '#6b8195';
    Chart.defaults.animation.duration = 700;
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.padding = 14;
    Chart.defaults.plugins.tooltip.backgroundColor = '#16324f';
    Chart.defaults.plugins.tooltip.padding = 10;

    const hasChartData = data => Array.isArray(data) && data.length > 0 && data.some(item => Number(item.count) > 0);

    const showEmptyChart = canvasId => {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        canvas.style.display = 'none';
        const emptyState = document.createElement('div');
        emptyState.className = 'chart-empty';
        emptyState.innerHTML = '<div><i class="fas fa-chart-simple fa-2x mb-2"></i><br>لا توجد بيانات كافية للعرض حاليًا</div>';
        canvas.parentElement.appendChild(emptyState);
    };

    const createChart = (canvasId, config, data) => {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        if (!hasChartData(data)) {
            showEmptyChart(canvasId);
            return null;
        }
        return new Chart(canvas.getContext('2d'), config);
    };

    const categoryData = dashboardData.booksPerCategory;
    const previewData = dashboardData.previewsLast7Days;
    const userData = dashboardData.usersByRole;
    const bookData = dashboardData.booksGrowth;
    const educationData = dashboardData.usersByEducation;
    const ageData = dashboardData.usersByAge;

    const categoryChart = createChart('categoryChart', {
        type: 'doughnut',
        data: { labels: categoryData.map(item => item.category), datasets: [{ data: categoryData.map(item => item.count), backgroundColor: ['#075985', '#0f766e', '#06b6d4', '#d97706', '#dc4b4b', '#64748b'], borderWidth: 3, borderColor: '#fbfdff' }] },
        options: { responsive: true, cutout: '64%', plugins: { legend: { position: 'bottom' } } }
    }, categoryData);

    const previewChart = createChart('previewChart', {
        type: 'line',
        data: { labels: previewData.map(item => item.date), datasets: [{ label: translations.previewsGenerated, data: previewData.map(item => item.count), borderColor: '#0f766e', backgroundColor: 'rgba(15, 118, 110, .12)', fill: true, tension: .3 }] },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    }, previewData);

    const roleLabel = item => translations.roles[item.role] || item.role;
    const usersChart = createChart('usersChart', {
        type: 'pie',
        data: { labels: userData.map(roleLabel), datasets: [{ data: userData.map(item => item.count), backgroundColor: ['#0f766e', '#3b82f6', '#d97706', '#dc4b4b', '#64748b'], borderWidth: 3, borderColor: '#fbfdff' }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    }, userData);

    const booksChart = createChart('booksChart', {
        type: 'bar',
        data: { labels: bookData.map(item => item.month), datasets: [{ label: translations.newBooks, data: bookData.map(item => item.count), backgroundColor: '#0e9fba', borderRadius: 4 }] },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    }, bookData);

    const educationLabel = item => translations.education[item.education_level] || item.education_level;
    const educationChart = createChart('educationChart', {
        type: 'bar',
        data: { labels: educationData.map(educationLabel), datasets: [{ label: translations.users, data: educationData.map(item => item.count), backgroundColor: '#075985', borderRadius: 4 }] },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    }, educationData);

    const ageChart = createChart('ageChart', {
        type: 'pie',
        data: { labels: ageData.map(item => item.age_group), datasets: [{ data: ageData.map(item => item.count), backgroundColor: ['#d97706', '#dc4b4b', '#0f766e', '#06b6d4'], borderWidth: 3, borderColor: '#fbfdff' }] },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    }, ageData);

    const modalElement = document.getElementById('chartDetailsModal');
    const modal = modalElement && window.bootstrap ? new bootstrap.Modal(modalElement) : null;
    const modalTitle = document.getElementById('chartDetailsTitle');
    const modalList = document.getElementById('chartDetailsList');

    const openDetails = (title, item, label) => {
        if (!modal || !modalList) return;
        modalTitle.textContent = `${title}: ${label}`;
        modalList.innerHTML = `<div class="chart-detail-row"><span>${label}</span><span class="chart-detail-value">${Number(item.count).toLocaleString('ar-IQ')}</span></div>`;
        modal.show();
    };

    const enableDetails = (chart, title, data, labelResolver) => {
        if (!chart) return;
        chart.canvas.style.cursor = 'pointer';
        chart.canvas.addEventListener('click', event => {
            const points = chart.getElementsAtEventForMode(event, 'nearest', { intersect: true }, true);
            if (!points.length) return;
            const item = data[points[0].index];
            openDetails(title, item, labelResolver(item));
        });
    };

    enableDetails(categoryChart, translations.booksPerCategory, categoryData, item => item.category);
    enableDetails(previewChart, translations.previewUsage, previewData, item => item.date);
    enableDetails(usersChart, translations.usersDistribution, userData, roleLabel);
    enableDetails(booksChart, translations.bookGrowth, bookData, item => item.month);
    enableDetails(educationChart, translations.educationStats, educationData, educationLabel);
    enableDetails(ageChart, translations.ageStats, ageData, item => item.age_group);
})();
