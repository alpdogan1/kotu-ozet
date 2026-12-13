const ANAHTAR_TEMA = 'kotu_ozet_tema';
const ANAHTAR_FILTRE = 'kotu_ozet_platform_filtre';
const ANAHTAR_ILERLEME = 'kotu_ozet_ilerleme';
const ANAHTAR_GUNLUK_EMOJI = 'kotu_ozet_gunluk_emoji';
const ANAHTAR_SES = 'kotu_ozet_ses';

const MAKSIMUM_HAK = 4;

const IKON_YILDIZ = '<svg class="ui-pixel-ikon yildiz-renk" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M5 0h1v1h-1zM5 1h1v1h-1zM4 2h3v1h-3zM4 3h3v1h-3zM0 4h11v1h-11zM1 5h9v1h-9zM2 6h7v1h-7zM2 7h7v1h-7zM1 8h4v1h-4zM6 8h4v1h-4zM1 9h2v1h-2zM8 9h2v1h-2zM0 10h1v1h-1zM10 10h1v1h-1z"/></svg>';
const IKON_NOT = '<svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M1 0h9v1h-9zM0 1h2v1h-2zM9 1h2v1h-2zM0 2h1v1h-1zM3 2h5v1h-5zM10 2h1v1h-1zM0 3h1v1h-1zM10 3h1v1h-1zM0 4h1v1h-1zM3 4h5v1h-5zM10 4h1v1h-1zM0 5h1v1h-1zM10 5h1v1h-1zM0 6h1v1h-1zM3 6h3v1h-3zM10 6h1v1h-1zM0 7h1v1h-1zM10 7h1v1h-1zM0 8h2v1h-2zM9 8h2v1h-2zM1 9h9v1h-9z"/></svg>';
const IKON_SES_ACIK = '<svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M5 0h1v1h-1zM4 1h2v1h-2zM8 1h1v1h-1zM3 2h3v1h-3zM9 2h1v1h-1zM1 3h5v1h-5zM7 3h1v1h-1zM10 3h1v1h-1zM1 4h5v1h-5zM8 4h1v1h-1zM10 4h1v1h-1zM1 5h5v1h-5zM8 5h1v1h-1zM10 5h1v1h-1zM1 6h5v1h-5zM8 6h1v1h-1zM10 6h1v1h-1zM1 7h5v1h-5zM7 7h1v1h-1zM10 7h1v1h-1zM3 8h3v1h-3zM9 8h1v1h-1zM4 9h2v1h-2zM8 9h1v1h-1zM5 10h1v1h-1z"/></svg>';
const IKON_SES_KAPALI = '<svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M5 0h1v1h-1zM4 1h2v1h-2zM3 2h3v1h-3zM1 3h5v1h-5zM7 3h1v1h-1zM10 3h1v1h-1zM1 4h5v1h-5zM8 4h2v1h-2zM1 5h5v1h-5zM8 5h2v1h-2zM1 6h5v1h-5zM8 6h2v1h-2zM1 7h5v1h-5zM7 7h1v1h-1zM10 7h1v1h-1zM3 8h3v1h-3zM4 9h2v1h-2zM5 10h1v1h-1z"/></svg>';
const IKON_GUNES = '<svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M5 0h1v1h-1zM1 1h1v1h-1zM5 1h1v1h-1zM9 1h1v1h-1zM2 2h1v1h-1zM8 2h1v1h-1zM4 3h3v1h-3zM3 4h5v1h-5zM0 5h2v1h-2zM3 5h5v1h-5zM9 5h2v1h-2zM3 6h5v1h-5zM4 7h3v1h-3zM2 8h1v1h-1zM8 8h1v1h-1zM1 9h1v1h-1zM5 9h1v1h-1zM9 9h1v1h-1zM5 10h1v1h-1z"/></svg>';
const IKON_AY = '<svg class="ui-pixel-ikon" viewBox="0 0 11 11" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path class="ui-dolgu" d="M4 0h4v1h-4zM2 1h5v1h-5zM1 2h5v1h-5zM1 3h4v1h-4zM0 4h5v1h-5zM0 5h5v1h-5zM0 6h5v1h-5zM1 7h4v1h-4zM9 7h1v1h-1zM1 8h9v1h-9zM2 9h7v1h-7zM4 10h4v1h-4z"/></svg>';

let sesAcik = true;
let sesBaglami = null;
let kediBalonZamanlayici = null;
let kediTikSayaci = 0;
let dinoBalonZamanlayici = null;
let dinoTikSayaci = 0;

document.addEventListener('DOMContentLoaded', () => {
    temaSistemiBaslat();
    sesSisteminiBaslat();
    kediMaskotuBaslat();
    dinoMaskotuBaslat();
    aksesuarlariBaslat();
    yardimModaliniBaslat();

    if (document.body.dataset.sayfa === 'oyun') {
        oyunSayfasiniBaslat();
    }
});

function temaSistemiBaslat() {
    const temaButonu = document.getElementById('tema-butonu');
    const kayitliTema = localStorage.getItem(ANAHTAR_TEMA) || 'acik';

    temaUygula(kayitliTema, temaButonu);

    if (temaButonu) {
        temaButonu.addEventListener('click', () => {
            const koyuMu = document.body.classList.contains('koyu-tema');
            const yeniTema = koyuMu ? 'acik' : 'koyu';
            localStorage.setItem(ANAHTAR_TEMA, yeniTema);
            temaUygula(yeniTema, temaButonu);
            sesCal('tik');
        });
    }
}

function temaUygula(tema, buton) {
    const sadeceIkon = buton && buton.dataset.ikon === 'evet';

    if (tema === 'koyu') {
        document.body.classList.add('koyu-tema');
        if (buton) {
            if (sadeceIkon) {
                buton.innerHTML = IKON_GUNES;
                buton.title = 'Açık Tema';
            } else {
                buton.textContent = '☀️ Açık Tema';
            }
        }
    } else {
        document.body.classList.remove('koyu-tema');
        if (buton) {
            if (sadeceIkon) {
                buton.innerHTML = IKON_AY;
                buton.title = 'Koyu Tema';
            } else {
                buton.textContent = '🌙 Koyu Tema';
            }
        }
    }
}

