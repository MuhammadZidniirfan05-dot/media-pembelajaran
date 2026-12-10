// ============================================================================
// KONFIGURASI APLIKASI & API MYSQL
// - APP_KODE: menentukan aplikasi ini mengambil data yang mana dari MySQL
//   (contoh: "buah", "hewan", dll. sesuai kode di Website Admin)
// - Untuk tes di browser Laragon: "http://localhost/media/api/index.php"
// - Untuk APK publik: ganti dengan URL hosting/domain Anda (disarankan HTTPS)
// ============================================================================
const APP_KODE = "bjawa";
const BASE_API_URL = "https://pgsd.emzidni.my.id/api/index.php";
const MYSQL_API_URL = BASE_API_URL ? `${BASE_API_URL}?app=${encodeURIComponent(APP_KODE)}` : "";
const SUBMIT_QUIZ_URL = BASE_API_URL ? BASE_API_URL.replace(/index\.php$/i, "submit_kuis.php") : "";

let appData = structuredClone(APP_DATA);

// State Navigasi & Slide
let activeKategori = null;
let currentSlideIndex = 0;
let slideAudioPlayer = null;

// State Game Kuis
let studentName = localStorage.getItem("media_sd_student_name") || "";
let quizQuestions = [];
let quizIndex = 0;
let quizScore = 0;
let quizHearts = 3;
let quizStreak = 0;
let quizCorrectCount = 0;
let soundEnabled = true;
let audioCtx = null;

// Elemen DOM
const views = document.querySelectorAll(".view");
const dataSourceBadge = document.getElementById("data-source-badge");
const refreshBtn = document.getElementById("refresh-btn");
const detailTitle = document.getElementById("detail-title");
const detailCard = document.getElementById("detail-card");
const kategoriListEl = document.getElementById("kategori-list");

// Elemen Slide
const slideCatTitle = document.getElementById("slide-cat-title");
const slideCounter = document.getElementById("slide-counter");
const slideProgressBar = document.getElementById("slide-progress-bar");
const slideStage = document.getElementById("slide-stage");
const slideCard = document.getElementById("slide-card");
const slideImageWrap = document.getElementById("slide-image-wrap");
const slideImage = document.getElementById("slide-image");
const slideBadgeNum = document.getElementById("slide-badge-num");
const slideTitle = document.getElementById("slide-title");
const slideAudioBtn = document.getElementById("slide-audio-btn");
const slideAudioIcon = document.getElementById("slide-audio-icon");
const slideAudioLabel = document.getElementById("slide-audio-label");
const slideBody = document.getElementById("slide-body");
const slideDots = document.getElementById("slide-dots");
const prevSlideBtn = document.getElementById("prev-slide-btn");
const nextSlideBtn = document.getElementById("next-slide-btn");

// Elemen Kuis
const quizStartForm = document.getElementById("quiz-start-form");
const studentNameInput = document.getElementById("student-name-input");
const quizHeartsEl = document.getElementById("quiz-hearts");
const quizScoreEl = document.getElementById("quiz-score");
const soundToggleBtn = document.getElementById("sound-toggle-btn");
const quizPlayerTag = document.getElementById("quiz-player-tag");
const quizCounterEl = document.getElementById("quiz-counter");
const quizStreakEl = document.getElementById("quiz-streak");
const quizProgressBar = document.getElementById("quiz-progress-bar");
const quizImageWrap = document.getElementById("quiz-image-wrap");
const quizImage = document.getElementById("quiz-image");
const quizQuestionEl = document.getElementById("quiz-question");
const quizOptionsEl = document.getElementById("quiz-options");
const quizFeedbackEl = document.getElementById("quiz-feedback");
const quizFeedbackTitle = document.getElementById("quiz-feedback-title");
const quizFeedbackDesc = document.getElementById("quiz-feedback-desc");
const quizNextBtn = document.getElementById("quiz-next-btn");

