const translations = {
    id: {
        'nav-home': 'Beranda',
        'nav-profile': 'Profil',
        'nav-info': 'Informasi Publik',
        'nav-services': 'Standar Layanan',
        'nav-news': 'Berita',
        'nav-report': 'Laporan',
        'nav-gallery': 'Galeri',
        'nav-contact': 'Kontak',
        'hero-title': 'Selamat Datang di Portal PPID Pemerintah Kabupaten Semarang',
        'hero-hours': '🕒 Jam Pelayanan: Pukul 08:00 WIB s/d 16:00 WIB (Hari Senin s/d Jumat)',
        'hero-address': '📍 Jl. Diponegoro Nomor 14, Ungaran, Kabupaten Semarang, Jawa Tengah 50511',
        'hero-contact': '📞 Telp: (024) 123 4567 / Fax: (024) 123 4568',
        'hero-email': '✉️ Email: ppid@semarangkab.go.id',
        'form-public': 'Formulir Informasi Publik',
        'form-objection': 'Formulir Pengajuan Keberatan',
        'service-register': 'Daftar Informasi Publik Daerah',
        'service-status': 'Cek Status Permohonan Informasi Publik',
        'service-objection': 'Cek Status Pengajuan Keberatan Publik',
        'service-stats': 'Statistik Layanan Informasi Publik',
        'service-channel': 'Kanal Pengaduan Resmi',
        'footer-title': 'PPID Pemkab Semarang',
        'footer-address': 'JJl. Diponegoro Nomor 14, Ungaran, Kabupaten Semarang, Jawa Tengah 50511',
        'footer-contact': 'Telp: (024) 76901553',
        'footer-email': 'Email: ppid@semarangkab.go.id',
        'footer-visitors': 'Kunjungan Bulan Ini: 49,746',
        'footer-social': 'Media Sosial',
        'footer-copyright': '© 2025 Dinas Komunikasi, Informatika dan Statistik Kabupaten Semarang'
    },
    en: {
        'nav-home': 'Home',
        'nav-profile': 'Profile',
        'nav-info': 'Public Information',
        'nav-services': 'Service Standards',
        'nav-news': 'News',
        'nav-report': 'Reports',
        'nav-gallery': 'Gallery',
        'nav-contact': 'Contact',
        'hero-title': 'Welcome to the PPID Portal of Semarang Regency Government',
        'hero-hours': '🕒 Service Hours: 08:00 AM to 04:00 PM WIB (Monday to Friday)',
        'hero-address': '📍 St. Diponegoro Number 14, Semarang Regency, Central Java, 50511',
        'hero-contact': '📞 Phone: (024) 76901553',
        'hero-email': '✉️ Email: ppid@semarangkab.go.id',
        'form-public': 'Public Information Form',
        'form-objection': 'Objection Submission Form',
        'service-register': 'List of Regional Public Information',
        'service-status': 'Check Public Information Request Status',
        'service-objection': 'Check Objection Submission Status',
        'service-stats': 'Public Information Service Statistics',
        'service-channel': 'Official Complaint Channel',
        'footer-title': 'PPID Semarang Regency',
        'footer-address': ' St. Diponegoro Number 14, Semarang Regency, Central Java, 50511',
        'footer-contact': 'Phone: (024) 76901553',
        'footer-email': 'Email: ppid@semarangkab.go.id',
        'footer-visitors': 'This Month\'s Visitors: 49,746',
        'footer-social': 'Social Media',
        'footer-copyright': '© 2025 Department of Communication, Informatics, and Statistics of Semarang Regency'
    }
};

function changeLanguage(lang) {
    document.querySelectorAll('[data-lang-id]').forEach(element => {
        const langId = element.getAttribute('data-lang-id');
        element.textContent = translations[lang][langId];
    });

    document.querySelectorAll('.forms a, .services a, .footer-social a').forEach(element => {
        const langId = element.getAttribute('data-lang-id');
        if (langId) {
            element.setAttribute('aria-label', translations[lang][langId]);
        }
    });

    document.documentElement.lang = lang;
    localStorage.setItem('language', lang);
}

function toggleHighContrast() {
    document.body.classList.toggle('high-contrast');
}

function increaseTextSize() {
    document.body.style.fontSize = (parseFloat(getComputedStyle(document.body).fontSize) * 1.2) + 'px';
}

function decreaseTextSize() {
    document.body.style.fontSize = (parseFloat(getComputedStyle(document.body).fontSize) / 1.2) + 'px';
}

// Play-to-Speech Functionality
let speechSynthesis = window.speechSynthesis;
let utterance = null;
let isSpeechActive = localStorage.getItem('speechActive') === 'true';