function sesSisteminiBaslat() {
    const sesButonu = document.getElementById('ses-butonu');
    sesAcik = localStorage.getItem(ANAHTAR_SES) !== 'kapali';

    function gorunumuGuncelle() {
        if (!sesButonu) return;
        sesButonu.innerHTML = sesAcik ? IKON_SES_ACIK : IKON_SES_KAPALI;
        sesButonu.title = sesAcik ? 'Sesi Kapat' : 'Sesi Aç';
    }

    gorunumuGuncelle();

    if (sesButonu) {
        sesButonu.addEventListener('click', () => {
            sesAcik = !sesAcik;
            localStorage.setItem(ANAHTAR_SES, sesAcik ? 'acik' : 'kapali');
            gorunumuGuncelle();
            if (sesAcik) sesCal('tik');
        });
    }
}

function sesBaglamiAl(sadeceAciksa) {
    if (!sesAcik) return null;
    if (sadeceAciksa && (!sesBaglami || sesBaglami.state !== 'running')) {
        return null;
    }

    const Ctx = window.AudioContext || window.webkitAudioContext;
    if (!Ctx) return null;

    if (!sesBaglami) {
        sesBaglami = new Ctx();
    }
    if (sesBaglami.state === 'suspended') {
        sesBaglami.resume().catch(() => {});
    }
    return sesBaglami;
}

function notaCal(ctx, frekans, baslangic, sure, dalga, seviye, bitisFrekans) {
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();

    osc.type = dalga;
    osc.frequency.setValueAtTime(frekans, baslangic);
    if (bitisFrekans) {
        osc.frequency.exponentialRampToValueAtTime(bitisFrekans, baslangic + sure);
    }

    gain.gain.setValueAtTime(0.001, baslangic);
    gain.gain.linearRampToValueAtTime(seviye, baslangic + 0.01);
    gain.gain.exponentialRampToValueAtTime(0.001, baslangic + sure);

    osc.connect(gain);
    gain.connect(ctx.destination);

    osc.start(baslangic);
    osc.stop(baslangic + sure + 0.02);
}

function sesCal(tip) {
    try {
        const ctx = sesBaglamiAl(tip === 'yaz');
        if (!ctx) return;
        const t = ctx.currentTime;

        if (tip === 'dogru') {
            notaCal(ctx, 523.25, t, 0.11, 'square', 0.05);
            notaCal(ctx, 659.25, t + 0.09, 0.11, 'square', 0.05);
            notaCal(ctx, 783.99, t + 0.18, 0.12, 'square', 0.055);
            notaCal(ctx, 1046.5, t + 0.28, 0.24, 'triangle', 0.09);
        } else if (tip === 'yanlis') {
            notaCal(ctx, 220, t, 0.14, 'triangle', 0.09, 145);
            notaCal(ctx, 165, t + 0.11, 0.16, 'triangle', 0.08, 115);
        } else if (tip === 'ipucu') {
            notaCal(ctx, 660, t, 0.08, 'triangle', 0.06);
            notaCal(ctx, 880, t + 0.07, 0.12, 'triangle', 0.06);
        } else if (tip === 'miyav') {
            notaCal(ctx, 560, t, 0.09, 'triangle', 0.07, 840);
            notaCal(ctx, 840, t + 0.09, 0.14, 'triangle', 0.06, 610);
        } else if (tip === 'zipla') {
            notaCal(ctx, 320, t, 0.13, 'square', 0.045, 760);
        } else if (tip === 'yaz') {
            const perde = 350 + Math.random() * 75;
            notaCal(ctx, perde, t, 0.026, 'triangle', 0.018);
        } else if (tip === 'tik') {
            notaCal(ctx, 480, t, 0.045, 'triangle', 0.05, 560);
        }
    } catch {
    }
}

function kediTepkiVer(tip, ozelMetin) {
    const kedi = document.getElementById('kedi-maskot');
    const balon = document.getElementById('kedi-balon');
    if (!kedi || !balon) return;

    if (tip !== 'saskin') {
        kedi.classList.remove('zipla');
        void kedi.offsetWidth;
        kedi.classList.add('zipla');
        setTimeout(() => kedi.classList.remove('zipla'), 460);
    }

    const metinler = {
        kazandi: ['miyav!', 'purr~', 'harika!'],
        mutlu: ['miyav!', 'purr~', 'harika!'],
        saskin: ['tüh...', 'hımm...', 'miyav...'],
        tik: ['miyav!', 'purr~', 'mrrp!', 'pır~']
    };

    const havuz = metinler[tip] || metinler.tik;
    const metin = ozelMetin || havuz[kediTikSayaci % havuz.length];
    kediTikSayaci += 1;

    balon.className = 'maskot-balon';
    if (tip === 'saskin') {
        balon.classList.add('saskin');
    } else if (tip === 'kazandi') {
        balon.classList.add('kazandi');
    }

    balon.textContent = metin;
    balon.classList.remove('gizli');

    if (kediBalonZamanlayici) clearTimeout(kediBalonZamanlayici);
    kediBalonZamanlayici = setTimeout(() => {
        balon.classList.add('gizli');
    }, 1600);
}

function kediMaskotuBaslat() {
    const kedi = document.getElementById('kedi-maskot');
    if (!kedi) return;

    kedi.addEventListener('click', () => {
        sesCal('miyav');
        kediTepkiVer('tik');
    });
}

