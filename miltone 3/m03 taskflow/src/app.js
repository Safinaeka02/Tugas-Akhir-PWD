// Sesuaikan URL ini jika folder backend Anda berbeda.
const API = import.meta.env.VITE_API_URL;
const USER_ID = 1; // Mengikuti data contoh users pada database.sql.
let tasks = [];
let editingId = null;

const $ = (id) => document.getElementById(id);
const statusLabels = {
  belum_dikerjakan: "Belum dikerjakan",
  sedang_dikerjakan: "Sedang dikerjakan",
  selesai: "Selesai"
};
const priorityLabels = { rendah: "Rendah", sedang: "Sedang", tinggi: "Tinggi" };

async function request(endpoint, options = {}) {
  const token = sessionStorage.getItem("taskflow_token");

  const response = await fetch(`${API}/${endpoint}`, {
    ...options,
    headers: {
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(options.headers || {})
    }
  });

  const result = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new Error(result.message || `HTTP ${response.status}`);
  }

  return result;
}

function showToast(message) {
  $("toast").textContent = message;
  $("toast").classList.add("show");
  setTimeout(() => $("toast").classList.remove("show"), 2600);
}
function dateText(value) {
  if (!value) return "-";
  const date = new Date(`${value}T00:00:00`);
  return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" });
}
function escapeHTML(value = "") {
  return String(value).replace(/[&<>"']/g, char => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" })[char]);
}
function taskMarkup(task) {
  const status = task.status || "belum_dikerjakan";
  const priority = task.prioritas || "sedang";
  const id = Number(task.id);
  return `<div class="task-row">
    <button class="task-check" title="Tandai selesai / belum selesai" data-toggle="${id}"><span class="${status === "selesai" ? "checked" : ""}">${status === "selesai" ? "✓" : ""}</span></button>
    <div class="task-main"><b class="${status === "selesai" ? "task-completed" : ""}">${escapeHTML(task.judul_tugas)}</b><small>▣ ${escapeHTML(task.nama_matkul || `Mata kuliah ID ${task.course_id}`)}</small></div>
    <div class="task-meta"><span class="priority ${priority}">${priorityLabels[priority] || priority}</span><small>▦ ${dateText(task.deadline)}</small></div>
    <span class="status-badge ${status}">${statusLabels[status] || status}</span>
    <div class="row-actions"><button title="Edit" data-edit="${id}">✎</button><button title="Hapus" data-delete="${id}">⌫</button></div>
  </div>`;
}
function render() {
  const total = tasks.length;
  const done = tasks.filter(t => t.status === "selesai").length;
  const doing = tasks.filter(t => t.status === "sedang_dikerjakan").length;
  const todo = tasks.filter(t => t.status === "belum_dikerjakan").length;
  const percent = total ? Math.round(done / total * 100) : 0;
  $("totalStat").textContent = total;
  $("doingStat").textContent = doing;
  $("doneStat").textContent = done;
  $("todoStat").textContent = todo;
  $("navTotal").textContent = total;
  $("legendDone").textContent = done;
  $("legendDoing").textContent = doing;
  $("legendTodo").textContent = todo;
  $("percentDone").textContent = `${percent}%`;
  $("donut").style.background = `conic-gradient(#35a779 ${percent}%, #eae8f1 ${percent}% 100%)`;
  $("miniProgress").style.width = `${percent}%`;
  $("miniText").textContent = `${done} dari ${total} tugas selesai`;
  $("listCount").textContent = total;
  $("recentTasks").innerHTML = tasks.slice(0, 5).map(taskMarkup).join("") || '<div class="empty">Belum ada tugas. Tambahkan tugas pertamamu.</div>';
  renderList();
}
function renderList() {
  const keyword = $("searchInput").value.toLowerCase().trim();
  const filter = $("statusFilter").value;
  const visible = tasks.filter(t =>
    String(t.judul_tugas || "").toLowerCase().includes(keyword) &&
    (!filter || t.status === filter)
  );
  $("allTasks").innerHTML = visible.map(taskMarkup).join("") || '<div class="empty">Tidak ada tugas yang sesuai.</div>';
}
async function loadTasks() {
  try {
    const result = await request("read.php", { method: "GET" });
    tasks = Array.isArray(result.data) ? result.data : [];
    $("apiStatus").textContent = "API terhubung";
    $("apiStatus").parentElement.classList.add("online");
    render();
  } catch (error) {
    $("apiStatus").textContent = "API tidak terhubung";
    $("recentTasks").innerHTML = `<div class="empty">Gagal mengambil data dari backend.<br>${escapeHTML(error.message)}<br><br>Pastikan Apache, MySQL, dan folder backend sudah aktif.</div>`;
    $("allTasks").innerHTML = $("recentTasks").innerHTML;
    showToast("Tidak dapat terhubung ke backend PHP.");
  }
}
function openModal(task = null) {
  editingId = task ? Number(task.id) : null;
  $("modalTitle").textContent = task ? "Edit Tugas" : "Tambah Tugas Baru";
  $("saveButton").textContent = task ? "Simpan Perubahan" : "Simpan Tugas";
  $("judul").value = task?.judul_tugas || "";
  $("deskripsi").value = task?.deskripsi || "";
  $("courseId").value = task?.course_id || 1;
  $("tanggalMulai").value = task?.tanggal_mulai || new Date().toISOString().slice(0, 10);
  $("deadline").value = task?.deadline || "";
  $("prioritas").value = task?.prioritas || "sedang";
  $("status").value = task?.status || "belum_dikerjakan";
  $("formMessage").textContent = "";
  $("modalBackdrop").hidden = false;
}
function closeModal() { $("modalBackdrop").hidden = true; }
async function saveTask(event) {
  event.preventDefault();
  const payload = {
    user_id: USER_ID,
    course_id: Number($("courseId").value),
    judul_tugas: $("judul").value.trim(),
    deskripsi: $("deskripsi").value.trim(),
    tanggal_mulai: $("tanggalMulai").value,
    deadline: $("deadline").value,
    prioritas: $("prioritas").value,
    status: $("status").value
  };
  if (!payload.judul_tugas || !payload.tanggal_mulai || !payload.deadline || !payload.course_id) {
    $("formMessage").textContent = "Lengkapi semua data wajib terlebih dahulu.";
    return;
  }
  try {
    if (editingId) {
      // update.php menerima field id, judul, deskripsi, deadline, prioritas, dan status.
      await request("update.php", { method: "PUT", body: JSON.stringify({
        id: editingId, judul_tugas: payload.judul_tugas, deskripsi: payload.deskripsi,
        deadline: payload.deadline, prioritas: payload.prioritas, status: payload.status
      }) });
      showToast("Tugas berhasil diperbarui.");
    } else {
      await request("create.php", { method: "POST", body: JSON.stringify(payload) });
      showToast("Tugas berhasil ditambahkan.");
    }
    closeModal();
    await loadTasks();
  } catch (error) {
    $("formMessage").textContent = error.message;
  }
}
async function updateStatus(id) {
  const task = tasks.find(t => Number(t.id) === id);
  if (!task) return;
  const nextStatus = task.status === "selesai" ? "belum_dikerjakan" : "selesai";
  try {
    await request("update.php", { method: "PUT", body: JSON.stringify({
      id, judul_tugas: task.judul_tugas, deskripsi: task.deskripsi || "",
      deadline: task.deadline, prioritas: task.prioritas || "sedang", status: nextStatus
    }) });
    await loadTasks();
    showToast("Status tugas berhasil diperbarui.");
  } catch (error) { showToast(error.message); }
}
async function deleteTask(id) {
  if (!confirm("Yakin ingin menghapus tugas ini?")) return;
  try {
    await request("delete.php", { method: "DELETE", body: JSON.stringify({ id }) });
    await loadTasks();
    showToast("Tugas berhasil dihapus.");
  } catch (error) { showToast(error.message); }
}

