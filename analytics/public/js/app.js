/* ── MetricPulse app.js ───────────────────────────────── */

// ── Sidebar toggle ─────────────────────────────────────
const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar       = document.getElementById('sidebar');
if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }
}

// ── Notification dropdown ──────────────────────────────
const notifBtn  = document.getElementById('notif-btn');
const notifDrop = document.getElementById('notif-dropdown');
if (notifBtn && notifDrop) {
    notifBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        notifDrop.classList.toggle('open');
        if (notifDrop.classList.contains('open')) {
            // Mark as read via API
            fetch((window.BASE_PATH||'') + '/api/?endpoint=mark_notifications_read', { method:'POST' });
            const dot = document.getElementById('notif-count');
            if (dot) dot.style.display = 'none';
        }
    });
    document.addEventListener('click', () => notifDrop.classList.remove('open'));
}

// ── Toggle switches ────────────────────────────────────
document.querySelectorAll('.toggle').forEach(toggle => {
    toggle.addEventListener('click', () => {
        toggle.classList.toggle('on');
        const knob = toggle.querySelector('.toggle-knob');
        // Optionally save preference via fetch
    });
});

// ── Flash auto-hide ────────────────────────────────────
document.querySelectorAll('.flash').forEach(el => {
    setTimeout(() => { el.style.opacity='0'; el.style.transition='opacity .5s'; setTimeout(()=>el.remove(),500); }, 4000);
});

// ── Confirm delete ─────────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
});

// ─────────────────────────────────────────────────────────
// CHARTS (Chart.js — loaded via CDN)
// Each page calls initCharts() if it exists on that page
// ─────────────────────────────────────────────────────────

const MP = {
    colors: {
        cyan:   '#38bdf8',
        purple: '#a78bfa',
        green:  '#34d399',
        orange: '#fb923c',
        pink:   '#f472b6',
        red:    '#f87171',
        border: '#1a2540',
        text:   '#8896ae',
    },
    chartDefaults: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#8896ae', font: { size: 12, family: 'Inter' }, boxWidth: 10, padding: 16 } },
            tooltip: {
                backgroundColor: '#0e1420',
                borderColor: '#1a2540',
                borderWidth: 1,
                titleColor: '#e8edf4',
                bodyColor: '#8896ae',
                padding: 10,
                cornerRadius: 8,
            }
        },
        scales: {
            x: { grid: { color: '#1a2540' }, ticks: { color: '#8896ae', font: { size: 11 } }, border: { display: false } },
            y: { grid: { color: '#1a2540' }, ticks: { color: '#8896ae', font: { size: 11 } }, border: { display: false } },
        }
    }
};

// ── Dashboard Charts ───────────────────────────────────
function initDashboardCharts(weeklyData, trendData) {
    // Weekly Reach Bar Chart
    const reachCtx = document.getElementById('chart-reach');
    if (reachCtx && weeklyData) {
        const labels = weeklyData.map(d => d.day || new Date(d.metric_date).toLocaleDateString('en',{weekday:'short'}));
        new Chart(reachCtx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label:'Instagram', data: weeklyData.map(d=>d.instagram||0), backgroundColor: MP.colors.pink+'cc', borderRadius:4, borderSkipped:false },
                    { label:'Facebook',  data: weeklyData.map(d=>d.facebook||0),  backgroundColor: '#60a5facc', borderRadius:4, borderSkipped:false },
                    { label:'Twitter/X', data: weeklyData.map(d=>d.twitter||0),   backgroundColor: MP.colors.cyan+'cc', borderRadius:4, borderSkipped:false },
                ]
            },
            options: { ...MP.chartDefaults, plugins: { ...MP.chartDefaults.plugins } }
        });
    }

    // Engagement Trend Line Chart
    const trendCtx = document.getElementById('chart-engagement');
    if (trendCtx && trendData) {
        const labels = trendData.map(d => d.month || d.m);
        const values = trendData.map(d => parseFloat(d.avg_engagement || d.rate || 0));
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Engagement %',
                    data: values,
                    borderColor: MP.colors.cyan,
                    backgroundColor: MP.colors.cyan + '14',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: MP.colors.cyan,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                ...MP.chartDefaults,
                scales: {
                    x: { ...MP.chartDefaults.scales.x },
                    y: { ...MP.chartDefaults.scales.y, ticks: { ...MP.chartDefaults.scales.y.ticks, callback: v => v + '%' } }
                }
            }
        });
    }
}