function dinoTepkiVer(metin, tip = 'mutlu') {
    const dino = document.getElementById('dino-maskot');
    const balon = document.getElementById('dino-balon');
    if (!dino) return;

    const uzgunMu = tip === 'uzgun' || tip === 'saskin';
    const animSinif = uzgunMu ? 'uzgun' : 'zipla';
    dino.classList.remove('zipla', 'uzgun');
    void dino.offsetWidth;
    dino.classList.add(animSinif);

    setTimeout(() => {
        dino.classList.remove('zipla', 'uzgun');
    }, 620);

    if (!balon) return;

    let sozler = ['rawr!', '*zıp!*', 'grr~', 'yuppi!'];
    if (tip === 'uzgun') {
        sozler = ['ah be...', 'olsun!', 'bir dahakine!', 'tüh...'];
    } else if (tip === 'saskin') {
        sozler = ['yaklaştın!', 'bi daha!', 'ipucu!', 'hımm...'];
    }

    balon.className = 'maskot-balon';
    if (uzgunMu) {
        balon.classList.add('saskin');
    } else if (tip === 'kazandi') {
        balon.classList.add('kazandi');
    }

    balon.textContent = metin || sozler[dinoTikSayaci % sozler.length];
    dinoTikSayaci += 1;
    balon.classList.remove('gizli');

    if (dinoBalonZamanlayici) clearTimeout(dinoBalonZamanlayici);
    dinoBalonZamanlayici = setTimeout(() => {
        balon.classList.add('gizli');
    }, 1600);
}

function dinoTacGuncelle() {
    const dino = document.getElementById('dino-maskot');
    const ozetSeri = ilerlemeOku().seri;
    const emojiSeri = gunlukEmojiOku().gunlukSeri;

    if (dino) {
        dino.classList.toggle('tacli', ozetSeri >= 3 || emojiSeri >= 3);
    }

    const hudOzet = document.getElementById('hud-seri-ozet');
    const hudEmoji = document.getElementById('hud-seri-emoji');
    if (hudOzet) hudOzet.classList.toggle('kombo-aktif', ozetSeri >= 2);
    if (hudEmoji) hudEmoji.classList.toggle('kombo-aktif', emojiSeri >= 2);
}

function dinoMaskotuBaslat() {
    const dino = document.getElementById('dino-maskot');
    if (!dino) return;

    dinoTacGuncelle();

    dino.addEventListener('click', () => {
        sesCal('zipla');
        dinoTepkiVer();
    });
}

function aksesuarlariBaslat() {
    const aksesuarlar = document.querySelectorAll('.raf-aksesuar');
    aksesuarlar.forEach((el) => {
        el.addEventListener('click', () => {
            el.classList.remove('zipla');
            void el.offsetWidth;
            el.classList.add('zipla');
            const tur = el.dataset.aksesuar;

            if (tur === 'kahve') {
                sesCal('tik');
                kediTepkiVer('mutlu', 'sıcak!');
            } else if (tur === 'mum') {
                const sonduMu = el.classList.toggle('sonuk');
                sesCal(sonduMu ? 'yanlis' : 'ipucu');
                dinoTepkiVer(sonduMu ? 'puf~' : 'ışık!');
            }
        });
    });
}

function pixelYildizPatlat(kartEl) {
    const renkler = ['#f0b342', '#e8723a', '#6b9657', '#f48ca0', '#fff4de'];
    const adet = 14;

    for (let i = 0; i < adet; i++) {
        const parcacik = document.createElement('span');
        parcacik.className = 'pixel-konfeti';

        const aci = (Math.PI * 2 * i) / adet + (Math.random() - 0.5) * 0.35;
        const mesafe = 65 + Math.random() * 85;
        const dx = Math.round(Math.cos(aci) * mesafe);
        const dy = Math.round(Math.sin(aci) * mesafe - 28);
        const rot = Math.round((Math.random() - 0.5) * 320);

        parcacik.style.backgroundColor = renkler[i % renkler.length];
        parcacik.style.setProperty('--dx', `${dx}px`);
        parcacik.style.setProperty('--dy', `${dy}px`);
        parcacik.style.setProperty('--rot', `${rot}deg`);

        kartEl.appendChild(parcacik);
        setTimeout(() => parcacik.remove(), 900);
    }
}

function yardimModaliniBaslat() {
    const acButon = document.getElementById('yardim-butonu');
    const kapatButon = document.getElementById('yardim-kapat');
    const modal = document.getElementById('yardim-modal');

    if (!acButon || !modal) return;

    const kapat = () => modal.classList.add('gizli');

    acButon.addEventListener('click', () => {
        sesCal('tik');
        modal.classList.remove('gizli');
    });
    if (kapatButon) kapatButon.addEventListener('click', kapat);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) kapat();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('gizli')) {
            kapat();
        }
    });
}

function metinNormallestir(metin) {
    return String(metin || '').trim().toLocaleLowerCase('tr-TR');
}

function pixelKalpSvg(doluMu) {
    const sinif = doluMu ? 'pixel-kalp kalp-dolu' : 'pixel-kalp kalp-bos';
    return `<svg class="${sinif}" viewBox="0 0 11 10" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path class="k-kontur" d="M2 0h2v1h1v1h1V1h1V0h2v1h1v1h1v3h-1v1H9v1H8v1H7v1H6v1H5V9H4V8H3V7H2V6H1V5H0V2h1V1h1z"/>
        <path class="k-dolgu" d="M2 1h2v1h1v1h1V2h1V1h2v1h1v3H9v1H8v1H7v1H6v1H5V8H4V7H3V6H2V5H1V2h1z"/>
        <path class="k-golge" d="M9 3h1v2H9zM8 5h1v1H8zM7 6h1v1H7zM6 7h1v1H6zM5 8h1v1H5z"/>
        <path class="k-parlak" d="M2 2h2v1H3v1H2z"/>
    </svg>`;
}

function canCubuguCiz(kapsayici, kalan) {
    let html = '';
    for (let i = 0; i < MAKSIMUM_HAK; i++) {
        html += pixelKalpSvg(i < kalan);
    }
    kapsayici.innerHTML = html;
}

function kartSalla(kartEl) {
    kartEl.classList.remove('salla', 'kutla');
    void kartEl.offsetWidth;
    kartEl.classList.add('salla');
}

function kartKutla(kartEl) {
    kartEl.classList.remove('salla', 'kutla');
    void kartEl.offsetWidth;
    kartEl.classList.add('kutla');
    pixelYildizPatlat(kartEl);
}