document.querySelectorAll(".nav-item").forEach(button => button.addEventListener("click", () => switchPage(button.dataset.page)));
document.querySelectorAll("[data-goto]").forEach(button => button.addEventListener("click", () => switchPage(button.dataset.goto)));
function switchPage(page) {
  $("dashboardPage").hidden = page !== "dashboard";
  $("tasksPage").hidden = page !== "tasks";
  $("crumbTitle").textContent = page === "dashboard" ? "Dashboard" : "Daftar Tugas";
  document.querySelectorAll(".nav-item").forEach(button => button.classList.toggle("active", button.dataset.page === page));
  $("sidebar").classList.remove("open");
}
$("addTaskTop").addEventListener("click", () => openModal());
$("addTaskList").addEventListener("click", () => openModal());
$("closeModal").addEventListener("click", closeModal);
$("cancelModal").addEventListener("click", closeModal);
$("modalBackdrop").addEventListener("click", event => { if (event.target === $("modalBackdrop")) closeModal(); });
$("taskForm").addEventListener("submit", saveTask);
$("searchInput").addEventListener("input", renderList);
$("statusFilter").addEventListener("change", renderList);
$("mobileMenu").addEventListener("click", () => $("sidebar").classList.toggle("open"));
document.addEventListener("click", event => {
  const toggle = event.target.closest("[data-toggle]");
  const edit = event.target.closest("[data-edit]");
  const del = event.target.closest("[data-delete]");
  if (toggle) updateStatus(Number(toggle.dataset.toggle));
  if (edit) {
    const task = tasks.find(t => Number(t.id) === Number(edit.dataset.edit));
    if (task) openModal(task);
  }
  if (del) deleteTask(Number(del.dataset.delete));
});
function showLogin() {
  document.body.insertAdjacentHTML("beforeend", `
    <div id="loginScreen" style="
      position:fixed; inset:0; background:#f4f2fa;
      display:grid; place-items:center; z-index:9999;
      font-family:Arial,sans-serif;">
      <form id="loginForm" style="
        background:white; padding:30px; border-radius:14px;
        width:min(350px,85%); box-shadow:0 5px 25px #0002;">
        <h2>Login TaskFlow</h2>
        <p>Masuk menggunakan akun yang terdaftar.</p>
        <label>Email</label>
        <input id="loginEmail" type="email" required
          style="display:block;width:100%;padding:10px;margin:8px 0 15px;box-sizing:border-box">
        <label>Password</label>
        <input id="loginPassword" type="password" required
          style="display:block;width:100%;padding:10px;margin:8px 0 15px;box-sizing:border-box">
        <button type="submit" style="padding:10px 20px;width:100%">
          Login
        </button>
        <p id="loginMessage"></p>
      </form>
    </div>
  `);

  $("loginForm").addEventListener("submit", async event => {
    event.preventDefault();

    const message = $("loginMessage");
    message.textContent = "Memproses login...";

    try {
      const response = await fetch(`${API}/login.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          email: $("loginEmail").value.trim(),
          password: $("loginPassword").value
        })
      });

      const result = await response.json();

      if (!response.ok || !result.token) {
        throw new Error(result.message || "Login gagal.");
      }

      sessionStorage.setItem("taskflow_token", result.token);
      $("loginScreen").remove();

      showToast("Login berhasil.");
      await loadTasks();

    } catch (error) {
      message.textContent = error.message;
    }
  });
}
showLogin();
