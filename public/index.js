// ============================== DATA & STORAGE ==============================
let reports = [];
let currentFilter = "all";

const defaultReports = [
    {
        id: 1712100000001,
        type: "Jalan Rusak",
        location: "Jl. Merdeka No. 45, Jakarta Pusat",
        description: "Lubang besar di tengah jalan, sangat berbahaya bagi pengendara motor.",
        reporter: "Budi Santoso",
        date: new Date(Date.now() - 86400000 * 3).toLocaleString("id-ID"),
    },
    {
        id: 1712100000002,
        type: "Sampah",
        location: "Gg. Mawar, Bandung",
        description: "Tumpukan sampah organik sudah 2 minggu tidak diangkut, bau menyengat.",
        reporter: "Siti Aisyah",
        date: new Date(Date.now() - 86400000).toLocaleString("id-ID"),
    },
    {
        id: 1712100000003,
        type: "Lainnya",
        location: "Taman Kota, Surabaya",
        description: "Pohon tumbang menghalangi jalan setapak di taman kota sejak kemarin malam.",
        reporter: "Ahmad Fauzi",
        date: new Date(Date.now() - 86400000 * 2).toLocaleString("id-ID"),
    },
];

async function loadReports() {
    try {
        const userId = localStorage.getItem("user_id") || '';
        const response = await fetch(API_BASE_URL + `/reports.php?user_id=${userId}&t=${Date.now()}`, {
            cache: 'no-store'
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            reports = result.data.map(r => ({
                id: r.id,
                type: r.type,
                location: r.location,
                description: r.description,
                reporter: r.reporter_name,
                status: r.status,
                date: new Date(r.created_at).toLocaleString("id-ID")
            }));
            renderAll();
        } else {
            reports = [];
        }
    } catch (error) {
        console.error("Gagal memuat laporan", error);
        reports = [];
    }
}

// saveReports() no longer needed for backend
function saveReports() {
    // Deprecated
}

// ============================== HELPERS ==============================
function escapeHtml(str) {
    if (!str) return "";
    return str.replace(/[&<>]/g, function (m) {
        if (m === "&") return "&amp;";
        if (m === "<") return "&lt;";
        if (m === ">") return "&gt;";
        return m;
    });
}

function getBadgeClass(type) {
    if (type === "Jalan Rusak") return "badge-jalan";
    if (type === "Sampah") return "badge-sampah";
    return "badge-lainnya";
}

function getTypeClass(type) {
    if (type === "Jalan Rusak") return "type-jalan";
    if (type === "Sampah") return "type-sampah";
    return "type-lainnya";
}

function getGreeting() {
    const hour = new Date().getHours();
    if (hour < 12) return "Selamat pagi 👋";
    if (hour < 15) return "Selamat siang ☀️";
    if (hour < 18) return "Selamat sore 🌅";
    return "Selamat malam 🌙";
}

function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, "0");
    const m = String(now.getMinutes()).padStart(2, "0");
    const el = document.getElementById("statusTime");
    if (el) el.textContent = `${h}:${m}`;
}

// ============================== STATS ==============================
function updateStats() {
    document.getElementById("statTotal").textContent = reports.length;
    document.getElementById("statJalan").textContent = reports.filter(r => r.type === "Jalan Rusak").length;
    document.getElementById("statSampah").textContent = reports.filter(r => r.type === "Sampah").length;
    document.getElementById("statLainnya").textContent = reports.filter(r => r.type === "Lainnya").length;
}

// ============================== RENDER REPORTS ==============================
function buildReportCard(r) {
    return `
    <div class="report-card ${getTypeClass(r.type)}" style="animation-delay: ${Math.random() * 0.1}s">
        <div class="report-card-top">
            <span class="report-badge ${getBadgeClass(r.type)}">${r.type}</span>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background: rgba(255,255,255,0.1);">${r.status}</span>
            </div>
        </div>
        <div class="report-location">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"/>
            </svg>
            <span>${escapeHtml(r.location)}</span>
        </div>
        <p class="report-desc">${escapeHtml(r.description)}</p>
        <div class="report-footer">
            <span class="report-meta">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                ${escapeHtml(r.reporter)}
            </span>
            <span class="report-meta">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                ${r.date}
            </span>
        </div>
    </div>`;
}

function renderEmptyState() {
    return `
    <div class="empty-state">
        <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p>Belum ada laporan</p>
    </div>`;
}

// Render recent reports (Home page - max 5)
function renderRecentReports() {
    const container = document.getElementById("recentReports");
    if (!container) return;

    if (reports.length === 0) {
        container.innerHTML = renderEmptyState();
        return;
    }

    const recent = reports.slice(0, 5);
    container.innerHTML = recent.map(r => buildReportCard(r)).join("");
}

// Render all reports (All page - with filter)
function renderAllReports() {
    const container = document.getElementById("allReportsList");
    if (!container) return;

    let filtered = [...reports];
    if (currentFilter !== "all") {
        filtered = reports.filter(r => r.type === currentFilter);
    }

    if (filtered.length === 0) {
        container.innerHTML = renderEmptyState();
        return;
    }

    container.innerHTML = filtered.map(r => buildReportCard(r)).join("");
}