function harfIpucuUret(oyunAdi) {
    return oyunAdi
        .split(' ')
        .map((kelime) => {
            const karakterler = Array.from(kelime);
            return karakterler
                .map((karakter, indeks) => {
                    if (indeks === 0) return karakter;
                    return /[\p{L}\p{N}]/u.test(karakter) ? '_' : karakter;
                })
                .join(' ');
        })
        .join('   ');
}

function tarihAnahtariUret(tarih = new Date()) {
    const yil = tarih.getFullYear();
    const ay = String(tarih.getMonth() + 1).padStart(2, '0');
    const gun = String(tarih.getDate()).padStart(2, '0');
    return `${yil}-${ay}-${gun}`;
}

function dunTarihAnahtari() {
    const dun = new Date();
    dun.setDate(dun.getDate() - 1);
    return tarihAnahtariUret(dun);
}

function tariheGoreIndeksSec(tarihMetni, uzunluk) {
    let ozetSayi = 0;
    for (let i = 0; i < tarihMetni.length; i++) {
        ozetSayi = (ozetSayi * 31 + tarihMetni.charCodeAt(i)) % 1000003;
    }
    return ozetSayi % uzunluk;
}

function otomatikTamamlamaBagla(girdiEl, listeEl, oyunAdlari, pasifMiFn) {
    let seciliIndeks = -1;

    function kapat() {
        listeEl.classList.add('gizli');
        seciliIndeks = -1;
    }

    function vurguyuGuncelle() {
        const ogeler = listeEl.querySelectorAll('li');
        ogeler.forEach((li, indeks) => {
            if (indeks === seciliIndeks) {
                li.classList.add('secili');
                li.scrollIntoView({ block: 'nearest' });
            } else {
                li.classList.remove('secili');
            }
        });
    }

    function guncelle() {
        const aranan = metinNormallestir(girdiEl.value);
        listeEl.innerHTML = '';
        seciliIndeks = -1;

        if (pasifMiFn() || aranan === '') {
            listeEl.classList.add('gizli');
            return;
        }

        const eslesenler = oyunAdlari
            .filter((ad) => metinNormallestir(ad).includes(aranan))
            .slice(0, 8);

        if (eslesenler.length === 0) {
            listeEl.classList.add('gizli');
            return;
        }

        eslesenler.forEach((oyunAdi) => {
            const li = document.createElement('li');
            li.textContent = oyunAdi;
            li.addEventListener('click', () => {
                girdiEl.value = oyunAdi;
                kapat();
                girdiEl.focus();
            });
            listeEl.appendChild(li);
        });

        listeEl.classList.remove('gizli');
    }

    girdiEl.addEventListener('input', guncelle);
    girdiEl.addEventListener('focus', guncelle);

    girdiEl.addEventListener('keydown', (e) => {
        if (listeEl.classList.contains('gizli')) return;
        const ogeler = listeEl.querySelectorAll('li');
        if (ogeler.length === 0) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            seciliIndeks = (seciliIndeks + 1) % ogeler.length;
            vurguyuGuncelle();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            seciliIndeks = (seciliIndeks - 1 + ogeler.length) % ogeler.length;
            vurguyuGuncelle();
        } else if (e.key === 'Enter' && seciliIndeks >= 0) {
            e.preventDefault();
            girdiEl.value = ogeler[seciliIndeks].textContent;
            kapat();
        } else if (e.key === 'Escape') {
            kapat();
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.otomatik-tamamlama')) {
            kapat();
        }
    });

    return { kapat };
}

function oyunSayfasiniBaslat() {
    const veriElementi = document.getElementById('sorular-verisi');
    if (!veriElementi) return;

    let tumSorular = [];
    try {
        tumSorular = JSON.parse(veriElementi.textContent);
    } catch {
        return;
    }

    const benzersizOyunAdlari = [...new Set(tumSorular.map((s) => s.oyun_adi))].sort((a, b) =>
        a.localeCompare(b, 'tr')
    );

    const modButon = document.getElementById('mod-degistir-buton');
    const ozetBolum = document.getElementById('bolum-ozet');
    const emojiBolum = document.getElementById('bolum-emoji');

    let aktifMod = 'ozet';

    function modUygula(mod) {
        aktifMod = mod;
        const emojiMi = mod === 'emoji';
        ozetBolum.classList.toggle('gizli', emojiMi);
        emojiBolum.classList.toggle('gizli', !emojiMi);

        if (modButon) {
            modButon.classList.toggle('aktif', emojiMi);
            modButon.innerHTML = emojiMi
                ? `${IKON_NOT}<span>Kötü Özet</span>`
                : `${IKON_YILDIZ}<span>Günlük Emoji</span>`;
        }
    }

    modUygula('ozet');

    if (modButon) {
        modButon.addEventListener('click', () => {
            sesCal('tik');
            modUygula(aktifMod === 'ozet' ? 'emoji' : 'ozet');
        });
    }

    kotuOzetModunuBaslat(tumSorular, benzersizOyunAdlari);
    gunlukEmojiModunuBaslat(tumSorular, benzersizOyunAdlari);
}

function ilerlemeOku() {
    const varsayilan = {
        dogru: 0,
        yanlis: 0,
        seri: 0,
        enIyiSeri: 0,
        cozulenIdler: []
    };

    try {
        const ham = localStorage.getItem(ANAHTAR_ILERLEME);
        if (!ham) return varsayilan;
        const veri = JSON.parse(ham);
        return {
            dogru: Number(veri.dogru) || 0,
            yanlis: Number(veri.yanlis) || 0,
            seri: Number(veri.seri) || 0,
            enIyiSeri: Number(veri.enIyiSeri) || 0,
            cozulenIdler: Array.isArray(veri.cozulenIdler) ? veri.cozulenIdler : []
        };
    } catch {
        return varsayilan;
    }
}

function ilerlemeKaydet(ilerleme) {
    localStorage.setItem(ANAHTAR_ILERLEME, JSON.stringify(ilerleme));
}