function populateVoiceList() {
    const voices = speechSynthesis.getVoices();
    const voiceSelect = document.getElementById('speech-voice');
    if (voiceSelect) {
        voiceSelect.innerHTML = '<option value="">Pilih Suara</option>';
        voices.forEach(voice => {
            const option = document.createElement('option');
            option.value = voice.name;
            option.textContent = `${voice.name} (${voice.lang})`;
            voiceSelect.appendChild(option);
        });

        // Prioritize Indonesian voice (id-ID) for both Chrome and Firefox
        const indonesianVoice = voices.find(voice => voice.lang.startsWith('id') || voice.lang === 'id-ID');
        if (indonesianVoice) {
            voiceSelect.value = indonesianVoice.name;
        } else {
            // Fallback to the first available voice if no Indonesian voice is found
            voiceSelect.value = voices[0]?.name || '';
        }
    }
}

function startSpeech() {
    if (isSpeechActive && utterance && !speechSynthesis.paused) {
        speechSynthesis.cancel();
    }
    if (isSpeechActive) {
        const text = document.body.innerText;
        utterance = new SpeechSynthesisUtterance(text);
        const voiceSelect = document.getElementById('speech-voice');
        const selectedVoice = voiceSelect ? voiceSelect.value : null;
        const voices = speechSynthesis.getVoices();
        const voice = voices.find(v => v.name === selectedVoice) || voices[0];
        utterance.voice = voice;
        const speechRate = document.getElementById('speech-rate');
        utterance.rate = speechRate ? speechRate.value : 1;
        speechSynthesis.speak(utterance);
    }
}

function pauseSpeech() {
    if (isSpeechActive && speechSynthesis.speaking) {
        speechSynthesis.pause();
    }
}

function stopSpeech() {
    if (isSpeechActive) {
        speechSynthesis.cancel();
    }
}

function changeVoice() {
    if (isSpeechActive && utterance) {
        const voiceSelect = document.getElementById('speech-voice');
        const selectedVoice = voiceSelect ? voiceSelect.value : null;
        const voices = speechSynthesis.getVoices();
        utterance.voice = voices.find(v => v.name === selectedVoice) || voices[0];
        if (speechSynthesis.paused) {
            speechSynthesis.resume();
        }
    }
}

function changeRate() {
    const speechRate = document.getElementById('speech-rate');
    const rate = speechRate ? speechRate.value : 1;
    const rateValue = document.getElementById('rate-value');
    if (rateValue) {
        rateValue.textContent = rate;
    }
    if (isSpeechActive && utterance) {
        utterance.rate = rate;
        if (speechSynthesis.paused) {
            speechSynthesis.resume();
        }
    }
}

function speakOnHover(element) {
    if (isSpeechActive && utterance && speechSynthesis.speaking) {
        speechSynthesis.cancel();
    }
    if (isSpeechActive) {
        const text = element.textContent.trim();
        if (text && !element.querySelector('img') && !element.hasAttribute('aria-hidden')) {
            utterance = new SpeechSynthesisUtterance(text);
            const voiceSelect = document.getElementById('speech-voice');
            const selectedVoice = voiceSelect ? voiceSelect.value : null;
            const voices = speechSynthesis.getVoices();
            const voice = voices.find(v => v.name === selectedVoice) || voices[0];
            utterance.voice = voice;
            const speechRate = document.getElementById('speech-rate');
            utterance.rate = speechRate ? speechRate.value : 1;
            speechSynthesis.speak(utterance);
        }
    }
}

function activateSpeech(active) {
    isSpeechActive = active;
    localStorage.setItem('speechActive', active);
    const popup = document.getElementById('speech-popup');
    if (popup) {
        popup.style.display = 'none';
    }
    if (active) {
        startSpeech();
        const speechToggle = document.getElementById('speech-toggle');
        const speechControls = document.getElementById('speech-controls');
        if (speechToggle && speechControls) {
            speechToggle.setAttribute('aria-expanded', 'true');
            speechControls.style.display = 'block';
        }
        const textElements = document.querySelectorAll('p, a, [data-lang-id], h1, h2, h3, h4, h5, h6, span, div');
        textElements.forEach(element => {
            if (element.textContent.trim() && !element.querySelector('img') && !element.hasAttribute('aria-hidden')) {
                element.addEventListener('mouseenter', () => speakOnHover(element));
                element.addEventListener('mouseleave', () => {
                    if (utterance && speechSynthesis.speaking) {
                        speechSynthesis.cancel();
                    }
                });
                element.addEventListener('focus', () => speakOnHover(element));
                element.addEventListener('blur', () => {
                    if (utterance && speechSynthesis.speaking) {
                        speechSynthesis.cancel();
                    }
                });
            }
        });
    } else {
        if (utterance && speechSynthesis.speaking) {
            speechSynthesis.cancel();
        }
    }
}
// toogle button nav
// document.getElementById("menu-toggle").addEventListener("click", function () {
//     const menu = document.getElementById("main-menu");
//     menu.classList.toggle("active");
// });