// ── Audience Charts ────────────────────────────────────
function initAudienceCharts(audienceData) {
    // Age Doughnut
    const ageCtx = document.getElementById('chart-age');
    if (ageCtx && audienceData) {
        new Chart(ageCtx, {
            type: 'doughnut',
            data: {
                labels: ['18–24','25–34','35–44','45–54','55+'],
                datasets: [{
                    data: [audienceData.age_18_24, audienceData.age_25_34, audienceData.age_35_44, audienceData.age_45_54, audienceData.age_55_plus],
                    backgroundColor: [MP.colors.cyan, MP.colors.purple, MP.colors.green, MP.colors.orange, MP.colors.pink],
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive:true, maintainAspectRatio:false, cutout:'65%',
                plugins: { legend: { position:'right', labels:{ color:'#8896ae', font:{size:12}, padding:14, boxWidth:10 } }, tooltip: MP.chartDefaults.plugins.tooltip }
            }
        });
    }

    // Gender Bar
    const genderCtx = document.getElementById('chart-gender');
    if (genderCtx && audienceData) {
        new Chart(genderCtx, {
            type: 'bar',
            data: {
                labels: ['Male','Female','Other'],
                datasets: [{
                    data: [audienceData.gender_male, audienceData.gender_female, audienceData.gender_other],
                    backgroundColor: [MP.colors.cyan+'cc', MP.colors.pink+'cc', MP.colors.purple+'cc'],
                    borderRadius: 6, borderSkipped: false,
                }]
            },
            options: { ...MP.chartDefaults, plugins:{ legend:{display:false}, tooltip:MP.chartDefaults.plugins.tooltip } }
        });
    }
}

// ── Competitor Radar Chart ─────────────────────────────
function initCompetitorRadar() {
    const ctx = document.getElementById('chart-radar');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Followers','Engagement','Growth','Post Freq.','Reach','Virality'],
            datasets: [
                { label:'You', data:[70,95,90,65,72,80], borderColor:MP.colors.cyan, backgroundColor:MP.colors.cyan+'25', borderWidth:2, pointBackgroundColor:MP.colors.cyan, pointRadius:4 },
                { label:'Avg Competitor', data:[85,60,55,80,78,65], borderColor:MP.colors.orange, backgroundColor:MP.colors.orange+'10', borderWidth:2, borderDash:[4,3], pointBackgroundColor:MP.colors.orange, pointRadius:4 },
            ]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            scales: {
                r: { grid:{color:'#1a2540'}, ticks:{display:false}, pointLabels:{color:'#8896ae',font:{size:12}}, angleLines:{color:'#1a2540'} }
            },
            plugins:{ legend:{ labels:{color:'#8896ae',font:{size:12},boxWidth:10} }, tooltip:MP.chartDefaults.plugins.tooltip }
        }
    });
}

// ── Report generation (simulated) ─────────────────────
document.querySelectorAll('.btn-generate').forEach(btn => {
    btn.addEventListener('click', function() {
        const orig = this.textContent;
        this.textContent = '⏳ Generating…';
        this.disabled = true;
        setTimeout(() => {
            this.textContent = '✓ Download PDF';
            this.classList.add('btn-success-state');
            this.style.background = 'rgba(52,211,153,.12)';
            this.style.color = '#34d399';
        }, 2000);
    });
});

// ── Status filter buttons (campaigns) ─────────────────
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});

// ── Campaign modal ─────────────────────────────────────
const modalOverlay = document.getElementById('campaign-modal');
const openModal    = document.getElementById('btn-add-campaign');
const closeModal   = document.getElementById('modal-close');

if (openModal && modalOverlay) {
    openModal.addEventListener('click', () => { modalOverlay.style.display = 'flex'; });
    closeModal && closeModal.addEventListener('click', () => { modalOverlay.style.display = 'none'; });
    modalOverlay.addEventListener('click', e => { if (e.target === modalOverlay) modalOverlay.style.display = 'none'; });
}

// ── Integrations connect/disconnect ───────────────────
document.querySelectorAll('.btn-connect').forEach(btn => {
    btn.addEventListener('click', async function() {
        const platform  = this.dataset.platform;
        const connected = this.dataset.connected === '1';
        const endpoint  = connected ? 'disconnect_social' : 'connect_social';
        const orig      = this.textContent;
        this.textContent = '⏳ Connecting…';
        this.disabled = true;

        const body = new FormData();
        body.append('platform', platform);
        if (!connected) body.append('handle', '@myaccount');

        await fetch((window.BASE_PATH||'') + '/api/?endpoint=' + endpoint, { method:'POST', body });

        // Reload to reflect updated state
        location.reload();
    });
});