function kotuOzetModunuBaslat(tumSorular, benzersizOyunAdlari) {
    const filtreSecim = document.getElementById('oyun-platform-filtre');
    const istDogru = document.getElementById('istatistik-dogru');
    const istSeri = document.getElementById('istatistik-seri');
    const istEnIyi = document.getElementById('istatistik-en-iyi');
    const istKalan = document.getElementById('istatistik-kalan');
    const sifirlaButonu = document.getElementById('ilerleme-sifirla');
    const tekrarOynaButonu = document.getElementById('tekrar-oyna-butonu');

    const oyunKarti = document.getElementById('oyun-karti');
    const filtreBosMesaj = document.getElementById('filtre-bos-mesaj');
    const hepsiBittiMesaj = document.getElementById('hepsi-bitti-mesaj');

    const kalanHakEl = document.getElementById('kalan-hak');
    const kotuOzetMetni = document.getElementById('kotu-ozet-metni');

    const tahminFormu = document.getElementById('tahmin-formu');
    const tahminGirdi = document.getElementById('tahmin-girdi');
    const oneriListesi = document.getElementById('oneri-listesi');
    const tahminButonu = document.getElementById('tahmin-butonu');
    const pesEtButonu = document.getElementById('pes-et-butonu');

    const oyunMesaj = document.getElementById('oyun-mesaj');
    const yanlisTahminlerAlani = document.getElementById('yanlis-tahminler');
    const sonrakiSoruButonu = document.getElementById('sonraki-soru-butonu');

    const ipucu1 = document.getElementById('ipucu-1');
    const ipucu2 = document.getElementById('ipucu-2');
    const ipucu3 = document.getElementById('ipucu-3');

    let ilerleme = ilerlemeOku();
    let aktifSoru = null;
    let yanlisTahminler = [];
    let turBitti = false;
    let daktiloZamanlayici = null;
    let daktiloTamMetin = '';

    const tamamlama = otomatikTamamlamaBagla(
        tahminGirdi,
        oneriListesi,
        benzersizOyunAdlari,
        () => turBitti
    );

    function daktiloDurdur(tamamla) {
        if (daktiloZamanlayici) {
            clearInterval(daktiloZamanlayici);
            daktiloZamanlayici = null;
        }
        if (tamamla && daktiloTamMetin) {
            kotuOzetMetni.textContent = daktiloTamMetin;
        }
    }

    function daktiloYaz(metin) {
        daktiloDurdur(false);
        daktiloTamMetin = metin;
        const karakterler = Array.from(metin);
        let indeks = 0;
        let adim = 0;
        kotuOzetMetni.textContent = '';

        daktiloZamanlayici = setInterval(() => {
            indeks += 2;
            adim += 1;
            kotuOzetMetni.textContent = karakterler.slice(0, indeks).join('');
            if (adim % 3 === 1) {
                sesCal('yaz');
            }
            if (indeks >= karakterler.length) {
                daktiloDurdur(true);
            }
        }, 22);
    }

    kotuOzetMetni.addEventListener('click', () => {
        if (daktiloZamanlayici) {
            daktiloDurdur(true);
        }
    });

    const kayitliFiltre = localStorage.getItem(ANAHTAR_FILTRE) || '';
    const gecerliSecenekler = Array.from(filtreSecim.options).map((opt) => opt.value);
    if (gecerliSecenekler.includes(kayitliFiltre)) {
        filtreSecim.value = kayitliFiltre;
    }

    function filtrelenmisHavuzuGetir() {
        const seciliPlatform = filtreSecim.value;
        if (!seciliPlatform) return tumSorular;
        return tumSorular.filter((soru) => soru.platform === seciliPlatform);
    }

    function istatistikleriGuncelle() {
        const havuz = filtrelenmisHavuzuGetir();
        const kalanSayisi = havuz.filter((s) => !ilerleme.cozulenIdler.includes(s.id)).length;

        istDogru.textContent = ilerleme.dogru;
        istSeri.textContent = ilerleme.seri;
        istEnIyi.textContent = ilerleme.enIyiSeri;
        istKalan.textContent = kalanSayisi;
        dinoTacGuncelle();
    }

    function mesajGoster(tip, metin) {
        oyunMesaj.className = 'mesaj ' + tip;
        oyunMesaj.textContent = metin;
        oyunMesaj.classList.remove('gizli');
    }

    function ipucuAyarla(el, acikMi, ikon, metin) {
        el.className = acikMi ? 'ipucu-cip acik' : 'ipucu-cip kilitli';
        el.querySelector('.ipucu-ikon').textContent = ikon;
        el.querySelector('.ipucu-deger').textContent = metin;
    }

    function ipuclariniSifirla() {
        ipucuAyarla(ipucu1, false, '🔒', 'Platform & Tür');
        ipucuAyarla(ipucu2, false, '🔒', 'Yıl & Yapımcı');
        ipucuAyarla(ipucu3, false, '🔒', 'Harf İpucu');
    }

    function ipucuAc(seviye) {
        if (!aktifSoru) return;

        if (seviye >= 1) {
            ipucuAyarla(ipucu1, true, '🏷️', `${aktifSoru.platform} · ${aktifSoru.tur}`);
        }
        if (seviye >= 2) {
            ipucuAyarla(ipucu2, true, '📅', `${aktifSoru.cikis_yili} · ${aktifSoru.yapimci}`);
        }
        if (seviye >= 3) {
            ipucuAyarla(ipucu3, true, '🔤', harfIpucuUret(aktifSoru.oyun_adi));
        }
    }

    function yanlisTahminleriCiz() {
        if (yanlisTahminler.length === 0) {
            yanlisTahminlerAlani.classList.add('gizli');
            yanlisTahminlerAlani.innerHTML = '';
            return;
        }

        yanlisTahminlerAlani.innerHTML = '';
        yanlisTahminler.forEach((tahmin) => {
            const etiket = document.createElement('span');
            etiket.className = 'yanlis-etiket';
            etiket.textContent = '✗ ' + tahmin;
            yanlisTahminlerAlani.appendChild(etiket);
        });
        yanlisTahminlerAlani.classList.remove('gizli');
    }

    function yeniSoruYukle() {
        daktiloDurdur(false);
        const havuz = filtrelenmisHavuzuGetir();
        istatistikleriGuncelle();

        oyunKarti.classList.remove('kutla', 'salla');
        oyunKarti.classList.add('gizli');
        filtreBosMesaj.classList.add('gizli');
        hepsiBittiMesaj.classList.add('gizli');

        if (havuz.length === 0) {
            filtreBosMesaj.classList.remove('gizli');
            return;
        }

        const cozulmemisler = havuz.filter((s) => !ilerleme.cozulenIdler.includes(s.id));
        if (cozulmemisler.length === 0) {
            hepsiBittiMesaj.classList.remove('gizli');
            return;
        }

        const rastgeleIndeks = Math.floor(Math.random() * cozulmemisler.length);
        aktifSoru = cozulmemisler[rastgeleIndeks];
        yanlisTahminler = [];
        turBitti = false;

        oyunKarti.classList.remove('gizli');
        canCubuguCiz(kalanHakEl, MAKSIMUM_HAK);
        daktiloYaz('“' + aktifSoru.kotu_ozet + '”');

        tahminGirdi.value = '';
        tahminGirdi.disabled = false;
        tahminButonu.disabled = false;
        pesEtButonu.disabled = false;
        pesEtButonu.classList.remove('gizli');
        tamamlama.kapat();
        oyunMesaj.classList.add('gizli');
        sonrakiSoruButonu.classList.add('gizli');

        ipuclariniSifirla();
        yanlisTahminleriCiz();
    }

    function turuBitir(kazandiMi, mesajMetni) {
        daktiloDurdur(true);
        turBitti = true;
        tahminGirdi.disabled = true;
        tahminButonu.disabled = true;
        pesEtButonu.disabled = true;
        pesEtButonu.classList.add('gizli');
        tamamlama.kapat();

        ipucuAc(3);

        if (!ilerleme.cozulenIdler.includes(aktifSoru.id)) {
            ilerleme.cozulenIdler.push(aktifSoru.id);
        }

        if (kazandiMi) {
            ilerleme.dogru += 1;
            ilerleme.seri += 1;
            if (ilerleme.seri > ilerleme.enIyiSeri) {
                ilerleme.enIyiSeri = ilerleme.seri;
            }
            sesCal('dogru');
            kartKutla(oyunKarti);
            kediTepkiVer('kazandi');
            dinoTepkiVer(ilerleme.seri >= 3 ? 'kral!' : 'yaşasın!', 'kazandi');
            mesajGoster('basari', mesajMetni);
        } else {
            ilerleme.yanlis += 1;
            ilerleme.seri = 0;
            sesCal('yanlis');
            kediTepkiVer('saskin');
            dinoTepkiVer(null, 'uzgun');
            mesajGoster('hata', mesajMetni);
        }

        ilerlemeKaydet(ilerleme);
        istatistikleriGuncelle();
        sonrakiSoruButonu.classList.remove('gizli');
    }

    tahminFormu.addEventListener('submit', (e) => {
        e.preventDefault();
        if (turBitti || !aktifSoru) return;

        const tahmin = tahminGirdi.value.trim();
        if (tahmin === '') {
            mesajGoster('bilgi', 'Bir oyun adı yaz veya önerilerden seç.');
            return;
        }

        if (yanlisTahminler.some((t) => metinNormallestir(t) === metinNormallestir(tahmin))) {
            mesajGoster('bilgi', 'Bu oyunu zaten denedin.');
            return;
        }

        if (metinNormallestir(tahmin) === metinNormallestir(aktifSoru.oyun_adi)) {
            turuBitir(true, `🎉 Doğru! ${aktifSoru.oyun_adi}`);
            return;
        }

        yanlisTahminler.push(tahmin);
        yanlisTahminleriCiz();
        tahminGirdi.value = '';
        tamamlama.kapat();

        const kalan = MAKSIMUM_HAK - yanlisTahminler.length;
        canCubuguCiz(kalanHakEl, kalan);
        kartSalla(oyunKarti);

        if (kalan <= 0) {
            turuBitir(false, `Hakların doldu — Cevap: ${aktifSoru.oyun_adi}`);
        } else {
            ipucuAc(yanlisTahminler.length);
            sesCal('ipucu');
            kediTepkiVer('saskin');
            dinoTepkiVer(null, 'saskin');
            oyunMesaj.classList.add('gizli');
            tahminGirdi.focus();
        }
    });

    pesEtButonu.addEventListener('click', () => {
        if (turBitti || !aktifSoru) return;
        canCubuguCiz(kalanHakEl, 0);
        turuBitir(false, `Cevap: ${aktifSoru.oyun_adi}`);
    });

    sonrakiSoruButonu.addEventListener('click', () => {
        sesCal('tik');
        yeniSoruYukle();
    });

    filtreSecim.addEventListener('change', () => {
        localStorage.setItem(ANAHTAR_FILTRE, filtreSecim.value);
        sesCal('tik');
        yeniSoruYukle();
    });

    function ilerlemeyiSifirla() {
        ilerleme = {
            dogru: 0,
            yanlis: 0,
            seri: 0,
            enIyiSeri: 0,
            cozulenIdler: []
        };
        ilerlemeKaydet(ilerleme);
        yeniSoruYukle();
    }

    sifirlaButonu.addEventListener('click', () => {
        if (confirm('Skor ve çözülen oyun geçmişi sıfırlansın mı?')) {
            ilerlemeyiSifirla();
        }
    });

    tekrarOynaButonu.addEventListener('click', ilerlemeyiSifirla);

    yeniSoruYukle();
}