// Elemen Hasil Kuis
const confettiLayer = document.getElementById("confetti-layer");
const resultTrophy = document.getElementById("result-trophy");
const resultStars = document.getElementById("result-stars");
const resultPlayerName = document.getElementById("result-player-name");
const resultTitle = document.getElementById("result-title");
const resultSubtitle = document.getElementById("result-subtitle");
const resultScoreVal = document.getElementById("result-score-val");
const resultCorrectVal = document.getElementById("result-correct-val");
const resultSyncStatus = document.getElementById("result-sync-status");

// ============================================================================
// NAVIGASI ANTAR HALAMAN
// ============================================================================
function showView(viewId) {
  if (viewId !== "slide-view") {
    stopSlideAudio();
  }
  views.forEach((v) => v.classList.remove("active"));
  const target = document.getElementById(viewId);
  if (target) {
    target.classList.add("active");
    window.scrollTo({ top: 0, behavior: "instant" });
  }
}

document.querySelectorAll("[data-go]").forEach((btn) => {
  btn.addEventListener("click", () => showView(btn.dataset.go));
});

// ============================================================================
// AMBIL DATA DARI MYSQL (DENGAN CACHE & FALLBACK LOKAL)
// ============================================================================
async function loadDataFromMySQL() {
  if (!MYSQL_API_URL) {
    dataSourceBadge.textContent = "Offline (Lokal)";
    dataSourceBadge.classList.remove("connected");
    return;
  }

  refreshBtn.classList.add("spinning");
  dataSourceBadge.textContent = "Memuat MySQL...";

  try {
    const response = await fetch(MYSQL_API_URL, { cache: "no-store" });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const result = await response.json();
    if (result && result.status === "ok" && result.data) {
      appData = {
        profil: result.data.profil || APP_DATA.profil,
        capaian: result.data.capaian || APP_DATA.capaian,
        tujuan: result.data.tujuan || APP_DATA.tujuan,
        kategori: Array.isArray(result.data.kategori) && result.data.kategori.length > 0
          ? result.data.kategori
          : APP_DATA.kategori,
        kuis: Array.isArray(result.data.kuis) && result.data.kuis.length > 0
          ? result.data.kuis
          : APP_DATA.kuis
      };
      localStorage.setItem(`media_sd_mysql_cache_${APP_KODE}`, JSON.stringify(appData));
      dataSourceBadge.textContent = "Terhubung MySQL";
      dataSourceBadge.classList.add("connected");
    } else {
      throw new Error(result?.message || "Format API tidak sesuai");
    }
  } catch (error) {
    console.warn("Gagal mengambil data MySQL, memakai cache/data lokal:", error);
    const cached = localStorage.getItem(`media_sd_mysql_cache_${APP_KODE}`);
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

refreshBtn.addEventListener("click", loadDataFromMySQL);

// ============================================================================
// PROFIL / CAPAIAN / TUJUAN
// ============================================================================
function openDetailPage(pageKey) {
  const item = appData[pageKey];
  if (!item) return;

  const labelMap = { profil: "Profil", capaian: "Capaian", tujuan: "Tujuan" };
  detailTitle.textContent = labelMap[pageKey] || item.judul;
  detailCard.innerHTML = "";

  const heading = document.createElement("h3");
  heading.textContent = item.judul || labelMap[pageKey];
  detailCard.appendChild(heading);

  if (item.isi) {
    const p = document.createElement("p");
    p.textContent = item.isi;
    detailCard.appendChild(p);
  }

  if (Array.isArray(item.poin) && item.poin.length > 0) {
    const ul = document.createElement("ul");
    item.poin.forEach((teks) => {
      const li = document.createElement("li");
      li.textContent = teks;
      ul.appendChild(li);
    });
    detailCard.appendChild(ul);
  }

  showView("detail-view");
}

document.querySelectorAll(".menu-btn[data-page]").forEach((btn) => {
  btn.addEventListener("click", () => openDetailPage(btn.dataset.page));
});

// Tombol Mulai -> Menu Materi & Kuis
document.getElementById("start-btn").addEventListener("click", () => {
  showView("start-menu-view");
});

// ============================================================================
// MATERI: PILIH KATEGORI & SLIDE VIEWER
// ============================================================================
document.getElementById("open-materi-btn").addEventListener("click", () => {
  renderKategoriList();
  showView("materi-cat-view");
});

function renderKategoriList() {
  kategoriListEl.innerHTML = "";
  const list = appData.kategori || [];

  list.forEach((kat) => {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "kategori-card";

    const totalSlide = Array.isArray(kat.slides) ? kat.slides.length : 0;
    btn.innerHTML = `
      <div class="kategori-icon">${kat.ikon || "📘"}</div>
      <div class="kategori-info">
        <h3></h3>
        <p></p>
        <span class="kategori-count">${totalSlide} Slide Materi</span>
      </div>
    `;
    btn.querySelector("h3").textContent = kat.nama;
    btn.querySelector("p").textContent = kat.deskripsi;

    btn.addEventListener("click", () => startSlides(kat));
    kategoriListEl.appendChild(btn);
  });
}

function startSlides(kategori) {
  activeKategori = kategori;
  currentSlideIndex = 0;
  slideCatTitle.textContent = kategori.nama;
  renderSlide();
  showView("slide-view");
}

function stopSlideAudio() {
  if (slideAudioPlayer) {
    slideAudioPlayer.pause();
    slideAudioPlayer.currentTime = 0;
    slideAudioPlayer = null;
  }
  slideAudioBtn.classList.remove("playing");
  slideAudioIcon.textContent = "🔊";
  slideAudioLabel.textContent = "Bacakan Materi";
}

function renderSlide() {
  if (!activeKategori || !Array.isArray(activeKategori.slides)) return;
  const slides = activeKategori.slides;
  const total = slides.length;
  if (total === 0) return;

  stopSlideAudio();

  const slide = slides[currentSlideIndex];
  const nomor = currentSlideIndex + 1;

  slideCounter.textContent = `Slide ${nomor} dari ${total}`;
  slideProgressBar.style.width = `${Math.round((nomor / total) * 100)}%`;
  slideBadgeNum.textContent = `Bagian ${nomor}`;
  slideTitle.textContent = slide.judul;
  slideBody.textContent = slide.isi;

  if (slide.gambar_url) {
    slideImage.src = slide.gambar_url;
    slideImageWrap.classList.remove("hidden");
  } else {
    slideImage.src = "";
    slideImageWrap.classList.add("hidden");
  }

  if (slide.audio_url) {
    slideAudioBtn.dataset.audioUrl = slide.audio_url;
    slideAudioBtn.classList.remove("hidden");
  } else {
    slideAudioBtn.dataset.audioUrl = "";
    slideAudioBtn.classList.add("hidden");
  }

  // Restart animasi ringan tiap ganti slide
  slideCard.style.animation = "none";
  void slideCard.offsetWidth;
  slideCard.style.animation = "slidePop 0.22s ease";

  // Titik indikator slide
  slideDots.innerHTML = "";
  slides.forEach((_, idx) => {
    const dot = document.createElement("span");
    dot.className = "slide-dot" + (idx === currentSlideIndex ? " active" : "");
    slideDots.appendChild(dot);
  });

  prevSlideBtn.disabled = currentSlideIndex === 0;
  if (currentSlideIndex === total - 1) {
    nextSlideBtn.textContent = "Main Kuis! 🎮";
  } else {
    nextSlideBtn.textContent = "Lanjut →";
  }
}

slideAudioBtn.addEventListener("click", () => {
  const url = slideAudioBtn.dataset.audioUrl;
  if (!url) return;

  if (slideAudioPlayer && !slideAudioPlayer.paused) {
    stopSlideAudio();
    return;
  }

  stopSlideAudio();
  slideAudioPlayer = new Audio(url);
  slideAudioBtn.classList.add("playing");
  slideAudioIcon.textContent = "⏸️";
  slideAudioLabel.textContent = "Hentikan Suara";

  slideAudioPlayer.addEventListener("ended", stopSlideAudio);
  slideAudioPlayer.addEventListener("error", () => {
    stopSlideAudio();
    alert("Suara gagal diputar. Pastikan koneksi internet aktif.");
  });
  slideAudioPlayer.play().catch(stopSlideAudio);
});

prevSlideBtn.addEventListener("click", () => {
  if (currentSlideIndex > 0) {
    currentSlideIndex--;
    renderSlide();
  }
});

nextSlideBtn.addEventListener("click", () => {
  const total = activeKategori?.slides?.length || 0;
  if (currentSlideIndex < total - 1) {
    currentSlideIndex++;
    renderSlide();
  } else {
    openQuizIntro();
  }
});

// Dukungan Swipe (Geser Kiri/Kanan) di Layar Sentuh HP
let touchStartX = 0;
slideStage.addEventListener("touchstart", (e) => {
  touchStartX = e.changedTouches[0].screenX;
}, { passive: true });

slideStage.addEventListener("touchend", (e) => {
  const diffX = e.changedTouches[0].screenX - touchStartX;
  if (Math.abs(diffX) < 45) return;

  const total = activeKategori?.slides?.length || 0;
  if (diffX < 0 && currentSlideIndex < total - 1) {
    currentSlideIndex++;
    renderSlide();
  } else if (diffX > 0 && currentSlideIndex > 0) {
    currentSlideIndex--;
    renderSlide();
  }
}, { passive: true });

// ============================================================================
// EFEK SUARA GAME (WEB AUDIO API TANPA FILE MP3 EKSTERNAL)
// ============================================================================
function playTone(type) {
  if (!soundEnabled) return;
  try {
    if (!audioCtx) {
      const AudioContext = window.AudioContext || window.webkitAudioContext;
      audioCtx = new AudioContext();
    }
    if (audioCtx.state === "suspended") audioCtx.resume();

    const now = audioCtx.currentTime;
    const playNote = (freq, start, duration, wave = "sine") => {
      const osc = audioCtx.createOscillator();
      const gain = audioCtx.createGain();
      osc.type = wave;
      osc.frequency.setValueAtTime(freq, now + start);
      gain.gain.setValueAtTime(0.14, now + start);
      gain.gain.exponentialRampToValueAtTime(0.001, now + start + duration);
      osc.connect(gain);
      gain.connect(audioCtx.destination);
      osc.start(now + start);
      osc.stop(now + start + duration);
    };

    if (type === "correct") {
      playNote(523.25, 0, 0.12, "triangle");
      playNote(659.25, 0.1, 0.12, "triangle");
      playNote(783.99, 0.2, 0.22, "triangle");
    } else if (type === "wrong") {
      playNote(240, 0, 0.18, "sawtooth");
      playNote(180, 0.15, 0.25, "sawtooth");
    } else if (type === "finish") {
      playNote(523.25, 0, 0.14, "triangle");
      playNote(659.25, 0.12, 0.14, "triangle");
      playNote(783.99, 0.24, 0.14, "triangle");
      playNote(1046.5, 0.36, 0.35, "triangle");
    }
  } catch (e) {
    // Abaikan jika browser belum mengizinkan audio
  }
}

soundToggleBtn.addEventListener("click", () => {
  soundEnabled = !soundEnabled;
  soundToggleBtn.textContent = soundEnabled ? "🔊" : "🔇";
});

// ============================================================================
// GAME KUIS PILIHAN GANDA (10 SOAL, 3 NYAWA, NAMA SISWA)
// ============================================================================
function openQuizIntro() {
  studentNameInput.value = studentName;
  showView("quiz-intro-view");
  setTimeout(() => studentNameInput.focus(), 150);
}

document.getElementById("open-kuis-btn").addEventListener("click", openQuizIntro);

quizStartForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const val = studentNameInput.value.trim();
  if (!val) return;
  studentName = val;
  localStorage.setItem("media_sd_student_name", studentName);
  startQuizGame();
});