function renderAll() {
    renderRecentReports();
    renderAllReports();
    updateStats();
}

// ============================== DELETE ==============================
window.deleteReport = async function (id) {
    if (confirm("Yakin ingin menghapus laporan ini?")) {
        try {
            const response = await fetch(API_BASE_URL + `/reports.php?id=${id}`, {
                method: 'DELETE'
            });
            const result = await response.json();
            
            if (result.status === 'success') {
                reports = reports.filter(r => r.id !== id);
                renderAll();
                showToast("Laporan dihapus", "success");
            } else {
                showToast(result.message, "error");
            }
        } catch(e) {
            showToast("Gagal menghubungi server", "error");
        }
    }
};

// ============================== ADD REPORT ==============================
async function addNewReport(e) {
    e.preventDefault();
    const reporter = document.getElementById("reporterName").value.trim();
    const type = document.getElementById("reportType").value;
    const location = document.getElementById("location").value.trim();
    const description = document.getElementById("description").value.trim();
    const userId = localStorage.getItem("user_id");

    if (!reporter || !type || !location || !description || !userId) {
        showToast("Harap lengkapi semua field!", "error");
        return;
    }

    const formData = new FormData();
    formData.append('user_id', userId);
    formData.append('reporter_name', reporter);
    formData.append('type', type);
    formData.append('location', location);
    formData.append('description', description);

    try {
        const response = await fetch(API_BASE_URL + '/reports.php', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();

        if (result.status === 'success') {
            showToast("Laporan berhasil dikirim ✅", "success");
            document.getElementById("reportForm").reset();
            document.querySelectorAll(".type-option").forEach(b => b.classList.remove("selected"));
            document.getElementById("reportType").value = "";
            
            // Reload data dari server
            await loadReports();
            navigateTo("pageHome");
        } else {
            showToast(result.message, "error");
        }
    } catch (error) {
        showToast("Gagal mengirim laporan", "error");
    }
}

// ============================== TOAST ==============================
function showToast(msg, type = "success") {
    const container = document.getElementById("toastContainer");
    const toast = document.createElement("div");
    toast.className = `toast toast-${type}`;

    const icon = type === "success"
        ? `<svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>`
        : `<svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/></svg>`;

    toast.innerHTML = `${icon}<span>${msg}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add("fade-out");
        setTimeout(() => toast.remove(), 300);
    }, 2500);
}

// ============================== NAVIGATION ==============================
function navigateTo(pageId) {
    // Hide all pages
    document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));

    // Show target page
    const target = document.getElementById(pageId);
    if (target) target.classList.add("active");

    // Update nav items
    document.querySelectorAll(".nav-item").forEach(btn => {
        btn.classList.toggle("active", btn.dataset.page === pageId);
    });

    // Refresh reports when navigating to all page
    if (pageId === "pageAll") {
        renderAllReports();
    }
}



// ============================== LOGIN / LOGOUT ==============================
function logout() {
    localStorage.removeItem("user_loggedin");
    localStorage.removeItem("user_name");
    window.location.href = "login.html";
}

function showApp() {
    const username = localStorage.getItem("user_name") || "User";
    document.getElementById("headerUsername").textContent = username;
    document.getElementById("greetingText").textContent = getGreeting();

    loadReports();
    renderAll();
    updateClock();
    navigateTo("pageHome");
}

function checkAuth() {
    if (localStorage.getItem("user_loggedin") === "true") {
        showApp();
    } else {
        window.location.href = "login.html";
    }
}

// ============================== FILTERS ==============================
function setupFilters() {
    const pills = document.querySelectorAll(".filter-pill");
    pills.forEach(pill => {
        pill.addEventListener("click", () => {
            pills.forEach(p => p.classList.remove("active"));
            pill.classList.add("active");
            currentFilter = pill.dataset.filter;
            renderAllReports();
        });
    });
}

// ============================== TYPE SELECTOR ==============================
function setupTypeSelector() {
    const buttons = document.querySelectorAll(".type-option");
    const hiddenInput = document.getElementById("reportType");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            buttons.forEach(b => b.classList.remove("selected"));
            btn.classList.add("selected");
            hiddenInput.value = btn.dataset.type;
        });
    });
}

// ============================== BOTTOM NAV ==============================
function setupBottomNav() {
    document.querySelectorAll(".nav-item").forEach(btn => {
        btn.addEventListener("click", () => {
            const pageId = btn.dataset.page;
            if (pageId) navigateTo(pageId);
        });
    });
}

// ============================== "SEE ALL" BUTTON ==============================
function setupSeeAll() {
    const btn = document.getElementById("seeAllBtn");
    if (btn) {
        btn.addEventListener("click", () => {
            navigateTo("pageAll");
        });
    }
}

// ============================== INIT ==============================
function init() {
    checkAuth();
    updateClock();
    setInterval(updateClock, 30000);

    document.getElementById("logoutBtn").addEventListener("click", logout);
    document.getElementById("reportForm").addEventListener("submit", addNewReport);

    setupBottomNav();
    setupFilters();
    setupTypeSelector();
    setupSeeAll();
}

document.addEventListener("DOMContentLoaded", init);