function gunlukEmojiOku() {
    const varsayilan = {
        sonTarih: '',
        soruId: '',
        yanlisTahminler: [],
        durum: 'devam',
        gunlukSeri: 0,
        toplamKazanim: 0,
        sonKazanilanTarih: ''
    };

    try {
        const ham = localStorage.getItem(ANAHTAR_GUNLUK_EMOJI);
        if (!ham) return varsayilan;
        const veri = JSON.parse(ham);
        return {
            sonTarih: String(veri.sonTarih || ''),
            soruId: String(veri.soruId || ''),
            yanlisTahminler: Array.isArray(veri.yanlisTahminler) ? veri.yanlisTahminler : [],
            durum: ['devam', 'kazandi', 'kaybetti'].includes(veri.durum) ? veri.durum : 'devam',
            gunlukSeri: Number(veri.gunlukSeri) || 0,
            toplamKazanim: Number(veri.toplamKazanim) || 0,
            sonKazanilanTarih: String(veri.sonKazanilanTarih || '')
        };
    } catch {
        return varsayilan;
    }
}

function gunlukEmojiKaydet(durum) {
    localStorage.setItem(ANAHTAR_GUNLUK_EMOJI, JSON.stringify(durum));
}

function gunlukEmojiModunuBaslat(tumSorular, benzersizOyunAdlari) {
    const emojiSorulari = tumSorular.filter(
        (s) => Array.isArray(s.emojiler) && s.emojiler.length === 4
    );

    const tarihEtiket = document.getElementById('emoji-tarih-etiket');
    const seriEl = document.getElementById('emoji-gunluk-seri');
    const bilinenEl = document.getElementById('emoji-toplam-bilinen');

    const bosMesaj = document.getElementById('emoji-bos-mesaj');
    const oyunKarti = document.getElementById('emoji-oyun-karti');
    const modRozet = document.getElementById('emoji-mod-rozet');
    const kalanHakEl = document.getElementById('emoji-kalan-hak');
    const altAciklama = document.getElementById('emoji-alt-aciklama');

    const slotlar = [
        document.getElementById('emoji-slot-0'),
        document.getElementById('emoji-slot-1'),
        document.getElementById('emoji-slot-2'),
        document.getElementById('emoji-slot-3')
    ];

    const tahminFormu = document.getElementById('emoji-tahmin-formu');
    const tahminGirdi = document.getElementById('emoji-tahmin-girdi');
    const oneriListesi = document.getElementById('emoji-oneri-listesi');
    const tahminButonu = document.getElementById('emoji-tahmin-butonu');
    const pesEtButonu = document.getElementById('emoji-pes-et-butonu');

    const mesajAlani = document.getElementById('emoji-mesaj');
    const yanlisAlani = document.getElementById('emoji-yanlis-tahminler');
    const sonucKutusu = document.getElementById('emoji-sonuc-kutusu');
    const bonusOzet = document.getElementById('emoji-bonus-ozet');
    const geriSayimEl = document.getElementById('emoji-geri-sayim');
    const pratikButonu = document.getElementById('emoji-pratik-butonu');
    const gunlugeDonButonu = document.getElementById('emoji-gunluge-don-butonu');

    if (emojiSorulari.length === 0) {
        oyunKarti.classList.add('gizli');
        bosMesaj.classList.remove('gizli');
        return;
    }

    const bugunAnahtar = tarihAnahtariUret();
    const turkceTarih = new Date().toLocaleDateString('tr-TR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
    tarihEtiket.textContent = turkceTarih;

    const gununSorusu = emojiSorulari[tariheGoreIndeksSec(bugunAnahtar, emojiSorulari.length)];

    let gunlukKayit = gunlukEmojiOku();
    if (gunlukKayit.sonTarih !== bugunAnahtar || gunlukKayit.soruId !== gununSorusu.id) {
        gunlukKayit.sonTarih = bugunAnahtar;
        gunlukKayit.soruId = gununSorusu.id;
        gunlukKayit.yanlisTahminler = [];
        gunlukKayit.durum = 'devam';
        gunlukEmojiKaydet(gunlukKayit);
    }

    let pratikModuMu = false;
    let aktifSoru = gununSorusu;
    let aktifYanlislar = [...gunlukKayit.yanlisTahminler];
    let aktifDurum = gunlukKayit.durum;

    const tamamlama = otomatikTamamlamaBagla(
        tahminGirdi,
        oneriListesi,
        benzersizOyunAdlari,
        () => aktifDurum !== 'devam'
    );

    function istatistikCiz() {
        seriEl.textContent = gunlukKayit.gunlukSeri;
        bilinenEl.textContent = gunlukKayit.toplamKazanim;
        dinoTacGuncelle();
    }

    function mesajGoster(tip, metin) {
        mesajAlani.className = 'mesaj ' + tip;
        mesajAlani.textContent = metin;
        mesajAlani.classList.remove('gizli');
    }

    function yanlislariCiz() {
        if (aktifYanlislar.length === 0) {
            yanlisAlani.classList.add('gizli');
            yanlisAlani.innerHTML = '';
            return;
        }

        yanlisAlani.innerHTML = '';
        aktifYanlislar.forEach((tahmin) => {
            const etiket = document.createElement('span');
            etiket.className = 'yanlis-etiket';
            etiket.textContent = '✗ ' + tahmin;
            yanlisAlani.appendChild(etiket);
        });
        yanlisAlani.classList.remove('gizli');
    }

    function emojileriCiz() {
        const acikSayisi =
            aktifDurum === 'devam' ? Math.min(4, 1 + aktifYanlislar.length) : 4;

        slotlar.forEach((slot, indeks) => {
            if (indeks < acikSayisi) {
                slot.textContent = aktifSoru.emojiler[indeks];
                slot.className = 'emoji-kutu acik';
            } else {
                slot.textContent = '?';
                slot.className = 'emoji-kutu kilitli';
            }
        });

        if (aktifDurum !== 'devam') {
            altAciklama.textContent = `${aktifSoru.platform} · ${aktifSoru.cikis_yili} · ${aktifSoru.yapimci}`;
        } else {
            altAciklama.textContent = '';
        }
    }

    function ekraniGuncelle() {
        istatistikCiz();
        modRozet.classList.toggle('gizli', !pratikModuMu);

        const kalan = Math.max(0, MAKSIMUM_HAK - aktifYanlislar.length);
        canCubuguCiz(kalanHakEl, aktifDurum === 'kaybetti' ? 0 : kalan);

        emojileriCiz();
        yanlislariCiz();

        const bittiMi = aktifDurum !== 'devam';
        tahminGirdi.disabled = bittiMi;
        tahminButonu.disabled = bittiMi;
        pesEtButonu.disabled = bittiMi;
        pesEtButonu.classList.toggle('gizli', bittiMi);
        gunlugeDonButonu.classList.toggle('gizli', !pratikModuMu);

        if (bittiMi) {
            sonucKutusu.classList.remove('gizli');
            bonusOzet.textContent = `“${aktifSoru.kotu_ozet}”`;
            geriSayimEl.classList.toggle('gizli', pratikModuMu);

            if (aktifDurum === 'kazandi') {
                mesajGoster('basari', `🎉 Doğru! ${aktifSoru.oyun_adi}`);
            } else {
                mesajGoster('hata', `Cevap: ${aktifSoru.oyun_adi}`);
            }
        } else {
            sonucKutusu.classList.add('gizli');
            mesajAlani.classList.add('gizli');
        }
    }

    function turuBitir(kazandiMi, ozelMesaj) {
        aktifDurum = kazandiMi ? 'kazandi' : 'kaybetti';
        tamamlama.kapat();

        if (!pratikModuMu) {
            gunlukKayit.durum = aktifDurum;
            gunlukKayit.yanlisTahminler = [...aktifYanlislar];

            if (kazandiMi && gunlukKayit.sonKazanilanTarih !== bugunAnahtar) {
                gunlukKayit.toplamKazanim += 1;
                if (gunlukKayit.sonKazanilanTarih === dunTarihAnahtari()) {
                    gunlukKayit.gunlukSeri += 1;
                } else {
                    gunlukKayit.gunlukSeri = 1;
                }
                gunlukKayit.sonKazanilanTarih = bugunAnahtar;
            } else if (!kazandiMi) {
                gunlukKayit.gunlukSeri = 0;
            }

            gunlukEmojiKaydet(gunlukKayit);
        }

        if (kazandiMi) {
            sesCal('dogru');
            kartKutla(oyunKarti);
            kediTepkiVer('kazandi');
            dinoTepkiVer('süper!', 'kazandi');
        } else {
            sesCal('yanlis');
            kediTepkiVer('saskin');
            dinoTepkiVer(null, 'uzgun');
        }

        ekraniGuncelle();
        if (ozelMesaj) {
            mesajGoster(kazandiMi ? 'basari' : 'hata', ozelMesaj);
        }
    }

    tahminFormu.addEventListener('submit', (e) => {
        e.preventDefault();
        if (aktifDurum !== 'devam') return;

        const tahmin = tahminGirdi.value.trim();
        if (tahmin === '') {
            mesajGoster('bilgi', 'Bir oyun adı yaz veya önerilerden seç.');
            return;
        }

        if (aktifYanlislar.some((t) => metinNormallestir(t) === metinNormallestir(tahmin))) {
            mesajGoster('bilgi', 'Bu oyunu zaten denedin.');
            return;
        }

        if (metinNormallestir(tahmin) === metinNormallestir(aktifSoru.oyun_adi)) {
            turuBitir(true, `🎉 ${aktifYanlislar.length + 1}. denemede bildin — ${aktifSoru.oyun_adi}`);
            return;
        }

        aktifYanlislar.push(tahmin);
        tahminGirdi.value = '';
        tamamlama.kapat();

        if (!pratikModuMu) {
            gunlukKayit.yanlisTahminler = [...aktifYanlislar];
            gunlukEmojiKaydet(gunlukKayit);
        }

        const kalan = MAKSIMUM_HAK - aktifYanlislar.length;
        kartSalla(oyunKarti);

        if (kalan <= 0) {
            turuBitir(false, `Hakların doldu — Cevap: ${aktifSoru.oyun_adi}`);
        } else {
            sesCal('ipucu');
            kediTepkiVer('saskin');
            dinoTepkiVer(null, 'saskin');
            ekraniGuncelle();
            tahminGirdi.focus();
        }
    });

    pesEtButonu.addEventListener('click', () => {
        if (aktifDurum !== 'devam') return;
        turuBitir(false, `Cevap: ${aktifSoru.oyun_adi}`);
    });

    pratikButonu.addEventListener('click', () => {
        const adaylar = emojiSorulari.filter((s) => s.id !== aktifSoru.id);
        const havuz = adaylar.length > 0 ? adaylar : emojiSorulari;

        pratikModuMu = true;
        aktifSoru = havuz[Math.floor(Math.random() * havuz.length)];
        aktifYanlislar = [];
        aktifDurum = 'devam';
        tahminGirdi.value = '';
        oyunKarti.classList.remove('kutla', 'salla');
        sesCal('tik');
        tamamlama.kapat();
        ekraniGuncelle();
        tahminGirdi.focus();
    });

    gunlugeDonButonu.addEventListener('click', () => {
        pratikModuMu = false;
        aktifSoru = gununSorusu;
        aktifYanlislar = [...gunlukKayit.yanlisTahminler];
        aktifDurum = gunlukKayit.durum;
        tahminGirdi.value = '';
        oyunKarti.classList.remove('kutla', 'salla');
        sesCal('tik');
        tamamlama.kapat();
        ekraniGuncelle();
    });

    function geriSayimGuncelle() {
        const simdi = new Date();
        const yarin = new Date(simdi.getFullYear(), simdi.getMonth(), simdi.getDate() + 1, 0, 0, 0);
        const farkSaniye = Math.max(0, Math.floor((yarin - simdi) / 1000));

        const saat = String(Math.floor(farkSaniye / 3600)).padStart(2, '0');
        const dakika = String(Math.floor((farkSaniye % 3600) / 60)).padStart(2, '0');
        const saniye = String(farkSaniye % 60).padStart(2, '0');
        geriSayimEl.textContent = `Yeni bulmaca ${saat}:${dakika}:${saniye}`;
    }

    geriSayimGuncelle();
    setInterval(geriSayimGuncelle, 1000);

    ekraniGuncelle();
}