// Tema değiştirme özelliği kaldırıldı - Sabit koyu tema

// Tüm JavaScript kodu DOM yüklendikten sonra çalışacak
document.addEventListener('DOMContentLoaded', () => {
    // Terminal Functionality
    class Terminal {
        constructor() {
            this.input = document.getElementById('terminal-input');
            this.output = document.getElementById('terminal-output');
            this.commandHistory = [];
            this.historyIndex = -1;
            this.mainTerminal = document.getElementById('main-terminal');
            
            if (this.input && this.output) {
                this.init();
            }
        }
    
        init() {
            if (this.input) {
                this.input.addEventListener('keydown', (e) => this.handleKeyDown(e));
                this.input.focus();
            }
            
            // Terminal başlangıç animasyonu
            this.typeWelcome();
            
            // Terminal butonları için event listener'lar
            this.initTerminalButtons();
            
            // Ana terminal penceresi için sürükleme özelliği
            this.initMainTerminal();
            
            // Linux taskbar başlatma
            this.initLinuxTaskbar();
            
            // Auto-focus on click
            this.terminalBody = document.querySelector('.terminal-window-body');
            if (this.terminalBody) {
                this.terminalBody.addEventListener('click', () => {
                    this.input.focus();
                });
            }
            
            // Event delegation for terminal links and buttons
            const self = this;
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('terminal-link')) {
                    e.preventDefault();
                    const sectionType = e.target.getAttribute('data-section');
                    if (sectionType) {
                        self.showSection(sectionType);
                    }
                } else if (e.target.classList.contains('terminal-show-btn')) {
                    e.preventDefault();
                    // onclick attribute'undan section type'ı al
                    const onclickAttr = e.target.getAttribute('onclick');
                    if (onclickAttr) {
                        const match = onclickAttr.match(/terminal\.showSection\('([^']+)'\)/);
                        if (match) {
                            const sectionType = match[1];
                            self.showSection(sectionType);
                        }
                    }
                    // data-section attribute'undan section type'ı al
                    const dataSection = e.target.getAttribute('data-section');
                    if (dataSection) {
                        self.showSection(dataSection);
                    }
                } else if (e.target.classList.contains('terminal-line') && e.target.hasAttribute('data-section')) {
                    e.preventDefault();
                    const sectionType = e.target.getAttribute('data-section');
                    self.showSection(sectionType);
                } else if (e.target.classList.contains('terminal-window-close')) {
                    e.preventDefault();
                    self.closeSection();
                }
            });
            
        }
        
        initTerminalButtons() {
            const closeBtn = document.querySelector('.terminal-button.close');
            const minimizeBtn = document.querySelector('.terminal-button.minimize');
            const maximizeBtn = document.querySelector('.terminal-button.maximize');
            
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    document.querySelector('.terminal-section').style.display = 'none';
                });
            }
            
            if (minimizeBtn) {
                minimizeBtn.addEventListener('click', () => {
                    const terminalBody = document.querySelector('.terminal-body');
                    if (terminalBody) {
                        terminalBody.style.display = terminalBody.style.display === 'none' ? 'block' : 'none';
        }
    });
}

            if (maximizeBtn) {
                maximizeBtn.addEventListener('click', () => {
                    const terminalSection = document.querySelector('.terminal-section');
                    if (terminalSection) {
                        terminalSection.classList.toggle('maximized');
                    }
                });
            }
        }
        
        typeWelcome() {
            const welcomeText = "Hoş geldiniz! Terminal komutlarını kullanarak siteyi keşfedin.";
            const welcomeElement = document.querySelector('.terminal-welcome');
            if (welcomeElement) {
                welcomeElement.textContent = '';
                let i = 0;
                const typeInterval = setInterval(() => {
                    if (i < welcomeText.length) {
                        welcomeElement.textContent += welcomeText.charAt(i);
                        i++;
                    } else {
                        clearInterval(typeInterval);
                    }
                }, 20); // Hızlandırıldı: 50ms → 20ms
            }
        }
        
        handleKeyDown(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const command = this.input.value.trim();
                this.executeCommand(command);
                this.input.value = '';
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                this.navigateHistory(-1);
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.navigateHistory(1);
            } else if (e.key === 'Tab') {
                e.preventDefault();
                this.autoComplete();
            } else if (e.ctrlKey && e.key === 'l') {
            e.preventDefault();
                this.clearTerminal();
            }
        }
        
        autoComplete() {
            const commands = ['yardım', 'hakkımda', 'projeler', 'iletişim', 'blog', 'temizle', 'geçmiş', 'versiyon', 'kimim', 'tarih', 'pwd', 'ls'];
            const input = this.input.value.toLowerCase();
            const matches = commands.filter(cmd => cmd.startsWith(input));
            
            if (matches.length === 1) {
                this.input.value = matches[0];
            } else if (matches.length > 1) {
                this.addLine(`Kullanılabilir komutlar: ${matches.join(', ')}`);
            }
        }
        
        navigateHistory(direction) {
            if (this.commandHistory.length === 0) return;
            
            this.historyIndex += direction;
            
            if (this.historyIndex < 0) {
                this.historyIndex = 0;
            } else if (this.historyIndex >= this.commandHistory.length) {
                this.historyIndex = this.commandHistory.length - 1;
            }
            
            this.input.value = this.commandHistory[this.historyIndex] || '';
        }
        
        async executeCommand(command) {
            if (!command) return;
            
            // Komutu geçmişe ekle
            this.commandHistory.push(command);
            this.historyIndex = this.commandHistory.length;
            
            // Komutu terminalde göster
            this.addLine(`<span class="terminal-prompt">visitor@portfolio:~$&nbsp;</span>${command}`);
            
            // Yükleme göstergesi
            const loadingLine = this.addLine('<span class="terminal-loading">Komut işleniyor...</span>');
            
            try {
                // API'den komut çıktısını al
                const response = await fetch('api/terminal.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ command: command })
                });
                
                if (response.ok) {
                    const data = await response.json();
                    loadingLine.remove();
                    
                    // Özel durum: clear komutu
                    if (data.action === 'clear') {
                        this.clearTerminal();
                    } else {
                        this.addLine(data.output);
                    }
                } else {
                    loadingLine.remove();
                    // Fallback olarak yerel komutları dene
                    const localOutput = this.getLocalCommand(command);
                    this.addLine(localOutput);
                }
            } catch (error) {
                loadingLine.remove();
                // Fallback olarak yerel komutları dene
                const localOutput = this.getLocalCommand(command);
                this.addLine(localOutput);
            }
            
            this.scrollToBottom();
        }
        
        async processCommand(command) {
            try {
                const response = await fetch('api/terminal.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ command: command })
                });
                
                if (response.ok) {
                    const data = await response.json();
                    return data.output;
                } else {
                    return this.getLocalCommand(command);
                }
            } catch (error) {
                return this.getLocalCommand(command);
            }
        }
        
        getLocalCommand(cmd) {
            const command = cmd.toLowerCase().trim();
            
            switch (command) {
                case 'help':
                case 'yardım':
                    return this.getHelpText();
                case 'about':
                case 'hakkımda':
                    return this.getAboutText();
                case 'projects':
                case 'projeler':
                    return this.getProjectsText();
                case 'contact':
                case 'iletişim':
                    return this.getContactText();
                case 'blog':
                    return this.getBlogText();
                case 'clear':
                case 'temizle':
                    this.clearTerminal();
                    return '';
                case 'history':
                case 'geçmiş':
                    return this.getHistoryText();
                case 'version':
                case 'versiyon':
                    return this.getVersionText();
                case 'whoami':
                case 'kimim':
                    return 'visitor';
                case 'date':
                case 'tarih':
                    return new Date().toLocaleString('tr-TR');
                case 'pwd':
                    return '/home/visitor/portfolio';
                case 'ls':
                    return 'index.php  config/  database/  src/  uploads/  admin/';
                default:
                    return `Komut bulunamadı: ${command}. Komut listesi için 'yardım' yazın.`;
            }
        }
        
        getHelpText() {
            return `
<span class="terminal-strong">Kullanılabilir Komutlar:</span>

<span class="terminal-strong">yardım</span>     - Bu yardım mesajını gösterir
<span class="terminal-strong">hakkımda</span>   - Hakkımda bilgilerini gösterir
<span class="terminal-strong">projeler</span>   - Projelerimi listeler
<span class="terminal-strong">iletişim</span>   - İletişim bilgilerimi gösterir
<span class="terminal-strong">blog</span>      - Blog yazılarımı listeler
<span class="terminal-strong">temizle</span>   - Terminali temizler
<span class="terminal-strong">geçmiş</span>    - Komut geçmişini gösterir
<span class="terminal-strong">versiyon</span>  - Terminal versiyonunu gösterir
<span class="terminal-strong">kimim</span>     - Kullanıcı adını gösterir
<span class="terminal-strong">tarih</span>     - Güncel tarihi gösterir
<span class="terminal-strong">pwd</span>       - Mevcut dizini gösterir
<span class="terminal-strong">ls</span>        - Dosyaları listeler

<span class="terminal-strong">Kısayollar:</span>
- <span class="terminal-strong">↑/↓</span> - Komut geçmişinde gezin
- <span class="terminal-strong">Tab</span> - Komut tamamlama
- <span class="terminal-strong">Ctrl+L</span> - Terminali temizle
            `;
        }
        
        getAboutText() {
            return `
<span class="terminal-strong">Hakkımda</span>

Merhaba! Ben Lütfi Seyrek, full-stack web geliştiriciyim.

<span class="terminal-strong">Yeteneklerim:</span>
• Frontend: HTML, CSS, JavaScript, React, Vue.js
• Backend: PHP, Node.js, Python
• Veritabanı: MySQL, MongoDB, PostgreSQL
• Araçlar: Git, Docker, AWS

<span class="terminal-strong">Deneyim:</span>
5+ yıllık web geliştirme deneyimi ile modern teknolojiler kullanarak
kullanıcı odaklı çözümler geliştiriyorum.

<span class="terminal-strong">İletişim:</span>
E-posta: lutfi@example.com
LinkedIn: linkedin.com/in/lutfi-seyrek
GitHub: github.com/lutfi-seyrek
            `;
        }
        
        getProjectsText() {
            return `
<span class="terminal-strong">Projelerim</span>

<div class="terminal-line" data-section="project-1" style="cursor: pointer; color: #00ff00;">[1] E-Ticaret Platformu - React, Node.js, MongoDB, Redux</div>
<div class="terminal-line" data-section="project-2" style="cursor: pointer; color: #00ff00;">[2] Task Yönetim Uygulaması - Vue.js, Firebase, Tailwind CSS</div>
<div class="terminal-line" data-section="project-3" style="cursor: pointer; color: #00ff00;">[3] Blog CMS - Next.js, GraphQL, PostgreSQL</div>
<div class="terminal-line" data-section="project-4" style="cursor: pointer; color: #00ff00;">[4] Terminal Portfolio - PHP, JavaScript, CSS, MySQL</div>

<span class="terminal-link" data-section="projects">Projeleri Göster</span>
            `;
        }
        
        getContactText() {
            return `
<span class="terminal-strong">İletişim Bilgileri</span>

<div class="terminal-line" data-section="contact-email" style="cursor: pointer; color: #00ff00;">E-posta: lutfi@example.com</div>
<div class="terminal-line" data-section="contact-phone" style="cursor: pointer; color: #00ff00;">Telefon: +90 555 123 45 67</div>
<div class="terminal-line" data-section="contact-linkedin" style="cursor: pointer; color: #00ff00;">LinkedIn: linkedin.com/in/lutfi-seyrek</div>
<div class="terminal-line" data-section="contact-github" style="cursor: pointer; color: #00ff00;">GitHub: github.com/lutfi-seyrek</div>
<div class="terminal-line" data-section="contact-location" style="cursor: pointer; color: #00ff00;">Adres: İstanbul, Türkiye</div>

<span class="terminal-link" data-section="contact">İletişim Bölümünü Göster</span>
            `;
        }
        
        getBlogText() {
            return `
<span class="terminal-strong">Blog Yazılarım</span>

<div class="terminal-line" data-section="blog-1" style="cursor: pointer; color: #00ff00;">[1] Web Geliştirmede Modern Yaklaşımlar</div>
<div class="terminal-line" data-section="blog-2" style="cursor: pointer; color: #00ff00;">[2] React Hooks ile State Yönetimi</div>
<div class="terminal-line" data-section="blog-3" style="cursor: pointer; color: #00ff00;">[3] PHP 8.0'ın Yeni Özellikleri</div>
<div class="terminal-line" data-section="blog-4" style="cursor: pointer; color: #00ff00;">[4] CSS Grid vs Flexbox</div>

<span class="terminal-link" data-section="blog">Blog Yazılarını Göster</span>
            `;
        }
        
        getHistoryText() {
            if (this.commandHistory.length === 0) {
                return 'Komut geçmişi boş.';
            }
            
            return this.commandHistory.map((cmd, index) => `${index + 1}  ${cmd}`).join('\n');
        }
        
        getVersionText() {
            return `
Terminal Portfolio v1.0.0
Node.js: v18.0.0
PHP: v8.0.0
MySQL: v8.0.0
            `;
        }
        
        addLine(content) {
            const line = document.createElement('div');
            line.className = 'terminal-line';
            line.innerHTML = content;
            this.output.appendChild(line);
            return line;
        }
        
        clearTerminal() {
            this.output.innerHTML = '';
            // Sadece temel mesajları göster, tekrarlamadan
            this.addLine('Terminal temizlendi.');
            this.addLine('Komut listesi için "yardım" yazın.');
        }
        
        scrollToBottom() {
            this.output.scrollTop = this.output.scrollHeight;
        }
        
        
        showSection(sectionType) {
            // Önce mevcut dinamik bölümleri gizle
            this.hideAllSections();
            
            // Yeni bölümü yükle
            this.loadSection(sectionType);
        }
        
        hideAllSections() {
            const existingSection = document.querySelector('.dynamic-section');
            if (existingSection) {
                existingSection.remove();
            }
        }
        
        loadSection(sectionType) {
            const sectionContent = this.getSectionContent(sectionType);
            
            // Terminal penceresi oluştur
            const section = document.createElement('div');
            section.className = 'dynamic-section active';
            
            // Terminal penceresi HTML yapısı
            const windowTitle = this.getWindowTitle(sectionType);
            const windowIcon = this.getWindowIcon(sectionType);
            const windowPath = this.getWindowPath(sectionType);
            
            section.innerHTML = `
                <div class="terminal-window-header">
                    <div class="terminal-window-title">
                        <span class="window-icon">${windowIcon}</span>
                        ${windowTitle}
                    </div>
                    <button class="terminal-window-close" onclick="terminal.closeSection()">×</button>
        </div>
                <div class="window-nav-bar">
                    <div class="window-nav-buttons">
                        <button class="nav-btn" disabled>◀</button>
                        <button class="nav-btn" disabled>▶</button>
                        <button class="nav-btn">↻</button>
            </div>
                    <div class="window-path">
                        <span class="window-icon">${windowIcon}</span>
                        ${windowPath}
            </div>
        </div>
                <div class="terminal-window-body">
                    ${sectionContent}
        </div>
    `;

            // Floating container'a ekle (DOM'u etkilemez)
            this.addToFloatingContainer(section);
            
            // Sürükleme özelliği ekle
            this.makeDraggable(section);
            
            // Type-in efekti
            this.typeInSection(section);
        }
        
        getWindowTitle(sectionType) {
            const titles = {
                'projects': 'Projelerim',
                'contact': 'İletişim',
                'blog': 'Blog Yazılarım',
                'about': 'Hakkımda',
                'project-1': 'E-Ticaret Platformu',
                'project-2': 'Task Yönetim Uygulaması',
                'project-3': 'Blog CMS',
                'project-4': 'Terminal Portfolio',
                'contact-email': 'E-posta',
                'contact-phone': 'Telefon',
                'contact-linkedin': 'LinkedIn',
                'contact-github': 'GitHub',
                'contact-location': 'Konum',
                'blog-1': 'Web Geliştirmede Modern Yaklaşımlar',
                'blog-2': 'React Hooks ile State Yönetimi',
                'blog-3': 'PHP 8.0\'ın Yeni Özellikleri',
                'blog-4': 'CSS Grid vs Flexbox'
            };
            return titles[sectionType] || 'Dosya Gezgini';
        }
        
        getWindowIcon(sectionType) {
            const icons = {
                'projects': '📁',
                'contact': '📞',
                'blog': '📝',
                'about': '👤',
                'project-1': '🛒',
                'project-2': '📋',
                'project-3': '📰',
                'project-4': '💻'
            };
            return icons[sectionType] || '📂';
        }
        
        getWindowPath(sectionType) {
            const paths = {
                'projects': '<span class="path-segment">Bilgisayarım</span><span class="path-separator">›</span><span class="path-segment">Belgelerim</span><span class="path-separator">›</span><span class="path-segment">Projeler</span>',
                'contact': '<span class="path-segment">Bilgisayarım</span><span class="path-separator">›</span><span class="path-segment">Kişiler</span><span class="path-separator">›</span><span class="path-segment">İletişim</span>',
                'blog': '<span class="path-segment">Bilgisayarım</span><span class="path-separator">›</span><span class="path-segment">Belgelerim</span><span class="path-separator">›</span><span class="path-segment">Blog</span>',
                'about': '<span class="path-segment">Bilgisayarım</span><span class="path-separator">›</span><span class="path-segment">Kullanıcılar</span><span class="path-separator">›</span><span class="path-segment">Hakkımda</span>'
            };
            return paths[sectionType] || '<span class="path-segment">Bilgisayarım</span>';
        }
        
        makeDraggable(element) {
            let isDragging = false;
            let startX, startY, startLeft, startTop;
            
            const header = element.querySelector('.terminal-window-header');
            
            // Performance optimizations
            element.style.willChange = 'transform';
            element.style.transform = 'translate3d(0, 0, 0)';
            
            const dragStart = (e) => {
                if (e.target === header || header.contains(e.target)) {
                    isDragging = true;
                    startX = e.clientX;
                    startY = e.clientY;
                    
                    const rect = element.getBoundingClientRect();
                    startLeft = rect.left;
                    startTop = rect.top;
                    
                    header.style.cursor = 'grabbing';
                    e.preventDefault();
                }
            };
            
            const drag = (e) => {
                if (!isDragging) return;
                
        e.preventDefault();

                const deltaX = e.clientX - startX;
                const deltaY = e.clientY - startY;
                
                const newLeft = startLeft + deltaX;
                const newTop = startTop + deltaY;
                
                // Viewport sınırları içinde tut
                const maxX = window.innerWidth - element.offsetWidth;
                const maxY = window.innerHeight - element.offsetHeight;
                
                const clampedX = Math.max(0, Math.min(newLeft, maxX));
                const clampedY = Math.max(0, Math.min(newTop, maxY));
                
                element.style.left = clampedX + 'px';
                element.style.top = clampedY + 'px';
                element.style.transform = 'none';
            };
            
            const dragEnd = (e) => {
                if (isDragging) {
                    isDragging = false;
                    header.style.cursor = 'grab';
                }
            };
            
            // Event listeners with passive: false for better performance
            header.addEventListener('mousedown', dragStart, { passive: false });
            document.addEventListener('mousemove', drag, { passive: false });
            document.addEventListener('mouseup', dragEnd, { passive: false });
            
            // Touch support for mobile
            header.addEventListener('touchstart', (e) => {
                const touch = e.touches[0];
                dragStart({
                    clientX: touch.clientX,
                    clientY: touch.clientY,
                    target: e.target,
                    preventDefault: () => e.preventDefault()
                });
            }, { passive: false });
            
            document.addEventListener('touchmove', (e) => {
                const touch = e.touches[0];
                drag({
                    clientX: touch.clientX,
                    clientY: touch.clientY,
                    preventDefault: () => e.preventDefault()
                });
            }, { passive: false });
            
            document.addEventListener('touchend', dragEnd, { passive: false });
        }
        
        typeInSection(section) {
            // Type-in efekti kaldırıldı, direkt göster
            section.style.opacity = '1';
        }
        
        getSectionContent(sectionType) {
            switch (sectionType) {
                case 'projects':
                    return this.getProjectsSectionContent();
                case 'contact':
                    return this.getContactSectionContent();
                case 'blog':
                    return this.getBlogSectionContent();
                case 'about':
                    return this.getAboutSectionContent();
                case 'project-1':
                    return this.getProjectDetailContent('E-Ticaret Platformu', 'React, Node.js, MongoDB, Redux', 'Modern e-ticaret platformu', 'Tamamlandı');
                case 'project-2':
                    return this.getProjectDetailContent('Task Yönetim Uygulaması', 'Vue.js, Firebase, Tailwind CSS', 'Görev yönetim sistemi', 'Tamamlandı');
                case 'project-3':
                    return this.getProjectDetailContent('Blog CMS', 'Next.js, GraphQL, PostgreSQL', 'Blog yönetim sistemi', 'Tamamlandı');
                case 'project-4':
                    return this.getProjectDetailContent('Terminal Portfolio', 'PHP, JavaScript, CSS, MySQL', 'Interaktif portfolio sitesi', 'Geliştiriliyor');
                case 'contact-email':
                    return this.getContactDetailContent('E-posta', 'lutfi@example.com', 'İletişim için e-posta gönderebilirsiniz');
                case 'contact-phone':
                    return this.getContactDetailContent('Telefon', '+90 555 123 45 67', 'Acil durumlar için telefon numarası');
                case 'contact-linkedin':
                    return this.getContactDetailContent('LinkedIn', 'linkedin.com/in/lutfi-seyrek', 'Profesyonel ağ bağlantısı');
                case 'contact-github':
                    return this.getContactDetailContent('GitHub', 'github.com/lutfi-seyrek', 'Kod projeleri ve katkılar');
                case 'contact-location':
                    return this.getContactDetailContent('Konum', 'İstanbul, Türkiye', 'Fiziksel konum bilgisi');
                case 'blog-1':
                    return this.getBlogDetailContent('Web Geliştirmede Modern Yaklaşımlar', '15 Aralık 2024', '5 dakika', 'Modern web geliştirme teknikleri ve en iyi uygulamalar hakkında detaylı bir rehber.');
                case 'blog-2':
                    return this.getBlogDetailContent('React Hooks ile State Yönetimi', '10 Aralık 2024', '7 dakika', 'React Hooks kullanarak state yönetimini nasıl optimize edebileceğinizi öğrenin.');
                case 'blog-3':
                    return this.getBlogDetailContent('PHP 8.0\'ın Yeni Özellikleri', '5 Aralık 2024', '6 dakika', 'PHP 8.0 ile gelen yeni özellikler ve performans iyileştirmeleri.');
                case 'blog-4':
                    return this.getBlogDetailContent('CSS Grid vs Flexbox', '1 Aralık 2024', '4 dakika', 'CSS Grid ve Flexbox arasındaki farklar ve hangi durumda hangisini kullanmanız gerektiği.');
                default:
                    return '<div class="terminal-error">Bölüm bulunamadı.</div>';
            }
        }
        
        getProjectsSectionContent() {
            return `
                <div class="file-explorer-grid">
                    <div class="file-item" onclick="terminal.openProjectDetail('ecommerce')">
                        <div class="file-icon">🌐</div>
                        <div class="file-name">E-Ticaret Platformu</div>
                        <div class="file-meta">Web Application</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('taskmanager')">
                        <div class="file-icon">✅</div>
                        <div class="file-name">Task Yönetim</div>
                        <div class="file-meta">Web Application</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('blogcms')">
                        <div class="file-icon">📰</div>
                        <div class="file-name">Blog CMS</div>
                        <div class="file-meta">Content Management</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('portfolio')">
                        <div class="file-icon">💻</div>
                        <div class="file-name">Terminal Portfolio</div>
                        <div class="file-meta">Interactive Site</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('gameproject')">
                        <div class="file-icon">🎮</div>
                        <div class="file-name">Oyun Projesi</div>
                        <div class="file-meta">Game Development</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('mobileapp')">
                        <div class="file-icon">📱</div>
                        <div class="file-name">Mobil Uygulama</div>
                        <div class="file-meta">Mobile App</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('desktopapp')">
                        <div class="file-icon">🖥️</div>
                        <div class="file-name">Masaüstü App</div>
                        <div class="file-meta">Desktop Application</div>
                    </div>
                    
                    <div class="file-item" onclick="terminal.openProjectDetail('aiproject')">
                        <div class="file-icon">🤖</div>
                        <div class="file-name">AI Projesi</div>
                        <div class="file-meta">Machine Learning</div>
                    </div>
                </div>
            `;
        }
        
        getContactSectionContent() {
            return `
                <div class="window-content">
                    <div class="content-header">
                        <h2>📞 İletişim</h2>
                        <p>Benimle iletişime geçin</p>
                    </div>
                    
                    <div class="contact-info">
                        <div class="contact-card">
                            <div class="contact-icon">👤</div>
                            <h3>Lütfi Seyrek</h3>
                            <p>Full Stack Developer</p>
                        </div>
                        
                        <div class="contact-methods">
                            <div class="contact-method">
                                <div class="method-icon">📧</div>
                                <div class="method-info">
                                    <h4>E-posta</h4>
                                    <p>lutfi@example.com</p>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon">📱</div>
                                <div class="method-info">
                                    <h4>Telefon</h4>
                                    <p>+90 555 123 45 67</p>
                                </div>
                            </div>
                            
                            <div class="contact-method">
                                <div class="method-icon">📍</div>
                                <div class="method-info">
                                    <h4>Konum</h4>
                                    <p>İstanbul, Türkiye</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="social-links">
                            <h4>Sosyal Medya</h4>
                            <div class="social-grid">
                                <a href="https://linkedin.com/in/lutfi-seyrek" class="social-link">
                                    <div class="social-icon">💼</div>
                                    <span>LinkedIn</span>
                                </a>
                                <a href="https://github.com/lutfi-seyrek" class="social-link">
                                    <div class="social-icon">🐙</div>
                                    <span>GitHub</span>
                                </a>
                                <a href="https://twitter.com/lutfi_seyrek" class="social-link">
                                    <div class="social-icon">🐦</div>
                                    <span>Twitter</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        getBlogSectionContent() {
            return `
                <div class="window-content">
                    <div class="content-header">
                        <h2>📝 Blog Yazılarım</h2>
                        <p>Teknoloji ve geliştirme hakkında yazılarım</p>
                    </div>
                    
                    <div class="blog-list">
                        <div class="blog-card">
                            <div class="blog-meta">
                                <span class="blog-date">15 Aralık 2024</span>
                                <span class="blog-read-time">5 dakika</span>
                            </div>
                            <h3>Web Geliştirmede Modern Yaklaşımlar</h3>
                            <p>Modern web geliştirme teknikleri ve en iyi uygulamalar hakkında detaylı bir rehber.</p>
                            <div class="blog-tags">
                                <span class="tag">Web Development</span>
                                <span class="tag">Best Practices</span>
                            </div>
                        </div>
                        
                        <div class="blog-card">
                            <div class="blog-meta">
                                <span class="blog-date">10 Aralık 2024</span>
                                <span class="blog-read-time">7 dakika</span>
                            </div>
                            <h3>React Hooks ile State Yönetimi</h3>
                            <p>React Hooks kullanarak state yönetimini nasıl optimize edebileceğinizi öğrenin.</p>
                            <div class="blog-tags">
                                <span class="tag">React</span>
                                <span class="tag">Hooks</span>
                            </div>
                        </div>
                        
                        <div class="blog-card">
                            <div class="blog-meta">
                                <span class="blog-date">5 Aralık 2024</span>
                                <span class="blog-read-time">6 dakika</span>
                            </div>
                            <h3>PHP 8.0'ın Yeni Özellikleri</h3>
                            <p>PHP 8.0 ile gelen yeni özellikler ve performans iyileştirmeleri.</p>
                            <div class="blog-tags">
                                <span class="tag">PHP</span>
                                <span class="tag">Backend</span>
                            </div>
                        </div>
                        
                        <div class="blog-card">
                            <div class="blog-meta">
                                <span class="blog-date">1 Aralık 2024</span>
                                <span class="blog-read-time">4 dakika</span>
                            </div>
                            <h3>CSS Grid vs Flexbox</h3>
                            <p>CSS Grid ve Flexbox arasındaki farklar ve hangi durumda hangisini kullanmanız gerektiği.</p>
                            <div class="blog-tags">
                                <span class="tag">CSS</span>
                                <span class="tag">Layout</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        getAboutSectionContent() {
            return `
                <div class="window-content">
                    <div class="content-header">
                        <h2>👤 Hakkımda</h2>
                        <p>Ben kimim ve neler yapıyorum</p>
                    </div>
                    
                    <div class="about-info">
                        <div class="profile-section">
                            <div class="profile-card">
                                <div class="profile-avatar">👨‍💻</div>
                                <h3>Lütfi Seyrek</h3>
                                <p class="profile-title">Full Stack Developer</p>
                                <p class="profile-description">Akdeniz Üniversitesi Yönetim Bilişim Sistemleri öğrencisi. Modern web teknolojileri ile geliştirme yapıyorum.</p>
                            </div>
                        </div>
                        
                        <div class="skills-section">
                            <h3>🛠️ Teknolojiler</h3>
                            <div class="skills-grid">
                                <div class="skill-category">
                                    <h4>Frontend</h4>
                                    <div class="skill-tags">
                                        <span class="skill-tag">HTML5</span>
                                        <span class="skill-tag">CSS3</span>
                                        <span class="skill-tag">JavaScript</span>
                                        <span class="skill-tag">React</span>
                                        <span class="skill-tag">Vue.js</span>
                                    </div>
                                </div>
                                
                                <div class="skill-category">
                                    <h4>Backend</h4>
                                    <div class="skill-tags">
                                        <span class="skill-tag">PHP</span>
                                        <span class="skill-tag">Node.js</span>
                                        <span class="skill-tag">Python</span>
                                        <span class="skill-tag">C#</span>
                                    </div>
                                </div>
                                
                                <div class="skill-category">
                                    <h4>Veritabanı</h4>
                                    <div class="skill-tags">
                                        <span class="skill-tag">MySQL</span>
                                        <span class="skill-tag">MongoDB</span>
                                        <span class="skill-tag">PostgreSQL</span>
                                    </div>
                                </div>
                                
                                <div class="skill-category">
                                    <h4>Araçlar</h4>
                                    <div class="skill-tags">
                                        <span class="skill-tag">Git</span>
                                        <span class="skill-tag">Docker</span>
                                        <span class="skill-tag">AWS</span>
                                        <span class="skill-tag">Linux</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="experience-section">
                            <h3>📈 Deneyim</h3>
                            <div class="experience-item">
                                <div class="exp-period">2020 - Devam Ediyor</div>
                                <div class="exp-details">
                                    <h4>Full Stack Developer</h4>
                                    <p>5+ yıllık deneyim ile modern web uygulamaları geliştiriyorum.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        getProjectDetailContent(title, tech, description, status) {
            return `
                <div class="terminal-content">
                    <div class="terminal-line">$ cat project-details.txt</div>
                    <div class="terminal-line">=== ${title} ===</div>
                    <br>
                    <div class="terminal-line">$ echo $TECHNOLOGIES</div>
                    <div class="terminal-line">${tech}</div>
                    <br>
                    <div class="terminal-line">$ echo $DESCRIPTION</div>
                    <div class="terminal-line">${description}</div>
                    <br>
                    <div class="terminal-line">$ echo $STATUS</div>
                    <div class="terminal-line">${status}</div>
                    <br>
                    <div class="terminal-line">$ echo $ACTIONS</div>
                    <div class="terminal-line">
                        <button class="terminal-demo-btn" onclick="terminal.openDemo('${title}')">🚀 Canlı Demo</button>
                        <button class="terminal-source-btn" onclick="terminal.openSource('${title}')">📁 Kaynak Kod</button>
                    </div>
                    <br>
                    <div class="terminal-line">$ _</div>
            </div>
            `;
        }
        
        getContactDetailContent(type, value, description) {
            return `
                <div class="terminal-content">
                    <div class="terminal-line">$ cat contact-details.txt</div>
                    <div class="terminal-line">=== ${type} ===</div>
                    <br>
                    <div class="terminal-line">$ echo $${type.toUpperCase()}</div>
                    <div class="terminal-line">${value}</div>
                    <br>
                    <div class="terminal-line">$ echo $DESCRIPTION</div>
                    <div class="terminal-line">${description}</div>
                    <br>
                    <div class="terminal-line">$ _</div>
            </div>
        `;
        }
        
        getBlogDetailContent(title, date, readTime, description) {
            return `
                <div class="terminal-content">
                    <div class="terminal-line">$ cat blog-details.txt</div>
                    <div class="terminal-line">=== ${title} ===</div>
                    <br>
                    <div class="terminal-line">$ echo $DATE</div>
                    <div class="terminal-line">${date}</div>
                    <br>
                    <div class="terminal-line">$ echo $READ_TIME</div>
                    <div class="terminal-line">${readTime}</div>
                    <br>
                    <div class="terminal-line">$ echo $DESCRIPTION</div>
                    <div class="terminal-line">${description}</div>
                    <br>
                    <div class="terminal-line">$ _</div>
                </div>
            `;
        }
        
        closeSection() {
            const section = document.querySelector('.dynamic-section');
            if (section) {
                section.remove();
            }
        }
        
        openProjectDetail(projectId) {
            const projectData = {
                'ecommerce': {
                    title: 'E-Ticaret Platformu',
                    icon: '🌐',
                    type: 'Web Application',
                    tech: ['React', 'Node.js', 'MongoDB', 'Redux'],
                    description: 'Modern e-ticaret çözümü. Kullanıcı yönetimi, ürün katalog sistemi, sepet ve ödeme entegrasyonu ile tam özellikli bir online alışveriş platformu. Responsive tasarım, güvenli ödeme sistemi ve admin paneli ile profesyonel bir e-ticaret deneyimi sunar.',
                    status: 'Tamamlandı',
                    demo: 'https://demo-ecommerce.example.com',
                    source: 'https://github.com/lutfi-seyrek/ecommerce-platform'
                },
                'taskmanager': {
                    title: 'Task Yönetim Uygulaması',
                    icon: '✅',
                    type: 'Web Application',
                    tech: ['Vue.js', 'Firebase', 'Tailwind CSS'],
                    description: 'Görev ve proje yönetim sistemi. Kanban board, zaman takibi, ekip iş birliği özellikleri ile profesyonel proje yönetimi. Gerçek zamanlı güncellemeler ve bildirim sistemi ile verimli çalışma ortamı sağlar.',
                    status: 'Tamamlandı',
                    demo: 'https://demo-taskmanager.example.com',
                    source: 'https://github.com/lutfi-seyrek/task-manager'
                },
                'blogcms': {
                    title: 'Blog CMS',
                    icon: '📰',
                    type: 'Content Management System',
                    tech: ['Next.js', 'GraphQL', 'PostgreSQL'],
                    description: 'İçerik yönetim sistemi. Markdown desteği, SEO optimizasyonu, yorum sistemi ve admin paneli ile kapsamlı blog platformu. WYSIWYG editör, kategori yönetimi ve sosyal medya entegrasyonu ile güçlü içerik yönetimi.',
                    status: 'Tamamlandı',
                    demo: 'https://demo-blogcms.example.com',
                    source: 'https://github.com/lutfi-seyrek/blog-cms'
                },
                'portfolio': {
                    title: 'Terminal Portfolio',
                    icon: '💻',
                    type: 'Interactive Website',
                    tech: ['PHP', 'JavaScript', 'CSS', 'MySQL'],
                    description: 'İnteraktif portfolio sitesi. Terminal benzeri arayüz, dinamik içerik yükleme ve modern tasarım ile benzersiz kullanıcı deneyimi. Komut satırı benzeri navigasyon ve gerçek zamanlı etkileşim ile yaratıcı bir portfolio deneyimi.',
                    status: 'Geliştiriliyor',
                    demo: 'https://demo-terminal.example.com',
                    source: 'https://github.com/lutfi-seyrek/terminal-portfolio'
                },
                'gameproject': {
                    title: 'Oyun Projesi',
                    icon: '🎮',
                    type: 'Game Development',
                    tech: ['Unity', 'C#', 'Blender'],
                    description: '3D platform oyunu. Fizik motoru, karakter kontrolleri, level tasarımı ve müzik efektleri ile eğlenceli oyun deneyimi. Multiplayer desteği ve level editörü ile genişletilebilir oyun mekaniği.',
                    status: 'Geliştiriliyor',
                    demo: '#',
                    source: '#'
                },
                'mobileapp': {
                    title: 'Mobil Uygulama',
                    icon: '📱',
                    type: 'Mobile Application',
                    tech: ['Flutter', 'Dart', 'Firebase'],
                    description: 'Cross-platform mobil uygulama. iOS ve Android için tek kod tabanı ile native performans. Offline çalışma desteği, push bildirimleri ve kullanıcı kimlik doğrulama ile modern mobil deneyim.',
                    status: 'Planlama',
                    demo: '#',
                    source: '#'
                },
                'desktopapp': {
                    title: 'Masaüstü Uygulaması',
                    icon: '🖥️',
                    type: 'Desktop Application',
                    tech: ['Electron', 'TypeScript', 'SQLite'],
                    description: 'Cross-platform masaüstü uygulaması. Windows, macOS ve Linux için modern arayüz ve veritabanı entegrasyonu. Sistem tepsisi entegrasyonu, otomatik güncellemeler ve yerel dosya yönetimi ile profesyonel masaüstü deneyimi.',
                    status: 'Planlama',
                    demo: '#',
                    source: '#'
                },
                'aiproject': {
                    title: 'AI Projesi',
                    icon: '🤖',
                    type: 'Machine Learning',
                    tech: ['Python', 'TensorFlow', 'Keras'],
                    description: 'Makine öğrenmesi projesi. Görüntü tanıma, doğal dil işleme ve veri analizi ile yapay zeka uygulaması. REST API entegrasyonu, model eğitimi ve gerçek zamanlı tahminleme ile akıllı sistem çözümleri.',
                    status: 'Araştırma',
                    demo: '#',
                    source: '#'
                }
            };
            
            const project = projectData[projectId];
            if (!project) return;
            
            // Word belgesi formatında içerik
            const documentContent = `
                <div class="document-page">
                    <div class="document-title-large">${project.icon} ${project.title}</div>
                    <div class="document-subtitle">${project.type}</div>
                    
                    <div class="document-section">
                        <h3>Proje Açıklaması</h3>
                        <p>${project.description}</p>
                    </div>
                    
                    <div class="document-section">
                        <h3>Kullanılan Teknolojiler</h3>
                        <div class="tech-list">
                            ${project.tech.map(tech => `<span class="tech-item">${tech}</span>`).join('')}
                        </div>
                    </div>
                    
                    <div class="document-section">
                        <h3>Proje Durumu</h3>
                        <p>Mevcut durum: <span class="status-info ${project.status === 'Tamamlandı' ? 'status-completed-doc' : 'status-progress-doc'}">${project.status}</span></p>
                    </div>
                    
                    <div class="document-section">
                        <h3>Proje Detayları</h3>
                        <p>Bu proje, modern yazılım geliştirme prensipleri ve en iyi uygulamalar göz önünde bulundurularak geliştirilmiştir. Kod kalitesi, performans optimizasyonu ve kullanıcı deneyimi odaklı bir yaklaşım benimsenmiştir.</p>
                        <p>Proje, sürdürülebilir kod yapısı, modüler mimari ve kapsamlı test coverage ile profesyonel standartlarda geliştirilmiştir. Git versiyon kontrolü, CI/CD pipeline ve dokümantasyon ile tam bir yazılım geliştirme süreci uygulanmıştır.</p>
                    </div>
                    
                    <div class="document-actions">
                        <div class="action-buttons">
                            <a href="${project.demo}" target="_blank" class="doc-btn">
                                🚀 Canlı Demo Görüntüle
                            </a>
                            <a href="${project.source}" target="_blank" class="doc-btn secondary">
                                🐙 Kaynak Kodu İncele
                            </a>
                        </div>
                    </div>
                </div>
            `;
            
            // Word belgesi penceresi oluştur
            const documentWindow = document.createElement('div');
            documentWindow.className = 'document-window active';
            
            documentWindow.innerHTML = `
                <div class="document-header">
                    <div class="document-title">
                        📄 ${project.title}
                    </div>
                    <button class="document-close" onclick="this.closest('.document-window').remove()">×</button>
                </div>
                <div class="document-content">
                    ${documentContent}
                </div>
            `;
            
            this.addToFloatingContainer(documentWindow);
            this.makeDraggable(documentWindow);
            documentWindow.style.opacity = '1';
        }
        
        addToFloatingContainer(element) {
            // Floating container'ı oluştur veya bul
            let floatingContainer = document.getElementById('floating-terminal-container');
            if (!floatingContainer) {
                floatingContainer = document.createElement('div');
                floatingContainer.id = 'floating-terminal-container';
                floatingContainer.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    pointer-events: none;
                    z-index: 10030;
                `;
                document.body.appendChild(floatingContainer);
            }
            
            // Element'i floating container'a ekle
            floatingContainer.appendChild(element);
            element.style.pointerEvents = 'auto';
        }
        
        initMainTerminal() {
            if (this.mainTerminal) {
                this.makeDraggable(this.mainTerminal);
            }
        }
        
        closeMainTerminal() {
            if (this.mainTerminal) {
                this.mainTerminal.style.display = 'none';
            }
        }
        
        openMainTerminal() {
            if (this.mainTerminal) {
                this.mainTerminal.style.display = 'flex';
                this.mainTerminal.style.opacity = '0';
                this.mainTerminal.style.transform = 'scale(0.8)';
                
                // Animasyon için timeout
                setTimeout(() => {
                    this.mainTerminal.style.transition = 'all 0.3s ease';
                    this.mainTerminal.style.opacity = '1';
                    this.mainTerminal.style.transform = 'scale(1)';
                }, 10);
                
                this.input.focus();
            }
        }
        
        openDemo(projectName) {
            // Proje demo URL'lerini tanımla
            const demoUrls = {
                'E-Ticaret Platformu': 'https://demo-ecommerce.example.com',
                'Task Yönetim Uygulaması': 'https://demo-taskmanager.example.com',
                'Blog CMS': 'https://demo-blogcms.example.com',
                'Terminal Portfolio': 'https://demo-terminal.example.com'
            };
            
            const url = demoUrls[projectName] || '#';
            window.open(url, '_blank');
            
            // Terminal çıktısına bilgi ekle
            this.addLine(`🚀 ${projectName} demo açılıyor...`);
            this.addLine(`📡 URL: ${url}`);
        }
        
        openSource(projectName) {
            // Proje kaynak kod URL'lerini tanımla
            const sourceUrls = {
                'E-Ticaret Platformu': 'https://github.com/lutfi-seyrek/ecommerce-platform',
                'Task Yönetim Uygulaması': 'https://github.com/lutfi-seyrek/task-manager',
                'Blog CMS': 'https://github.com/lutfi-seyrek/blog-cms',
                'Terminal Portfolio': 'https://github.com/lutfi-seyrek/terminal-portfolio'
            };
            
            const url = sourceUrls[projectName] || '#';
            window.open(url, '_blank');
            
            // Terminal çıktısına bilgi ekle
            this.addLine(`📁 ${projectName} kaynak kodu açılıyor...`);
            this.addLine(`🔗 GitHub: ${url}`);
        }
        
        initLinuxTaskbar() {
            // Basit zaman güncelleme
            this.updateTime();
            setInterval(() => this.updateTime(), 1000);
        }
        
        updateTime() {
            const now = new Date();
            const timeElement = document.getElementById('time-display');
            
            if (timeElement) {
                const timeString = now.toLocaleTimeString('tr-TR', { 
                    hour: '2-digit', 
                    minute: '2-digit',
                    second: '2-digit'
                });
                timeElement.textContent = timeString;
            }
        }
    }

    // Initialize Terminal
    let terminal = new Terminal();
    window.terminal = terminal; // Global erişim için
    
    // Global terminal erişimi için
    window.terminal = terminal;
    
    // Terminal scroll animation
    const terminalSection = document.querySelector('.terminal-section');
    if (terminalSection) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, { threshold: 0.3 });
        
        observer.observe(terminalSection);
    }
}); 