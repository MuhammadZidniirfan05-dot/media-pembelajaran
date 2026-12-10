// ============================================================================
// KONFIGURASI API MYSQL
// - Untuk tes di browser Laragon: "http://localhost/media/api/index.php"
// - Untuk HP Android (satu Wi-Fi dengan laptop): ganti localhost jadi IP laptop,
//   misal "http://192.168.1.10/media/api/index.php"
// - Untuk APK publik: ganti dengan URL hosting/domain Anda (disarankan HTTPS),
//   misal "https://domainanda.com/api/index.php"
// Jika kosong atau server tidak terjangkau, aplikasi memakai data lokal/cache.
// ============================================================================
const MYSQL_API_URL = "http://localhost/media/api/index.php";

let appData = structuredClone(APP_DATA);

const homeView = document.getElementById("home-view");
const detailView = document.getElementById("detail-view");
const detailTitle = document.getElementById("detail-title");
const detailCard = document.getElementById("detail-card");
const backBtn = document.getElementById("back-btn");
const refreshBtn = document.getElementById("refresh-btn");
const dataSourceBadge = document.getElementById("data-source-badge");
const menuButtons = document.querySelectorAll(".menu-btn");

async function loadDataFromMySQL() {
  if (!MYSQL_API_URL) {
    dataSourceBadge.textContent = "Data Lokal";
    dataSourceBadge.classList.remove("connected");
    return;
  }

  refreshBtn.classList.add("spinning");
  dataSourceBadge.textContent = "Memuat MySQL...";

  try {
    const response = await fetch(MYSQL_API_URL, { cache: "no-store" });
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const result = await response.json();
    if (result && result.status === "ok" && result.data) {
      appData = {
        profil: result.data.profil || APP_DATA.profil,
        capaian: result.data.capaian || APP_DATA.capaian,
        tujuan: result.data.tujuan || APP_DATA.tujuan
      };
      localStorage.setItem("media_pembelajaran_mysql_cache", JSON.stringify(appData));
      dataSourceBadge.textContent = "Terhubung MySQL";
      dataSourceBadge.classList.add("connected");
    } else {
      throw new Error(result?.message || "Format respons tidak valid");
    }
  } catch (error) {
    console.warn("Gagal mengambil data MySQL, memakai cache/data lokal:", error);
    const cached = localStorage.getItem("media_pembelajaran_mysql_cache");
    if (cached) {
      appData = JSON.parse(cached);
      dataSourceBadge.textContent = "Offline (Cache)";
    } else {
      appData = structuredClone(APP_DATA);
      dataSourceBadge.textContent = "Offline (Lokal)";
    }
    dataSourceBadge.classList.remove("connected");
  } finally {
    refreshBtn.classList.remove("spinning");
  }
}

function openPage(pageKey) {
  const item = appData[pageKey];
  if (!item) return;

  const labelMap = {
    profil: "Profil",
    capaian: "Capaian",
    tujuan: "Tujuan"
  };

  detailTitle.textContent = labelMap[pageKey] || item.judul;
  detailCard.innerHTML = "";

  const heading = document.createElement("h3");
  heading.textContent = item.judul || labelMap[pageKey];
  detailCard.appendChild(heading);

  if (item.isi) {
    const paragraph = document.createElement("p");
    paragraph.textContent = item.isi;
    detailCard.appendChild(paragraph);
  }

  if (Array.isArray(item.poin) && item.poin.length > 0) {
    const list = document.createElement("ul");
    item.poin.forEach((teks) => {
      const li = document.createElement("li");
      li.textContent = teks;
      list.appendChild(li);
    });
    detailCard.appendChild(list);
  }

  homeView.classList.remove("active");
  detailView.classList.add("active");
  window.scrollTo({ top: 0, behavior: "instant" });
}

function goHome() {
  detailView.classList.remove("active");
  homeView.classList.add("active");
  window.scrollTo({ top: 0, behavior: "instant" });
}

menuButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    openPage(btn.dataset.page);
  });
});

backBtn.addEventListener("click", goHome);
refreshBtn.addEventListener("click", loadDataFromMySQL);

loadDataFromMySQL();