// Untuk submenu klik di mobile
document.querySelectorAll("nav ul li > a").forEach(link => {
    link.addEventListener("click", function (e) {
        const submenu = this.nextElementSibling;
        if (submenu && submenu.tagName === "UL" && window.innerWidth <= 768) {
            e.preventDefault();
            submenu.style.display = submenu.style.display === "block" ? "none" : "block";
        }
    });
});

// Initialize everything in a single DOMContentLoaded event listener
document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('language') || 'id';
    changeLanguage(savedLang);

    document.querySelectorAll('a, button').forEach(element => {
        element.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                element.click();
            }
        });
    });

    const accessibilityToggle = document.getElementById('accessibility-toggle');
    const accessibilityOptions = document.getElementById('accessibility-options');
    if (accessibilityToggle && accessibilityOptions) {
        accessibilityToggle.addEventListener('click', () => {
            const isExpanded = accessibilityToggle.getAttribute('aria-expanded') === 'true';
            accessibilityToggle.setAttribute('aria-expanded', !isExpanded);
            accessibilityOptions.style.display = isExpanded ? 'none' : 'block';
        });
    }

    const speechToggle = document.getElementById('speech-toggle');
    const speechControls = document.getElementById('speech-controls');
    if (speechToggle && speechControls) {
        speechToggle.addEventListener('click', () => {
            const isExpanded = speechToggle.getAttribute('aria-expanded') === 'true';
            speechToggle.setAttribute('aria-expanded', !isExpanded);
            speechControls.style.display = isExpanded ? 'none' : 'block';
        });
    }

    speechSynthesis.onvoiceschanged = populateVoiceList;
    populateVoiceList();

    // Show popup if not previously set
    const speechActive = localStorage.getItem('speechActive');
    console.log('speechActive:', speechActive); // Debugging
    const popup = document.getElementById('speech-popup');
    if (popup && speechActive === null) { // Show popup only if speechActive is not set
        popup.style.display = 'flex';
    } else if (isSpeechActive) {
        startSpeech();
        if (speechToggle && speechControls) {
            speechToggle.setAttribute('aria-expanded', 'false'); // Default not expanded
            speechControls.style.display = 'none'; // Ensure controls are hidden by default
        }
        const textElements = document.querySelectorAll('p, a, [data-lang-id], h1, h2, h3, h4, h5, h6, span, div');
        textElements.forEach(element => {
            if (element.textContent.trim() && !element.querySelector('img') && !element.hasAttribute('aria-hidden')) {
                element.addEventListener('mouseenter', () => speakOnHover(element));
                element.addEventListener('mouseleave', () => {
                    if (utterance && speechSynthesis.speaking) {
                        speechSynthesis.cancel();
                    }
                });
                element.addEventListener('focus', () => speakOnHover(element));
                element.addEventListener('blur', () => {
                    if (utterance && speechSynthesis.speaking) {
                        speechSynthesis.cancel();
                    }
                });
            }
        });
    }

    // Slider Functionality
    let slideIndex = 0;
    const slidesContainer = document.querySelector('.slides');
    const totalSlides = document.querySelectorAll('.slide').length;

    function showSlide(index) {
        if (index >= totalSlides) slideIndex = 0;
        if (index < 0) slideIndex = totalSlides - 1;
        const offset = -(slideIndex * (100 / totalSlides)); // Adjust offset based on number of slides
        slidesContainer.style.transform = `translateX(${offset}%)`;
        const dots = document.querySelectorAll('.dot');
        dots.forEach(dot => dot.classList.remove('active'));
        dots[slideIndex].classList.add('active');
        // console.log(`Showing slide ${slideIndex + 1}`); // Debug log
    }

    function nextSlide() {
        slideIndex++;
        showSlide(slideIndex);
    }

    function prevSlide() {
        slideIndex--;
        showSlide(slideIndex);
    }

    function autoSlide() {
        slideIndex++;
        showSlide(slideIndex);
        setTimeout(autoSlide, 5000); // Change slide every 5 seconds
    }


   // Initialize slider
   const slides = document.querySelectorAll('.slide');
   const dotsContainer = document.querySelector('.slider-dots');
   slides.forEach((_, index) => {
       const dot = document.createElement('div');
       dot.classList.add('dot');
       dot.addEventListener('click', () => {
           slideIndex = index;
           showSlide(slideIndex);
       });
       dotsContainer.appendChild(dot);
   });
   showSlide(slideIndex);
   setTimeout(autoSlide, 5000); // Start auto sliding
});