/*
 * Builds a print-ready CV in the Europass layout (the EU's standard CV
 * format) from the content already on this page, so the downloadable CV
 * always matches the website. "Download CV" opens the browser's print
 * dialog, where "Save as PDF" produces the file (A4).
 *
 * Europass sections used: personal information, about me, work experience,
 * education and training, language skills (CEFR self-assessment grid),
 * digital skills, projects, volunteering.
 */
(() => {
    const text = (el) => (el ? el.textContent.replace(/\s+/g, ' ').trim() : '');
    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

    const make = (tag, className, content) => {
        const el = document.createElement(tag);
        if (className) el.className = className;
        if (content !== undefined) el.textContent = content;
        return el;
    };

    const section = (title) => {
        const wrap = make('section', 'cv-section');
        wrap.appendChild(make('h2', null, title));
        return wrap;
    };

    const MONTHS = { jan: '01', feb: '02', mar: '03', apr: '04', may: '05', jun: '06', jul: '07', aug: '08', sep: '09', oct: '10', nov: '11', dec: '12' };

    // "Apr 2023 — Aug 2026" -> "04/2023 – 08/2026"; "Present" -> "Current" (Europass style).
    const europassDates = (value) => value
        .split(/\s*[—–-]\s*/)
        .map((part) => {
            const match = part.match(/^([A-Za-z]{3})[a-z]*\s+(\d{4})$/);
            if (match && MONTHS[match[1].toLowerCase()]) return `${MONTHS[match[1].toLowerCase()]}/${match[2]}`;
            return /present|current/i.test(part) ? 'Current' : part;
        })
        .join(' – ');

    // "Entreform Oy • Turku, Finland (Onsite)" -> { employer, place, mode }
    const splitCompany = (value) => {
        const [employer, rest = ''] = value.split(/\s*•\s*/);
        const mode = (rest.match(/\(([^)]+)\)/) || [])[1] || '';
        return { employer, place: rest.replace(/\s*\([^)]*\)/, '').trim(), mode };
    };

    const entry = ({ date, title, org, bullets = [] }) => {
        const item = make('article', 'cv-entry');
        if (date) item.appendChild(make('p', 'cv-date', date));
        item.appendChild(make('h3', null, title));
        if (org) item.appendChild(make('p', 'cv-org', org));
        if (bullets.length) {
            const list = make('ul');
            bullets.forEach((b) => list.appendChild(make('li', null, b)));
            item.appendChild(list);
        }
        return item;
    };

    const buildCv = () => {
        const cv = make('div');
        cv.id = 'cv-print';
        cv.setAttribute('aria-hidden', 'true');

        // ---- Personal information ----
        const header = make('header', 'cv-header');
        const photo = $('.profile-card img');
        if (photo) {
            const img = make('img', 'cv-photo');
            img.src = photo.currentSrc || photo.src;
            img.alt = '';
            header.appendChild(img);
        }
        const identity = make('div', 'cv-identity');
        identity.appendChild(make('h1', null, text($('.brand-text'))));
        const currentRole = $('.timeline-card.current-role');
        identity.appendChild(make('p', 'cv-title', text($('h3', currentRole)) || 'Software Engineer'));

        const details = make('dl', 'cv-personal');
        const addDetail = (label, value) => {
            if (!value) return;
            details.appendChild(make('dt', null, `${label}:`));
            details.appendChild(make('dd', null, value));
        };
        const contactValue = (item) => text(item).replace(text($('small', item)), '').trim();
        const byLabel = (label) => {
            const item = $$('.contact-method').find((m) => text($('small', m)).toLowerCase() === label);
            return item ? contactValue(item) : '';
        };
        addDetail('Address', byLabel('location'));
        addDetail('Email address', byLabel('email'));
        addDetail('Phone number', byLabel('phone'));
        const site = $('link[rel="canonical"]');
        if (site) addDetail('Website', site.href.replace(/^https?:\/\//, '').replace(/\/$/, ''));
        $$('.social-links a').forEach((a) => {
            const url = a.href.replace(/^https?:\/\/(www\.)?/, '').replace(/\/$/, '');
            if (/linkedin/i.test(a.href)) addDetail('LinkedIn', url);
            if (/github/i.test(a.href)) addDetail('GitHub', url);
        });
        $$('.contact-method[data-cv-detail]').forEach((item) => addDetail('Work permit', `${text($('small', item))}: ${contactValue(item)}`));
        identity.appendChild(details);
        header.appendChild(identity);
        cv.appendChild(header);

        // ---- About me ----
        const about = section('About me');
        about.appendChild(make('p', null, text($('.hero-lead'))));
        $$('.about-story > p').forEach((p) => about.appendChild(make('p', null, text(p))));
        cv.appendChild(about);

        // ---- Work experience ----
        const work = section('Work experience');
        $$('.timeline-card').forEach((card) => {
            const { employer, place, mode } = splitCompany(text($('.company', card)));
            const org = [employer, place].filter(Boolean).join(' – ') + (mode ? ` (${mode.toLowerCase()})` : '');
            work.appendChild(entry({
                date: europassDates(text($('.timeline-date', card))),
                title: text($('h3', card)).toUpperCase(),
                org,
                bullets: $$('li', card).map(text),
            }));
        });
        cv.appendChild(work);

        // ---- Education and training ----
        const education = section('Education and training');
        $$('.education-card').forEach((card) => {
            education.appendChild(entry({
                date: text($('.education-year', card)),
                title: `${text($('h3', card))}, ${text($('.education-major', card))}`.toUpperCase(),
                org: text($('.education-major ~ p', card)),
            }));
        });
        $$('.training-list article').forEach((item) => {
            const [provider, duration] = text($('p', item)).split(/\s*•\s*/);
            education.appendChild(entry({
                date: text($('span', item)),
                title: text($('h4', item)).toUpperCase(),
                org: [provider, duration && `Duration: ${duration}`].filter(Boolean).join(' – '),
            }));
        });
        cv.appendChild(education);

        // ---- Language skills (CEFR self-assessment grid) ----
        const rows = $$('.language-row');
        if (rows.length) {
            const languages = section('Language skills');
            const native = rows.filter((r) => r.hasAttribute('data-native')).map((r) => text($('span', r)));
            if (native.length) {
                const p = make('p', 'cv-mother');
                p.appendChild(make('strong', null, 'Mother tongue(s): '));
                p.appendChild(document.createTextNode(native.join(', ')));
                languages.appendChild(p);
            }
            const others = rows.filter((r) => r.dataset.cefr);
            if (others.length) {
                languages.appendChild(make('p', 'cv-mother', 'Other language(s):'));
                const table = make('table', 'cv-lang');
                const thead = make('thead');
                const top = make('tr');
                top.appendChild(make('th', null, ''));
                const understanding = make('th', null, 'UNDERSTANDING');
                understanding.colSpan = 2;
                top.appendChild(understanding);
                const speaking = make('th', null, 'SPEAKING');
                speaking.colSpan = 2;
                top.appendChild(speaking);
                top.appendChild(make('th', null, 'WRITING'));
                const sub = make('tr');
                ['', 'Listening', 'Reading', 'Spoken production', 'Spoken interaction', ''].forEach((h) => sub.appendChild(make('th', 'cv-lang-sub', h)));
                thead.appendChild(top);
                thead.appendChild(sub);
                table.appendChild(thead);
                const tbody = make('tbody');
                others.forEach((r) => {
                    const tr = make('tr');
                    let name = text($('span', r));
                    if (/stud/i.test(text($('.language-level', r)))) name += ' (studying)';
                    tr.appendChild(make('th', null, name));
                    const base = r.dataset.cefr;
                    const speaking = r.dataset.cefrSpeaking || base;
                    const writing = r.dataset.cefrWriting || base;
                    [base, base, speaking, speaking, writing].forEach((level) => tr.appendChild(make('td', null, level)));
                    tbody.appendChild(tr);
                });
                table.appendChild(tbody);
                languages.appendChild(table);
                languages.appendChild(make('p', 'cv-note', 'Levels: A1 and A2: Basic user; B1 and B2: Independent user; C1 and C2: Proficient user (Common European Framework of Reference for Languages).'));
            }
            cv.appendChild(languages);
        }

        // ---- Digital skills ----
        const digital = section('Digital skills');
        const groups = new Map();
        $$('.skill-tab').forEach((tab) => {
            if (tab.dataset.filter !== 'all') groups.set(tab.dataset.filter, { label: text(tab), items: [] });
        });
        $$('.skill-chip').forEach((chip) => {
            const group = groups.get(chip.dataset.category);
            if (group) group.items.push(text(chip));
        });
        const skillList = make('dl', 'cv-skills');
        groups.forEach(({ label, items }) => {
            if (!items.length) return;
            skillList.appendChild(make('dt', null, label));
            skillList.appendChild(make('dd', null, items.join(' | ')));
        });
        digital.appendChild(skillList);
        cv.appendChild(digital);

        // ---- Projects ----
        const projects = section('Projects');
        $$('.work-card').forEach((card) => {
            const item = make('p', 'cv-project');
            item.appendChild(make('strong', null, text($('h3', card))));
            item.appendChild(document.createTextNode(` (${text($('.work-type', card))}) – ${text($('h3 ~ p', card))}`));
            projects.appendChild(item);
        });
        cv.appendChild(projects);

        // ---- Volunteering ----
        const community = $('.community');
        if (community) {
            const volunteering = section('Volunteering');
            $$('.community-grid > div:first-child > p:not(.section-kicker)', community)
                .forEach((p) => volunteering.appendChild(make('p', null, text(p))));
            cv.appendChild(volunteering);
        }

        const updated = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
        cv.appendChild(make('p', 'cv-footer', `References available on request.  •  Last updated ${updated}.`));

        return cv;
    };

    const renderCv = () => {
        const existing = document.getElementById('cv-print');
        if (existing) existing.remove();
        document.body.appendChild(buildCv());
    };

    document.addEventListener('DOMContentLoaded', () => {
        // Also covers Ctrl+P / browser print menu.
        window.addEventListener('beforeprint', renderCv);

        $$('[data-download-cv]').forEach((button) => {
            button.addEventListener('click', () => {
                renderCv();
                const pageTitle = document.title;
                const name = text($('.brand-text')) || 'CV';
                document.title = `${name.replace(/\s+/g, '-')}-Europass-CV`;
                window.addEventListener('afterprint', () => { document.title = pageTitle; }, { once: true });
                window.print();
            });
        });
    });
})();