function shuffleArray(arr) {
  const copy = [...arr];
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}

function startQuizGame() {
  const bank = appData.kuis || [];
  quizQuestions = shuffleArray(bank).slice(0, 10);
  quizIndex = 0;
  quizScore = 0;
  quizHearts = 3;
  quizStreak = 0;
  quizCorrectCount = 0;

  quizPlayerTag.textContent = `👦 ${studentName}`;
  updateQuizHud();
  renderQuizQuestion();
  showView("quiz-view");
}

function updateQuizHud() {
  const fullHearts = "❤️".repeat(Math.max(0, quizHearts));
  const emptyHearts = "🤍".repeat(Math.max(0, 3 - quizHearts));
  quizHeartsEl.textContent = fullHearts + emptyHearts;
  quizScoreEl.textContent = `⭐ ${quizScore}`;

  if (quizStreak >= 2) {
    quizStreakEl.textContent = `🔥 Kombo x${quizStreak}!`;
    quizStreakEl.classList.remove("hidden");
  } else {
    quizStreakEl.classList.add("hidden");
  }
}

function renderQuizQuestion() {
  const total = quizQuestions.length;
  const q = quizQuestions[quizIndex];
  const nomor = quizIndex + 1;

  quizCounterEl.textContent = `Soal ${nomor} / ${total}`;
  quizProgressBar.style.width = `${Math.round((nomor / total) * 100)}%`;
  quizQuestionEl.textContent = q.pertanyaan;

  if (q.gambar_url) {
    quizImage.src = q.gambar_url;
    quizImageWrap.classList.remove("hidden");
  } else {
    quizImage.src = "";
    quizImageWrap.classList.add("hidden");
  }

  quizFeedbackEl.classList.add("hidden");
  quizFeedbackEl.classList.remove("is-correct", "is-wrong");
  quizOptionsEl.innerHTML = "";

  ["A", "B", "C", "D"].forEach((key) => {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "option-btn";
    btn.dataset.key = key;
    btn.innerHTML = `<span class="option-key">${key}</span><span class="option-text"></span>`;
    btn.querySelector(".option-text").textContent = q.pilihan[key];
    btn.addEventListener("click", () => handleAnswer(key, btn));
    quizOptionsEl.appendChild(btn);
  });
}

