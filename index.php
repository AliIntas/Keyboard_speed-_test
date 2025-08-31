<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style/bootstrap.css">
  <link rel="stylesheet" href="style/style.css">
  <title>Klavye</title>
</head>

<body>

  <div class="">
    <?php include 'header.php'; ?>
  </div>

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-2"></div>

      <div class="mainContent col-md-8">

        <!--  <div class="siteName">
                    <h1 class="rapid">Rapid Word</h1>
                </div>-->

        <div class="game" id="game">
          <div id="word-viewport">
            <div id="word-scroll"></div>
          </div>
          <div id="stats" class="stats-wrap"></div>
        </div>


        <!-- text and timer -->
        <div class="start-score row mt-4">
          <div class="keyboardInput col-md-8">

            <form id="typing-form" action="" method="get" onsubmit="return false;">
              <input type="text" id="typing" class="keyboardtype form-control" autocorrect="off" autocomplete="off"
                autocapitalize="off" spellcheck="false" autofocus />
            </form>

          </div>

          <div class="timer" id="timer" col-md-4>01:00</div>
        </div>
        <div id="stats" class="mt-2"></div>

      </div>

      <div class="col-md-2"></div>
    </div>
  </div>
</body>

</html>
<script>
  // ====== TIMER ======
  const typingInput = document.getElementById("typing");
  const timerEl = document.getElementById("timer");

  let started = false;
  let countdownId = null;
  const DURATION = 60; // saniye
  let remaining = DURATION; // istatistikte de kullanacağız

  function fmt(sec) {
    const m = Math.floor(sec / 60);
    const s = sec % 60;
    return `${m}:${s < 10 ? "0" + s : s}`;
  }

  function lockTyping() {
    typingInput.disabled = true;
    typingInput.blur();
    typingInput.placeholder = "Süre doldu!";
  }

  function startTimer() {
    if (started) return;
    started = true;

    remaining = DURATION;
    timerEl.textContent = fmt(remaining);

    countdownId = setInterval(() => {
      remaining--;
      timerEl.textContent = fmt(remaining);
      updateStats(); // saniye başına WPS güncelle

      if (remaining <= 0) {
        clearInterval(countdownId);
        lockTyping();
        typingInput.value = ""; // bitince input temizle
        updateStats(true);      // son istatistik
      }
    }, 1000);
  }

  // İlk girişle birlikte sayaç başlasın
  typingInput.addEventListener("input", startTimer, { once: true });

  // ====== KELİMELER (havuz) ======
  const words = [
    "bilgisayar","klavye","yazılım","internet","hız","ekran","programlama","web","veri","kod","mouse","proje","oyun","dosya","php","html","css","bootstrap",
    "yazmak","okumak","çalışmak","koşmak","gitmek","gelmek","düşünmek","anlamak","çözmek","öğrenmek","yapmak","çizmek","tasarlamak","yönetmek","geliştirmek",
    "masa","sandık","telefon","tablet","kitap","defter","kalem","silgi","çanta","kapı","pencere","duvar","tavan","zemin","kablo","lamba","ışık","fiş","priz",
    "sunucu","veritabanı","tablo","satır","sütun","kayıt","alan","değer","metin","sayı","tarih","zaman","bağlantı","istek","cevap","protokol","sunum","dosya",
    "görev","işlem","yöntem","işlev","fonksiyon","parametre","değişken","sabit","koşul","döngü","liste","dizi","obje","class","metot","özellik","miras","arayüz",
    "tarayıcı","sayfa","link","bağlantı","buton","form","giriş","çıkış","yükleme","indirme","kaydet","sil","güncelle","ekle","ara","filtrele","sırala",
    "gelecek","geçmiş","şimdi","önce","sonra","bugün","yarın","dün","hafta","ay","yıl","dakika","saniye","zamanlayıcı","takvim","plan","liste","hedef","başarı",
    "algoritma","verimlilik","optimizasyon","hesaplama","işlemci","bellek","disk","depolama","yedek","güvenlik","şifre","kodlama","çözme","doğrulama","yetki",
    "kamera","fotoğraf","video","ses","mikrofon","hoparlör","ekran","monitör","çözünürlük","renk","parlaklık","kontrast","gölge","ışık","efekt","tasarım",
    "sistem","ağ","modem","yönlendirici","kablosuz","kablolu","port","ip","mac","adres","sunucu","istemci","paket","veri","ileti","mesaj","protokol","katman",
    "usb","hdmi","ethernet","vga","dvi","displayport","wifi","bluetooth","nfc","lte","5g","modül","kart","yonga","çip","bileşen","donanım","yazılım",
    "arama","bulma","yönlendirme","kaynak","hedef","konum","adres","harita","rota","mesafe","yakın","uzak","hızlı","yavaş","düz","eğim","yokuş","iniş","çıkış",
    "başlat","durdur","devam","geri","ileri","yenile","yükle","indirme","kapat","aç","kilit","çöz","başar","başarısız","hata","uyarı","bilgi","mesaj",
    "ok","sol","sağ","yukarı","aşağı","orta","büyük","küçük","geniş","dar","uzun","kısa","yüksek","alçak","ince","kalın","hafif","ağır",
    "akıl","zeka","mantık","hafıza","düşünce","bilgi","teori","pratik","deney","test","analiz","model","örnek","simülasyon","veri","ölçüm","sonuç","rapor",
    "planla","uygula","kontrol","değerlendir","başlat","bitir","ilerle","gerile","hazır","bekle","işle","gönder","al","gözlemle","izle","takip","denetle","yönet",
    "bilim","teknoloji","mühendislik","matematik","fizik","kimya","biyoloji","istatistik","geometri","algebra","diferansiyel","integral","limit","olasılık",
    "grafik","çizelge","harita","diyagram","şema","tablo","matris","vektör","koordinat","nokta","çizgi","alan","hacim","yüzey","kenar","köşe","açı","derece","radyan",
    "renk","kırmızı","yeşil","mavi","sarı","turuncu","mor","pembe","beyaz","siyah","gri","açık","koyu","şeffaf","opak","parlak","mat","metal","ahşap","taş",
    "hava","su","toprak","ateş","buz","yağmur","kar","rüzgar","fırtına","güneş","ay","yıldız","gezegen","evren","gökyüzü","bulut","sis","gökkuşağı","şimşek","gürültü"
  ];

  // ====== GAME KURULUM ======
  const gameRoot = document.getElementById("game");
  const viewport = document.getElementById("word-viewport");
  const scroller = document.getElementById("word-scroll");
  const statsEl = document.getElementById("stats");

  let wordIndex = 0;
  let correctCount = 0;
  let wrongCount = 0;
  let typedWordCount = 0; // toplam denenen kelime

  // Satır kaydırma kontrolü
  const LINE_HEIGHT = 40;  // CSS ile uyumlu
  const VISIBLE_LINES = 3; // 2-3 satır istendi, 3 yaptım (istersen 2 yap)
  let scrolledLines = 0;   // yukarı kaydırılan satır sayısı

  function generateWords(count = 400) {
    const arr = [];
    for (let i = 0; i < count; i++) {
      arr.push(words[Math.floor(Math.random() * words.length)]);
    }
    scroller.innerHTML = arr.map((w, i) => `<span data-i="${i}">${w}</span>`).join(" ");
    return arr;
  }

  let wordList = generateWords();

  // Space ile doğrulama, inputu silme
  typingInput.addEventListener("keydown", (e) => {
    if (e.key === " ") {
      e.preventDefault(); // inputa boşluk eklenmesin
      if (typingInput.disabled) return; // süre bittiyse işlem yapma

      const typed = typingInput.value.trim();
      if (!typed) { // boşsa sayma
        typingInput.value = "";
        return;
      }

      checkWord(typed);
      typingInput.value = ""; // her kelimeden sonra temizle
    }
  });

  function checkWord(word) {
    const wordSpans = scroller.querySelectorAll("span");
    if (!wordSpans[wordIndex]) return;

    // Mevcut kelimeyi renklendir
    if (word === wordList[wordIndex]) {
      wordSpans[wordIndex].classList.add("correct");
      correctCount++;
    } else {
      wordSpans[wordIndex].classList.add("wrong");
      wrongCount++;
    }

    wordIndex++;
    typedWordCount++;

    // Görünürlüğü koru: aktif kelimenin satırı görünmez olduysa yukarı kaydır
    ensureWordVisible();

    // Ekrandaki kelimeler biterse yenisini bas
    if (wordIndex >= wordList.length) {
      wordList = generateWords();
      wordIndex = 0;
      scrolledLines = 0;
      scroller.style.transform = "translateY(0)";
    }

    updateStats();
  }

  function ensureWordVisible() {
    const wordSpans = scroller.querySelectorAll("span");
    const current = wordSpans[wordIndex]; // sıradaki hedef kelime
    if (!current) return;

    const currentTop = current.offsetTop; // scroller içindeki Y
    const currentLine = Math.floor(currentTop / LINE_HEIGHT);

    // Eğer hedef kelime görünür alanın alt satırına düştüyse, bir satır yukarı kaydır
    if (currentLine >= scrolledLines + VISIBLE_LINES) {
      scrolledLines = currentLine - (VISIBLE_LINES - 1); // bir satır yukarı çık
      scroller.style.transform = `translateY(-${scrolledLines * LINE_HEIGHT}px)`;
    }
  }

  // ====== İSTATİSTİKLER ======
  function updateStats(final = false) {
    const elapsed = Math.max(0, DURATION - remaining);
    const wps = elapsed > 0 ? (typedWordCount / elapsed) : 0;

    statsEl.innerHTML = `
      <span class="stat-correct"><strong>Doğru:</strong> ${correctCount}</span>
      <span class="stat-wrong"><strong>Yanlış:</strong> ${wrongCount}</span>
      <span><strong>Kelime/sn (WPS):</strong> ${wps.toFixed(2)}</span>
      ${final ? `<span><strong>Durum:</strong> Süre doldu</span>` : ""}
    `;
  }

  // Başlangıç görünümü
  timerEl.textContent = fmt(DURATION);
  updateStats();

  // ====== STİL ======
  const style = document.createElement("style");
  style.textContent = `
    /* Game alanı: üstte 3 satır kelime, altta istatistik */
    #game {
      background:azure;
      padding: 5px;
      border-radius: 8px;
    }

    /* Satır yüksekliği (JS'teki LINE_HEIGHT ile eşit olmalı) */
    #word-viewport {
      line-height: 40px;
      font-size: 22px;
      height: ${LINE_HEIGHT * VISIBLE_LINES}px; /* 3 satır görünür */
      overflow: hidden;            /* sadece 3 satır görünsün */
      position: relative;
    }

    #word-scroll {
      will-change: transform;
      transition: transform 180ms ease-out; /* yumuşak kayma */
      word-wrap: break-word;
    }

    #word-scroll span.correct { color: #198754; } /* bootstrap success */
    #word-scroll span.wrong  { color: #dc3545; }  /* bootstrap danger */

    /* İstatistik paneli oyun alanının en altında */
    #stats.stats-wrap {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      font-size: 14px;
      background: #ffffff;
      border: 1px solid #e9ecef;
      border-radius: 6px;
      padding: 6px 10px;
      margin-top: 85px;
    }
    #stats .stat-correct { color: #198754; }
    #stats .stat-wrong   { color: #dc3545; }
  `;
  document.head.appendChild(style);
</script>
