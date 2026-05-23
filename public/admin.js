// Data laporan disimpan di localStorage
let reports = [];

// Data default sesuai contoh gambar
const defaultReports = [
    {
        id: 12,
        nama: "Denian",
        jenis: "jalan rusak",
        lokasi: "Bandung",
        tanggalLapor: "12/05/2026 07:08",
        tanggalSelesai: "13/05/2026 07:04",
        status: "Selesai"
    },
    {
        id: 10,
        nama: "Najib",
        jenis: "jalan rusak",
        lokasi: "Bandung",
        tanggalLapor: "29/04/2026 08:37",
        tanggalSelesai: "12/05/2026 07:07",
        status: "Selesai"
    },
    {
        id: 11,
        nama: "Najib",
        jenis: "sampah",
        lokasi: "Bandung",
        tanggalLapor: "22/04/2026 10:00",
        tanggalSelesai: "29/04/2026 08:56",
        status: "Selesai"
    }
];

async function loadReports() {
    try {
        const response = await fetch(API_BASE_URL + `/reports.php?t=${Date.now()}`, {
            cache: 'no-store'
        });
        const result = await response.json();
        
        if (result.status === 'success') {
            reports = result.data.map(r => ({
                id: r.id,
                nama: r.reporter_name,
                jenis: r.type,
                lokasi: r.location,
                status: r.status,
                tanggalLapor: new Date(r.created_at).toLocaleString("id-ID"),
                tanggalSelesai: r.updated_at ? new Date(r.updated_at).toLocaleString("id-ID") : "-"
            }));
            renderTable();
        } else {
            reports = [];
        }
    } catch (error) {
        console.error("Gagal memuat laporan", error);
        reports = [];
    }
}

// Tidak lagi digunakan
function saveReports() {
}

// Helper format tanggal sekarang
function getCurrentDateTime() {
    const now = new Date();
    const day = String(now.getDate()).padStart(2, '0');
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const year = now.getFullYear();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}`;
}

// Update statistik cards
function updateStats() {
    const total = reports.length;
    const waiting = reports.filter(r => r.status === "Menunggu").length;
    const process = reports.filter(r => r.status === "Diproses").length;
    const done = reports.filter(r => r.status === "Selesai").length;
    document.getElementById("totalReports").innerText = total;
    document.getElementById("waitingReports").innerText = waiting;
    document.getElementById("processReports").innerText = process;
    document.getElementById("doneReports").innerText = done;
}

// Render tabel laporan
function renderTable() {
    const tbody = document.getElementById("reportsTableBody");
    if (!tbody) return;

    if (reports.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center py-8 text-gray-400">Belum ada laporan</td></tr>`;
        updateStats();
        return;
    }

    tbody.innerHTML = reports.map(report => {
        let statusClass = "";
        if (report.status === "Menunggu") statusClass = "status-menunggu";
        else if (report.status === "Diproses") statusClass = "status-diproses";
        else statusClass = "status-selesai";

        const tglSelesai = report.tanggalSelesai ? report.tanggalSelesai : "-";
        return `
      <tr>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${report.id}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${escapeHtml(report.nama)}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${escapeHtml(report.jenis)}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${escapeHtml(report.lokasi)}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${report.tanggalLapor}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${tglSelesai}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          <select class="status-select text-sm border rounded-lg px-2 py-1 ${statusClass}" data-id="${report.id}">
            <option value="Menunggu" ${report.status === "Menunggu" ? "selected" : ""}>Menunggu</option>
            <option value="Diproses" ${report.status === "Diproses" ? "selected" : ""}>Diproses</option>
            <option value="Selesai" ${report.status === "Selesai" ? "selected" : ""}>Selesai</option>
          </select>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">
          <button class="delete-btn text-red-500 hover:text-red-700" data-id="${report.id}">
            <i class="fas fa-trash-alt"></i>
          </button>
        </td>
      </tr>
    `;
    }).join('');

    // Attach event listeners untuk setiap dropdown status dan tombol hapus
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', (e) => {
            const id = parseInt(select.getAttribute('data-id'));
            const newStatus = select.value;
            updateReportStatus(id, newStatus);
        });
    });

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const id = parseInt(btn.getAttribute('data-id'));
            if (confirm("Yakin hapus laporan ini?")) {
                deleteReportById(id);
            }
        });
    });

    updateStats();
}