function handleAnswer(selectedKey, selectedBtn) {
  const q = quizQuestions[quizIndex];
  const isCorrect = selectedKey === q.kunci;

  // Nonaktifkan semua tombol setelah memilih
  const allBtns = quizOptionsEl.querySelectorAll(".option-btn");
  allBtns.forEach((b) => {
    b.disabled = true;
    if (b.dataset.key === q.kunci) {
      b.classList.add("correct");
    }
  });

  if (isCorrect) {
    quizStreak++;
    quizCorrectCount++;
    const bonus = quizStreak >= 2 ? (quizStreak - 1) * 20 : 0;
    const gained = 100 + bonus;
    quizScore += gained;
    playTone("correct");

    quizFeedbackEl.classList.add("is-correct");
    quizFeedbackTitle.textContent = `🎉 Benar! +${gained} Poin`;
  } else {
    quizStreak = 0;
    quizHearts--;
    selectedBtn.classList.add("wrong");
    playTone("wrong");

    quizFeedbackEl.classList.add("is-wrong");
    quizFeedbackTitle.textContent = `😅 Ups! Jawaban benar: ${q.kunci}`;
  }

  quizFeedbackDesc.textContent = q.pembahasan || "";
  updateQuizHud();

  const isGameOver = quizHearts <= 0;
  const isLastQuestion = quizIndex >= quizQuestions.length - 1;
  if (isGameOver) {
    quizNextBtn.textContent = "Lihat Hasil 🏁";
  } else if (isLastQuestion) {
    quizNextBtn.textContent = "Selesai & Lihat Bintang ⭐";
  } else {
    quizNextBtn.textContent = "Soal Berikutnya →";
  }

  quizFeedbackEl.classList.remove("hidden");
}

