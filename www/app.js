const homeView = document.getElementById("home-view");
const detailView = document.getElementById("detail-view");
const detailTitle = document.getElementById("detail-title");
const detailCard = document.getElementById("detail-card");
const backBtn = document.getElementById("back-btn");
const menuButtons = document.querySelectorAll(".menu-btn");

function openPage(pageKey) {
  const item = APP_DATA[pageKey];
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
