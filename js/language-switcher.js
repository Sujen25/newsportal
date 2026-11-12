// Language Switcher with Dynamic Translation
class LanguageSwitcher {
    constructor() {
        this.currentLang = this.getCurrentLanguage();
        this.translationCache = new Map();
        this.init();
    }

    getCurrentLanguage() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('lang') || sessionStorage.getItem('language') || 'en';
    }

    init() {
        this.applyLanguage(this.currentLang);
        this.attachLanguageButtons();
    }

    attachLanguageButtons() {
        const langButtons = document.querySelectorAll('.lang-btn');
        langButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const targetLang = btn.getAttribute('data-lang');
                if (targetLang && targetLang !== this.currentLang) {
                    this.switchLanguage(targetLang);
                }
            });
        });
    }

    async switchLanguage(targetLang) {
        this.showLoadingIndicator();
        this.currentLang = targetLang;
        sessionStorage.setItem('language', targetLang);
        
        // Update URL without reload
        const url = new URL(window.location);
        url.searchParams.set('lang', targetLang);
        window.history.pushState({}, '', url);
        
        // Translate header and articles
        this.translateHeader(targetLang);
        await this.translateArticles(targetLang);
        
        this.applyLanguage(targetLang);
        this.updateActiveButton(targetLang);
        this.hideLoadingIndicator();
    }

    translateHeader(targetLang) {
        // Translate navigation links only (not category page header)
        document.querySelectorAll('[data-translate], .nav-category').forEach(el => {
            const translation = el.getAttribute('data-' + targetLang);
            if (translation && translation.trim()) {
                el.textContent = translation;
            }
        });
        
        // Translate category page header separately if it exists
        const categoryHeader = document.querySelector('.category-header h1');
        if (categoryHeader) {
            const translation = categoryHeader.getAttribute('data-' + targetLang);
            if (translation && translation.trim()) {
                categoryHeader.textContent = translation;
            }
        }
    }

    async translateArticles(targetLang) {
        const articles = document.querySelectorAll('.article-card');
        console.log(`Translating ${articles.length} articles to ${targetLang}`);
        
        for (const article of articles) {
            const titleEl = article.querySelector('.article-title');
            const excerptEl = article.querySelector('.article-excerpt');
            const categoryEl = article.querySelector('.article-category');
            
            if (titleEl) {
                const dbContent = titleEl.getAttribute('data-original-' + targetLang);
                const enContent = titleEl.getAttribute('data-original-en');
                
                if (targetLang === 'en') {
                    titleEl.textContent = enContent;
                } else if (dbContent && dbContent.trim()) {
                    console.log('Using DB Nepali title:', dbContent);
                    titleEl.textContent = dbContent;
                } else {
                    console.log('Translating title:', enContent);
                    const translated = await this.translateText(enContent, 'en', targetLang);
                    console.log('Translated title:', translated);
                    titleEl.textContent = translated;
                }
            }
            
            if (excerptEl) {
                const dbContent = excerptEl.getAttribute('data-original-' + targetLang);
                const enContent = excerptEl.getAttribute('data-original-en');
                
                if (targetLang === 'en') {
                    excerptEl.textContent = enContent;
                } else if (dbContent && dbContent.trim()) {
                    excerptEl.textContent = dbContent;
                } else {
                    const translated = await this.translateText(enContent, 'en', targetLang);
                    excerptEl.textContent = translated;
                }
            }
            
            if (categoryEl) {
                const dbContent = categoryEl.getAttribute('data-original-' + targetLang);
                const enContent = categoryEl.getAttribute('data-original-en');
                
                if (targetLang === 'en') {
                    categoryEl.textContent = enContent;
                } else if (dbContent && dbContent.trim()) {
                    categoryEl.textContent = dbContent;
                } else {
                    const translated = await this.translateText(enContent, 'en', targetLang);
                    categoryEl.textContent = translated;
                }
            }
        }
    }

    async translateText(text, sourceLang, targetLang) {
        if (!text || !text.trim()) return text;
        
        const cacheKey = `${text}_${sourceLang}_${targetLang}`;
        
        if (this.translationCache.has(cacheKey)) {
            console.log('Using cached translation');
            return this.translationCache.get(cacheKey);
        }
        
        try {
            console.log('Calling API for translation:', text.substring(0, 50));
            const response = await fetch('translate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    text: text,
                    source: sourceLang,
                    target: targetLang === 'np' ? 'ne' : targetLang
                })
            });
            
            if (!response.ok) {
                console.error('API response not OK:', response.status);
                return text;
            }
            
            const data = await response.json();
            console.log('API response:', data);
            
            const translated = data.translated || text;
            this.translationCache.set(cacheKey, translated);
            return translated;
        } catch (error) {
            console.error('Translation error:', error);
            return text;
        }
    }

    applyLanguage(lang) {
        document.documentElement.setAttribute('lang', lang === 'np' ? 'ne' : 'en');
        document.body.classList.toggle('nepali-lang', lang === 'np');
        document.documentElement.setAttribute('dir', 'ltr');
    }

    updateActiveButton(lang) {
        document.querySelectorAll('.lang-btn').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-lang') === lang);
        });
    }

    showLoadingIndicator() {
        const indicator = document.createElement('div');
        indicator.id = 'translation-loading';
        indicator.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.8);color:#fff;padding:20px 40px;border-radius:8px;z-index:9999;font-family:Poppins,sans-serif;';
        indicator.textContent = 'Translating...';
        document.body.appendChild(indicator);
    }

    hideLoadingIndicator() {
        const indicator = document.getElementById('translation-loading');
        if (indicator) indicator.remove();
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new LanguageSwitcher();
});

// Add CSS for Nepali language support
const nepaliCSS = `
.nepali-lang {
    font-family: 'Poppins', 'Noto Sans Devanagari', sans-serif;
}

.nepali-lang .article-title,
.nepali-lang .article-content,
.nepali-lang .nav-menu a {
    line-height: 1.6;
}

.nepali-lang .lang-btn.active {
    font-weight: 700;
}
`;

// Inject CSS
const styleSheet = document.createElement('style');
styleSheet.textContent = nepaliCSS;
document.head.appendChild(styleSheet);