quizNextBtn.addEventListener("click", () => {
  if (quizHearts <= 0 || quizIndex >= quizQuestions.length - 1) {
    showQuizResult();
  } else {
    quizIndex++;
    renderQuizQuestion();
  }
});

document.getElementById("quit-quiz-btn").addEventListener("click", () => {
  showView("start-menu-view");
});

function showQuizResult() {
  const total = quizQuestions.length;
  const ratio = total > 0 ? quizCorrectCount / total : 0;
  const outOfHearts = quizHearts <= 0;

  resultPlayerName.textContent = `Peserta: ${studentName}`;
  resultScoreVal.textContent = quizScore;
  resultCorrectVal.textContent = `${quizCorrectCount} / ${total}`;

  if (outOfHearts) {
    resultTrophy.textContent = "💪";
    resultStars.textContent = quizCorrectCount >= 4 ? "⭐⭐☆" : "⭐☆☆";
    resultTitle.textContent = "Nyawa Habis!";
    resultSubtitle.textContent = `Tetap semangat ya ${studentName}, ayo baca materinya lagi dan coba ulang!`;
  } else if (ratio >= 0.8) {
    resultTrophy.textContent = "🏆";
    resultStars.textContent = "⭐⭐⭐";
    resultTitle.textContent = "Luar Biasa Juara!";
    resultSubtitle.textContent = `Keren banget ${studentName}, kamu menguasai materinya dengan sangat baik!`;
    launchConfetti();
    playTone("finish");
  } else if (ratio >= 0.5) {
    resultTrophy.textContent = "🎖️";
    resultStars.textContent = "⭐⭐☆";
    resultTitle.textContent = "Bagus Sekali!";
    resultSubtitle.textContent = `Hebat ${studentName}! Sedikit lagi pasti dapat 3 bintang!`;
    launchConfetti();
    playTone("finish");
  } else {
    resultTrophy.textContent = "🌟";
    resultStars.textContent = "⭐☆☆";
    resultTitle.textContent = "Terus Semangat!";
    resultSubtitle.textContent = `Yuk baca slide materinya sebentar lalu main lagi ya ${studentName}!`;
  }

  showView("quiz-result-view");
  submitQuizScore(total);
}