function escapeHtml(str) {
    if (!str) return "";
    return str.replace(/[&<>]/g, function (m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// Update status dan otomatis set tanggal selesai jika status menjadi Selesai
async function updateReportStatus(id, newStatus) {
    try {
        const response = await fetch(API_BASE_URL + '/reports.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: id, status: newStatus })
        });
        const result = await response.json();
        if (result.status === 'success') {
            await loadReports();
            showToast("Status berhasil diupdate", "success");
        } else {
            showToast(result.message, "error");
        }
    } catch (e) {
        showToast("Gagal mengupdate status", "error");
    }
}

async function deleteReportById(id) {
    try {
        const response = await fetch(API_BASE_URL + `/reports.php?id=${id}`, {
            method: 'DELETE'
        });
        const result = await response.json();
        if (result.status === 'success') {
            await loadReports();
            showToast("Laporan dihapus", "success");
        } else {
            showToast(result.message, "error");
        }
    } catch(e) {
        showToast("Gagal menghapus laporan", "error");
    }
}

// Modal handling untuk tambah/edit laporan
let modal = document.getElementById("reportModal");
let openModalBtn = document.getElementById("openModalBtn");
let closeModalBtn = document.getElementById("closeModalBtn");
let cancelModalBtn = document.getElementById("cancelModalBtn");
let reportForm = document.getElementById("reportForm");
let modalTitle = document.getElementById("modalTitle");
let editId = document.getElementById("editId");
let modalNama = document.getElementById("modalNama");
let modalJenis = document.getElementById("modalJenis");
let modalLokasi = document.getElementById("modalLokasi");
let modalStatus = document.getElementById("modalStatus");

function openModal(editMode = false, reportData = null) {
    if (editMode && reportData) {
        modalTitle.innerText = "Edit Laporan";
        editId.value = reportData.id;
        modalNama.value = reportData.nama;
        modalJenis.value = reportData.jenis;
        modalLokasi.value = reportData.lokasi;
        modalStatus.value = reportData.status;
    } else {
        modalTitle.innerText = "Tambah Laporan Baru";
        editId.value = "";
        modalNama.value = "";
        modalJenis.value = "jalan rusak";
        modalLokasi.value = "";
        modalStatus.value = "Menunggu";
    }
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function closeModal() {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

openModalBtn.addEventListener("click", () => openModal(false));
closeModalBtn.addEventListener("click", closeModal);
cancelModalBtn.addEventListener("click", closeModal);

reportForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const idEdit = editId.value;
    const nama = modalNama.value.trim();
    const jenis = modalJenis.value;
    const lokasi = modalLokasi.value.trim();
    const status = modalStatus.value;

    if (!nama || !lokasi) {
        showToast("Nama dan lokasi harus diisi", "error");
        return;
    }

    if (idEdit) {
        // Admin update report functionality might require a new API endpoint or expanded PUT logic
        // For simplicity, we just update status here if they use the modal, or you can skip
        showToast("Edit detail belum didukung via API, silahkan ubah status di tabel", "error");
    } else {
        // Tambah baru
        const formData = new FormData();
        formData.append('user_id', 1); // Admin adding report defaults to user_id 1 or admin id
        formData.append('reporter_name', nama);
        formData.append('type', jenis);
        formData.append('location', lokasi);
        formData.append('description', 'Laporan ditambahkan oleh admin');
        
        try {
            const response = await fetch(API_BASE_URL + '/reports.php', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            if (result.status === 'success') {
                await loadReports();
                showToast("Laporan baru ditambahkan", "success");
            } else {
                showToast(result.message, "error");
            }
        } catch(e) {
            showToast("Gagal menambah laporan", "error");
        }
    }
    closeModal();
});

// Toast notifikasi sederhana
function showToast(msg, type = "success") {
    const toast = document.createElement("div");
    toast.className = `fixed bottom-5 left-1/2 transform -translate-x-1/2 px-5 py-2 rounded-full text-white text-sm font-medium shadow-lg z-50 transition-all ${type === "success" ? "bg-green-600" : "bg-red-600"}`;
    toast.innerText = msg;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 300);
    }, 2500);
}



// ================== LOGIN SYSTEM ==================
function logout() {
    localStorage.removeItem("admin_loggedin");
    localStorage.removeItem("admin_user");
    window.location.href = "login_admin.html";
}

function showDashboard() {
    document.getElementById("adminName").innerText = localStorage.getItem("admin_user") || "admin";
    loadReports();
    renderTable();
}

function checkAuth() {
    if (localStorage.getItem("admin_loggedin") === "true") {
        showDashboard();
    } else {
        window.location.href = "login_admin.html";
    }
}

// Event listeners
document.getElementById("logoutBtn").addEventListener("click", logout);

// Inisialisasi
checkAuth();