async function submitQuizScore(total) {
  if (!SUBMIT_QUIZ_URL) {
    resultSyncStatus.textContent = "Mode offline (nilai tampil di layar).";
    return;
  }

  resultSyncStatus.textContent = "Menyimpan nilai ke server...";
  try {
    const res = await fetch(SUBMIT_QUIZ_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        app_kode: APP_KODE,
        nama_siswa: studentName,
        skor: quizScore,
        benar: quizCorrectCount,
        total_soal: total,
        sisa_nyawa: Math.max(0, quizHearts)
      })
    });
    const json = await res.json();
    if (res.ok && json.status === "ok") {
      resultSyncStatus.textContent = "✅ Nilai berhasil tersimpan ke rekap guru!";
    } else {
      throw new Error(json.message || "Gagal simpan");
    }
  } catch (err) {
    resultSyncStatus.textContent = "📱 Mode offline (nilai tidak terkirim ke server).";
  }
}

function launchConfetti() {
  confettiLayer.innerHTML = "";
  const colors = ["#3b82f6", "#f59e0b", "#22c55e", "#ec4899", "#8b5cf6"];
  for (let i = 0; i < 40; i++) {
    const piece = document.createElement("span");
    piece.className = "confetti-piece";
    piece.style.left = `${Math.random() * 100}%`;
    piece.style.background = colors[i % colors.length];
    piece.style.animationDelay = `${Math.random() * 0.6}s`;
    confettiLayer.appendChild(piece);
  }
}

document.getElementById("replay-quiz-btn").addEventListener("click", startQuizGame);
document.getElementById("result-home-btn").addEventListener("click", () => showView("start-menu-view"));

// ============================================================================
// SPLASH SCREEN ANIMASI LOGO SAAT APLIKASI DIBUKA
// ============================================================================
const splashScreen = document.getElementById("splash-screen");
if (splashScreen) {
  setTimeout(() => {
    splashScreen.classList.add("fade-out");
    setTimeout(() => splashScreen.remove(), 500);
  }, 1800);
}

// Inisialisasi awal
loadDataFromMySQL();
