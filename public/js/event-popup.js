/* =========================================================
   Trionova Festive Gift Reveal
   Gift box → cracker burst → greeting card with flip-clock
   ========================================================= */
(function () {
    'use strict';

    var TIME_ZONE = 'Asia/Kolkata';
    var SEEN_KEY = 'tnGiftRevealSeen';
    var SOUND_KEY = 'tnFestiveSound';
    var SHOW_DELAY = 2800;

    /* ---------- Dates in Indian Standard Time (IST) ---------- */

    function iso(y, m, d) {
        return new Date(Date.UTC(y, m - 1, d)).toISOString().slice(0, 10);
    }

    function addDays(isoDate, days) {
        var p = isoDate.split('-');
        return iso(+p[0], +p[1], +p[2] + days);
    }

    function todayInIndia() {
        try {
            return new Intl.DateTimeFormat('en-CA', {
                timeZone: TIME_ZONE, year: 'numeric', month: '2-digit', day: '2-digit'
            }).format(new Date());
        } catch (e) {
            return new Date().toISOString().slice(0, 10);
        }
    }

    function formatDate(isoDate, opts) {
        try {
            opts.timeZone = 'UTC';
            return new Intl.DateTimeFormat('en-IN', opts).format(new Date(isoDate));
        } catch (e) {
            return isoDate;
        }
    }

    function indiaMidnight(isoDate) {
        var guess = Date.parse(isoDate);
        try {
            var parts = new Intl.DateTimeFormat('en-US', {
                timeZone: TIME_ZONE, hourCycle: 'h23', year: 'numeric', month: '2-digit',
                day: '2-digit', hour: '2-digit', minute: '2-digit', second: '2-digit'
            }).formatToParts(new Date(guess));
            var get = function (type) {
                for (var i = 0; i < parts.length; i++) if (parts[i].type === type) return +parts[i].value;
                return 0;
            };
            var asLocal = Date.UTC(get('year'), get('month') - 1, get('day'), get('hour') % 24, get('minute'), get('second'));
            return guess - (asLocal - guess);
        } catch (e) {
            return guess;
        }
    }

    function hexToRgb(hex) {
        var n = parseInt(hex.replace('#', ''), 16);
        return [n >> 16 & 255, n >> 8 & 255, n & 255];
    }

    function hexToRgba(hex, alpha) {
        return 'rgba(' + hexToRgb(hex).join(',') + ',' + alpha + ')';
    }

    function darken(hex, amount) {
        var c = hexToRgb(hex).map(function (v) { return Math.round(v * (1 - amount)); });
        return 'rgb(' + c.join(',') + ')';
    }

    /* Lunisolar festival calendar dates */
    var DIWALI_DATES = {
        2024: '2024-11-01',
        2025: '2025-10-20',
        2026: '2026-11-08',
        2027: '2027-10-29',
        2028: '2028-10-17',
        2029: '2029-11-05',
        2030: '2030-10-26'
    };

    var DUSSEHRA_DATES = {
        2024: '2024-10-12',
        2025: '2025-10-02',
        2026: '2026-10-20',
        2027: '2027-10-09',
        2028: '2028-09-28',
        2029: '2029-10-17',
        2030: '2030-10-06'
    };

    /* ---------- Event Configurations (Indian Standards) ---------- */
    var EVENTS = [
        {
            id: 'pongal',
            date: function (y) { return iso(y, 1, 14); },
            window: [12, 1],
            label: 'Pongal',
            giftTitle: 'A sweet surprise for Pongal',
            tag: 'Harvest Celebration // Tamil Nadu',
            titleSub: 'Abundance & Growth,',
            titleMain: 'Happy Pongal',
            accent: '#f59e0b',
            accentLight: '#fde047',
            ribbon: '#16a34a',
            palette: ['#fbbf24', '#f97316', '#fde047', '#84cc16', '#ffffff'],
            text: 'May this harvest season bring sweet success and flourishing growth.',
            emblem: '🌾',
            image: 'pongal.webp',
            actionIcon: '🌾',
            actionLabel: 'Celebrate the Harvest',
            actionDone: 'Happy Pongal!'
        },
        {
            id: 'republic-day',
            date: function (y) { return iso(y, 1, 26); },
            window: [12, 0],
            label: 'Republic Day',
            giftTitle: 'A proud surprise for Republic Day',
            tag: 'Constitution & Democracy // India',
            titleSub: 'Sovereign Pride,',
            titleMain: 'Happy Republic Day',
            accent: '#ff9933',
            accentLight: '#ffd28a',
            ribbon: '#1d4ed8',
            palette: ['#ff9933', '#ffffff', '#22c55e', '#38bdf8', '#ffd700'],
            text: 'Saluting the spirit of our Constitution, unity and innovation.',
            emblem: '🕊️',
            image: 'republic-day.webp',
            actionIcon: '🎆',
            actionLabel: 'Launch Fireworks',
            actionDone: 'Jai Hind!'
        },
        {
            id: 'independence-day',
            date: function (y) { return iso(y, 8, 15); },
            window: [12, 0],
            label: 'Independence Day',
            giftTitle: 'A freedom surprise for Independence Day',
            tag: 'Freedom & Tech Vision // India',
            titleSub: 'Vision of Freedom,',
            titleMain: 'Happy Independence Day',
            accent: '#ff9933',
            accentLight: '#ffd28a',
            ribbon: '#16a34a',
            palette: ['#ff9933', '#ffffff', '#22c55e', '#38bdf8', '#ffd700'],
            text: 'Celebrating the courage, freedom and brilliance of modern India.',
            emblem: '🪁',
            image: 'independence-day.webp',
            actionIcon: '🎆',
            actionLabel: 'Launch Fireworks',
            actionDone: 'Jai Hind!'
        },
        {
            id: 'dussehra',
            date: function (y) { return DUSSEHRA_DATES[y] || iso(y, 10, 15); },
            window: [12, 1],
            label: 'Ayudha Pooja',
            giftTitle: 'A blessed surprise for Ayudha Pooja',
            tag: 'Craftsmanship & Triumph // India',
            titleSub: 'Honor the Craft,',
            titleMain: 'Happy Ayudha Pooja',
            accent: '#eab308',
            accentLight: '#fde047',
            ribbon: '#b91c1c',
            palette: ['#eab308', '#f97316', '#ef4444', '#fde047', '#ffffff'],
            text: 'May the tools of your craft bring auspicious new milestones.',
            emblem: '🪷',
            image: 'dussehra.webp',
            actionIcon: '✨',
            actionLabel: 'Burst Crackers',
            actionDone: 'Tools Blessed!'
        },
        {
            id: 'diwali',
            date: function (y) { return DIWALI_DATES[y] || iso(y, 11, 1); },
            window: [12, 1],
            label: 'Diwali',
            announcementBadge: 'Diwali Offer',
            announcementText: '🪔 Happy Diwali! Special 10% offer on all our services.',
            announcementNext: '🪔 Diwali Special · 10% offer on our services',
            announcementCta: 'Claim 10% Offer',
            offer: { value: '10%', label: 'Off', sub: 'Diwali special on all our services', line: '10% OFF on all our services' },
            giftTitle: 'A sparkling surprise for Diwali',
            tag: 'Festival of Lights // India',
            titleSub: 'Shine Bright,',
            titleMain: 'Happy Diwali',
            accent: '#f59e0b',
            accentLight: '#fde047',
            ribbon: '#be123c',
            palette: ['#ffd700', '#ff9900', '#ff3366', '#c084fc', '#22d3ee', '#ffffff'],
            text: 'Wishing you light, prosperity and new beginnings this festive season.',
            emblem: '🪔',
            image: 'diwali.webp',
            actionIcon: '🎆',
            actionLabel: 'Burst Crackers',
            actionDone: 'Happy Diwali!'
        },
        {
            id: 'christmas',
            date: function (y) { return iso(y, 12, 25); },
            window: [12, 1],
            label: 'Christmas',
            giftTitle: 'A merry surprise for Christmas',
            tag: 'Season of Joy // Worldwide',
            titleSub: 'Season of Wonder,',
            titleMain: 'Merry Christmas',
            accent: '#10b981',
            accentLight: '#6ee7b7',
            ribbon: '#dc2626',
            palette: ['#ef4444', '#22c55e', '#ffffff', '#fde047', '#f472b6'],
            text: 'Wishing you peace, joy and a season of creative renewal.',
            emblem: '🎄',
            image: 'christmas.webp',
            actionIcon: '🎄',
            actionLabel: 'Light Up the Sky',
            actionDone: 'Merry Christmas!'
        },
        {
            id: 'new-year',
            date: function (y) { return iso(y, 1, 1); },
            window: [12, 2],
            label: 'New Year',
            giftTitle: function (d) { return 'A surprise to welcome ' + d.slice(0, 4); },
            tag: 'New Horizons // Worldwide',
            titleSub: 'Bold Frontiers,',
            titleMain: function (d) { return 'Happy New Year ' + d.slice(0, 4); },
            accent: '#38bdf8',
            accentLight: '#bae6fd',
            ribbon: '#7c3aed',
            palette: ['#38bdf8', '#c084fc', '#f472b6', '#ffffff', '#fde047'],
            text: 'Here is to a bold new year of big ideas and bigger wins.',
            emblem: '🥂',
            image: 'new-year.webp',
            actionIcon: '🚀',
            actionLabel: 'Launch Fireworks',
            actionDone: 'Happy New Year!'
        }
    ];

    function resolve(value, date) {
        return typeof value === 'function' ? value(date) : value;
    }

    function nextDate(ev, from) {
        var year = +from.slice(0, 4);
        for (var y = year - 1; y <= year + 1; y++) {
            var date = ev.date(y);
            if (date >= from) return date;
        }
        return ev.date(year + 1);
    }

    function findActive(today) {
        var year = +today.slice(0, 4);
        for (var i = 0; i < EVENTS.length; i++) {
            for (var y = year - 1; y <= year; y++) {
                var ev = EVENTS[i];
                var date = ev.date(y);
                if (today >= addDays(date, -ev.window[0]) && today <= addDays(date, ev.window[1])) {
                    return { event: ev, date: date };
                }
            }
        }
        return null;
    }

    function findById(id, today) {
        for (var i = 0; i < EVENTS.length; i++) {
            if (EVENTS[i].id === id) return { event: EVENTS[i], date: nextDate(EVENTS[i], today) };
        }
        return null;
    }

    function storageGet(key) {
        try { return localStorage.getItem(key); } catch (e) { return null; }
    }

    function storageSet(key, value) {
        try { localStorage.setItem(key, value); } catch (e) { }
    }

    function seenKey(match) {
        return SEEN_KEY + ':' + match.event.id + ':' + match.date;
    }

    function previewId() {
        try { return new URLSearchParams(window.location.search).get('event-popup'); } catch (e) { return null; }
    }

    function rand(min, max) { return min + Math.random() * (max - min); }

    function pick(list) { return list[Math.floor(Math.random() * list.length)]; }

    /* ---------- Synthesised sound (Web Audio, no files) ---------- */

    function createSound(enabled) {
        var AC = window.AudioContext || window.webkitAudioContext;
        var ac = null;
        var master = null;
        var noiseBuf = null;
        // Throttles use the wall clock: the audio clock restarts at 0 for every new AudioContext,
        // so comparing against it after the popup is reopened silenced every boom.
        var lastBoom = 0;
        var lastWhoosh = 0;
        var VOLUME = 0.55;

        function now() {
            return window.performance && performance.now ? performance.now() : Date.now();
        }

        function ensure() {
            if (!AC) return null;
            if (!ac) {
                try { ac = new AC(); } catch (e) { AC = null; return null; }
                var comp = ac.createDynamicsCompressor();
                master = ac.createGain();
                master.gain.value = enabled ? VOLUME : 0;
                master.connect(comp);
                comp.connect(ac.destination);

                noiseBuf = ac.createBuffer(1, ac.sampleRate * 2, ac.sampleRate);
                var data = noiseBuf.getChannelData(0);
                for (var i = 0; i < data.length; i++) data[i] = Math.random() * 2 - 1;
            }
            if (ac.state !== 'running' && ac.state !== 'closed') {
                var resuming = ac.resume();
                if (resuming && resuming.catch) resuming.catch(function () { });
                // iOS Safari only fully unlocks once something is played inside the gesture
                try {
                    var tick = ac.createBufferSource();
                    tick.buffer = ac.createBuffer(1, 1, ac.sampleRate);
                    tick.connect(ac.destination);
                    tick.start(0);
                } catch (e) { }
            }
            return ac;
        }

        // Runs a sound now if the context is live; if it is still resuming (suspended / interrupted),
        // waits for the resume instead of silently dropping the sound. Late sounds are skipped.
        function play(fn) {
            if (!enabled || !ac || ac.state === 'closed') return;
            if (ac.state === 'running') {
                fn();
                return;
            }
            var asked = now();
            var ctx = ac;
            var resuming;
            try { resuming = ctx.resume(); } catch (e) { return; }
            if (resuming && resuming.then) {
                resuming.then(function () {
                    if (ac === ctx && ctx.state === 'running' && now() - asked < 400) fn();
                }).catch(function () { });
            }
        }

        function noise(t, duration) {
            var src = ac.createBufferSource();
            src.buffer = noiseBuf;
            src.start(t, Math.random() * 1.2, duration);
            return src;
        }

        function out(node, pan) {
            if (ac.createStereoPanner) {
                var p = ac.createStereoPanner();
                p.pan.value = Math.max(-1, Math.min(1, pan || 0));
                node.connect(p);
                p.connect(master);
            } else {
                node.connect(master);
            }
        }

        function envelope(peak, attack, release, t) {
            var g = ac.createGain();
            g.gain.setValueAtTime(0.0001, t);
            g.gain.linearRampToValueAtTime(peak, t + attack);
            g.gain.exponentialRampToValueAtTime(0.0001, t + attack + release);
            return g;
        }

        return {
            unlock: ensure,
            isEnabled: function () { return enabled; },
            setEnabled: function (on) {
                enabled = on;
                if (on) ensure();
                if (master) master.gain.setTargetAtTime(on ? VOLUME : 0, ac.currentTime, 0.05);
            },
            whoosh: function (pan) {
                if (now() - lastWhoosh < 120) return;
                lastWhoosh = now();
                play(function () {
                    var t = ac.currentTime;
                    var src = noise(t, 1);
                    var bp = ac.createBiquadFilter();
                    bp.type = 'bandpass';
                    bp.Q.value = 1.4;
                    bp.frequency.setValueAtTime(500, t);
                    bp.frequency.exponentialRampToValueAtTime(2800, t + 0.9);
                    var g = envelope(0.09, 0.15, 0.8, t);
                    src.connect(bp);
                    bp.connect(g);
                    out(g, pan);
                });
            },
            boom: function (size, pan) {
                if (now() - lastBoom < 70) return;
                lastBoom = now();
                size = size || 1;
                play(function () {
                    var t = ac.currentTime;
                    var src = noise(t, 1.6);
                    var lp = ac.createBiquadFilter();
                    lp.type = 'lowpass';
                    lp.frequency.setValueAtTime(2400 * size, t);
                    lp.frequency.exponentialRampToValueAtTime(120, t + 1.4);
                    var g = envelope(0.55 * size, 0.005, 1.5, t);
                    src.connect(lp);
                    lp.connect(g);
                    out(g, pan);

                    var osc = ac.createOscillator();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(120, t);
                    osc.frequency.exponentialRampToValueAtTime(36, t + 0.4);
                    var og = envelope(0.7 * size, 0.005, 0.45, t);
                    osc.connect(og);
                    out(og, pan);
                    osc.start(t);
                    osc.stop(t + 0.5);
                });
            },
            crackle: function (count, spread, pan) {
                play(function () {
                    var t0 = ac.currentTime + 0.35;
                    for (var i = 0; i < count; i++) {
                        var t = t0 + Math.random() * spread;
                        var src = noise(t, 0.03);
                        var hp = ac.createBiquadFilter();
                        hp.type = 'highpass';
                        hp.frequency.value = 2200 + Math.random() * 2500;
                        var g = envelope(0.16, 0.002, 0.03, t);
                        src.connect(hp);
                        hp.connect(g);
                        out(g, (pan || 0) + rand(-0.3, 0.3));
                    }
                });
            },
            fuse: function () {
                play(function () {
                    var t = ac.currentTime;
                    var src = noise(t, 0.6);
                    var hp = ac.createBiquadFilter();
                    hp.type = 'highpass';
                    hp.frequency.value = 3800;
                    var g = envelope(0.08, 0.05, 0.5, t);
                    src.connect(hp);
                    hp.connect(g);
                    out(g, 0);
                });
            },
            chime: function () {
                play(function () {
                    var t = ac.currentTime;
                    [1046.5, 1318.5, 1568, 2093].forEach(function (f, i) {
                        var osc = ac.createOscillator();
                        osc.type = 'triangle';
                        osc.frequency.value = f;
                        var g = envelope(0.07, 0.01, 0.9, t + i * 0.09);
                        osc.connect(g);
                        out(g, (i - 1.5) * 0.25);
                        osc.start(t + i * 0.09);
                        osc.stop(t + i * 0.09 + 1);
                });
                });
            },
            destroy: function () {
                lastBoom = 0;
                lastWhoosh = 0;
                if (ac && ac.close) {
                    try {
                        var closing = ac.close();
                        if (closing && closing.catch) closing.catch(function () { });
                    } catch (e) { }
                }
                ac = null;
            }
        };
    }

    /* ---------- Fireworks sky (rockets + shaped bursts) ---------- */

    function createSky(canvas, flashEl, sound, palette) {
        var ctx = canvas.getContext('2d');
        var noop = function () { };
        if (!ctx) {
            return { launch: noop, burst: noop, barrage: noop, setMirror: noop, startAmbient: noop, stopAmbient: noop, destroy: noop };
        }

        var MAX_PARTICLES = 2400;
        var GOLD = ['#ffd27a', '#ffc04d', '#fff1c2'];
        var TYPES = ['peony', 'peony', 'ring', 'heart', 'willow', 'crackle', 'crackle', 'palm', 'double'];

        var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        var w = 0;
        var h = 0;
        var scale = 1;
        var rockets = [];
        var particles = [];
        var glows = [];
        var raf = 0;
        var last = 0;
        var ambientTimer = 0;
        var ambientOn = false;
        var flashTimer = 0;

        function resize() {
            w = window.innerWidth;
            h = window.innerHeight;
            scale = Math.max(0.55, Math.min(1.2, Math.min(w, h) / 700));
            canvas.width = Math.round(w * dpr);
            canvas.height = Math.round(h * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function panFor(x) {
            return ((x / (w || 1)) * 2 - 1) * 0.7;
        }

        function flash(x, y, strength) {
            if (!flashEl) return;
            flashEl.style.setProperty('--fx', Math.round(x / w * 100) + '%');
            flashEl.style.setProperty('--fy', Math.round(y / h * 100) + '%');
            flashEl.style.setProperty('--flash-strength', strength);
            flashEl.classList.add('is-on');
            clearTimeout(flashTimer);
            flashTimer = setTimeout(function () { flashEl.classList.remove('is-on'); }, 90);
        }

        function spawn(x, y, vx, vy, o) {
            if (particles.length >= MAX_PARTICLES) return null;
            var p = {
                x: x, y: y, px: x, py: y, vx: vx, vy: vy,
                color: o.color,
                alpha: 1,
                decay: o.decay || rand(0.012, 0.02),
                drag: o.drag || 0.975,
                gravity: o.gravity === undefined ? 0.05 : o.gravity,
                size: o.size || rand(1.4, 2.6),
                flicker: !!o.flicker,
                crackle: !!o.crackle,
                shed: !!o.shed
            };
            particles.push(p);
            return p;
        }

        function burst(x, y, type, colors) {
            colors = colors || palette;
            type = type || pick(TYPES);
            var base = 6 * scale;
            var c1 = pick(colors);
            var c2 = pick(colors);
            var i, a, s, n;

            glows.push({ x: x, y: y, r: 90 * scale, alpha: 0.9, color: c1 });
            flash(x, y, type === 'willow' ? 0.22 : 0.32);
            sound.boom(type === 'palm' || type === 'double' ? 1.2 : 0.9, panFor(x));

            switch (type) {
                case 'ring':
                    n = 64;
                    var tilt = rand(0.35, 1);
                    var rot = rand(0, Math.PI);
                    for (i = 0; i < n; i++) {
                        a = i / n * Math.PI * 2;
                        var rx = Math.cos(a) * base * 0.9;
                        var ry = Math.sin(a) * base * 0.9 * tilt;
                        spawn(x, y,
                            rx * Math.cos(rot) - ry * Math.sin(rot),
                            rx * Math.sin(rot) + ry * Math.cos(rot),
                            { color: i % 2 ? c1 : c2, gravity: 0.035, size: 2.2 });
                    }
                    break;

                case 'heart':
                    n = 80;
                    for (i = 0; i < n; i++) {
                        var t = i / n * Math.PI * 2;
                        var hx = 16 * Math.pow(Math.sin(t), 3);
                        var hy = -(13 * Math.cos(t) - 5 * Math.cos(2 * t) - 2 * Math.cos(3 * t) - Math.cos(4 * t));
                        spawn(x, y, hx / 16 * base * 0.75, hy / 16 * base * 0.75,
                            { color: i % 3 ? '#ff4d8d' : '#ffffff', gravity: 0.02, drag: 0.965, size: 2.2 });
                    }
                    break;

                case 'willow':
                    n = 80;
                    for (i = 0; i < n; i++) {
                        a = rand(0, Math.PI * 2);
                        s = base * 0.7 * Math.sqrt(Math.random());
                        spawn(x, y, Math.cos(a) * s, Math.sin(a) * s,
                            { color: pick(GOLD), decay: rand(0.005, 0.008), drag: 0.96, gravity: 0.03, size: 1.8, flicker: true });
                    }
                    break;

                case 'palm':
                    n = 14;
                    for (i = 0; i < n; i++) {
                        a = i / n * Math.PI * 2 + rand(-0.1, 0.1);
                        s = base * rand(0.8, 1);
                        spawn(x, y, Math.cos(a) * s, Math.sin(a) * s,
                            { color: c1, decay: 0.009, drag: 0.97, gravity: 0.045, size: 3.4, shed: true });
                    }
                    break;

                case 'double':
                    for (i = 0; i < 70; i++) {
                        a = rand(0, Math.PI * 2);
                        spawn(x, y, Math.cos(a) * base * rand(0.85, 1), Math.sin(a) * base * rand(0.85, 1), { color: c1 });
                    }
                    for (i = 0; i < 45; i++) {
                        a = rand(0, Math.PI * 2);
                        spawn(x, y, Math.cos(a) * base * rand(0.4, 0.5), Math.sin(a) * base * rand(0.4, 0.5), { color: c2, size: 2.4 });
                    }
                    break;

                case 'crackle':
                    n = 75;
                    for (i = 0; i < n; i++) {
                        a = rand(0, Math.PI * 2);
                        s = base * rand(0.45, 1);
                        spawn(x, y, Math.cos(a) * s, Math.sin(a) * s, { color: c1, crackle: true, decay: rand(0.016, 0.022) });
                    }
                    sound.crackle(22, 0.7, panFor(x));
                    break;

                default: // peony
                    n = 95;
                    for (i = 0; i < n; i++) {
                        a = rand(0, Math.PI * 2);
                        s = base * rand(0.55, 1);
                        spawn(x, y, Math.cos(a) * s, Math.sin(a) * s,
                            { color: Math.random() < 0.7 ? c1 : c2, flicker: Math.random() < 0.25 });
                    }
            }
        }

        function launch(tx, ty, type) {
            if (!w) return;
            if (tx === undefined) {
                tx = rand(w * 0.1, w * 0.9);
                ty = rand(h * 0.1, h * 0.42);
            }
            var sx = Math.max(10, Math.min(w - 10, tx + rand(-w * 0.08, w * 0.08)));
            var sy = h + 10;
            var g = 0.09 * scale;
            var rise = Math.max(60, sy - ty);
            var vy = -Math.sqrt(2 * g * rise);
            var frames = -vy / g;

            rockets.push({
                x: sx, y: sy, px: sx, py: sy,
                vx: (tx - sx) / frames,
                vy: vy,
                g: g,
                type: type,
                color: pick(palette)
            });
            sound.whoosh(panFor(sx));
        }

        function barrage(count, interval) {
            for (var i = 0; i < count; i++) {
                setTimeout(function () { launch(); }, i * (interval || 160));
            }
        }

        function scheduleAmbient() {
            clearTimeout(ambientTimer);
            if (!ambientOn) return;
            ambientTimer = setTimeout(function () {
                if (!document.hidden) {
                    launch();
                    if (Math.random() < 0.3) setTimeout(function () { launch(); }, 260);
                }
                scheduleAmbient();
            }, rand(1300, 2500));
        }

        function frame(now) {
            raf = requestAnimationFrame(frame);
            var dt = last ? Math.min(now - last, 50) : 16.67;
            last = now;
            var k = dt / 16.67;

            if (!rockets.length && !particles.length && !glows.length) {
                ctx.clearRect(0, 0, w, h);
                drawMirror();
                return;
            }

            // Fade the previous frame to leave light trails
            ctx.globalCompositeOperation = 'destination-out';
            ctx.fillStyle = 'rgba(0,0,0,' + Math.min(0.5, 0.2 * k) + ')';
            ctx.fillRect(0, 0, w, h);
            ctx.globalCompositeOperation = 'lighter';
            ctx.lineCap = 'round';

            var i, p;

            for (i = glows.length - 1; i >= 0; i--) {
                var gl = glows[i];
                gl.alpha -= 0.06 * k;
                if (gl.alpha <= 0) { glows.splice(i, 1); continue; }
                var grad = ctx.createRadialGradient(gl.x, gl.y, 0, gl.x, gl.y, gl.r);
                grad.addColorStop(0, hexToRgba('#ffffff', gl.alpha * 0.5));
                grad.addColorStop(0.3, hexToRgba(gl.color, gl.alpha * 0.25));
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.globalAlpha = 1;
                ctx.fillStyle = grad;
                ctx.fillRect(gl.x - gl.r, gl.y - gl.r, gl.r * 2, gl.r * 2);
            }

            for (i = rockets.length - 1; i >= 0; i--) {
                var r = rockets[i];
                r.px = r.x;
                r.py = r.y;
                r.vy += r.g * k;
                r.x += r.vx * k;
                r.y += r.vy * k;

                ctx.globalAlpha = 1;
                ctx.strokeStyle = '#fff6d6';
                ctx.lineWidth = 2.4;
                ctx.beginPath();
                ctx.moveTo(r.px, r.py);
                ctx.lineTo(r.x, r.y);
                ctx.stroke();

                spawn(r.x, r.y, rand(-0.4, 0.4), rand(0.4, 1.2),
                    { color: '#ffb347', decay: 0.05, gravity: 0.02, size: 1.3 });

                if (r.vy >= 0) {
                    rockets.splice(i, 1);
                    burst(r.x, r.y, r.type);
                }
            }

            for (i = particles.length - 1; i >= 0; i--) {
                p = particles[i];
                p.px = p.x;
                p.py = p.y;
                var drag = Math.pow(p.drag, k);
                p.vx *= drag;
                p.vy = p.vy * drag + p.gravity * k;
                p.x += p.vx * k;
                p.y += p.vy * k;
                p.alpha -= p.decay * k;

                if (p.crackle && p.alpha < 0.35) {
                    p.crackle = false;
                    for (var c = 0; c < 3; c++) {
                        spawn(p.x, p.y, rand(-1.6, 1.6), rand(-1.6, 1.6),
                            { color: '#ffffff', decay: 0.08, gravity: 0, size: 1.4 });
                    }
                }

                if (p.shed && Math.random() < 0.5 * k) {
                    spawn(p.x, p.y, rand(-0.3, 0.3), rand(0, 0.6),
                        { color: pick(GOLD), decay: 0.035, gravity: 0.03, size: 1.2, flicker: true });
                }

                if (p.alpha <= 0) {
                    particles.splice(i, 1);
                    continue;
                }

                ctx.globalAlpha = p.flicker && Math.random() < 0.45 ? p.alpha * 0.25 : p.alpha;
                ctx.strokeStyle = p.color;
                ctx.lineWidth = p.size;
                ctx.beginPath();
                ctx.moveTo(p.px, p.py);
                ctx.lineTo(p.x, p.y);
                ctx.stroke();
            }

            ctx.globalAlpha = 1;
            drawMirror();
        }

        /* Copy the slice of sky behind an element onto that element's own canvas */
        var mirror = null;

        function drawMirror() {
            if (!mirror) return;
            var r = mirror.el.getBoundingClientRect();
            var mw = Math.round(r.width * dpr);
            var mh = Math.round(r.height * dpr);
            if (mirror.canvas.width !== mw || mirror.canvas.height !== mh) {
                mirror.canvas.width = mw;
                mirror.canvas.height = mh;
            }
            mirror.ctx.clearRect(0, 0, mw, mh);
            if (mw < 1 || mh < 1) return;
            mirror.ctx.drawImage(canvas, r.left * dpr, r.top * dpr, mw, mh, 0, 0, mw, mh);
        }

        resize();
        window.addEventListener('resize', resize);
        raf = requestAnimationFrame(frame);

        return {
            launch: launch,
            burst: burst,
            barrage: barrage,
            setMirror: function (mirrorCanvas, el) {
                var mctx = mirrorCanvas.getContext('2d');
                mirror = mctx ? { canvas: mirrorCanvas, ctx: mctx, el: el } : null;
            },
            startAmbient: function () {
                ambientOn = true;
                scheduleAmbient();
            },
            stopAmbient: function () {
                ambientOn = false;
                clearTimeout(ambientTimer);
            },
            destroy: function () {
                ambientOn = false;
                clearTimeout(ambientTimer);
                clearTimeout(flashTimer);
                cancelAnimationFrame(raf);
                window.removeEventListener('resize', resize);
                rockets.length = 0;
                particles.length = 0;
                glows.length = 0;
                ctx.clearRect(0, 0, w, h);
            }
        };
    }

    /* ---------- Split-flap digit ---------- */

    function createFlip(el) {
        var spans = {
            top: el.querySelector('.tn-flip__top span'),
            bottom: el.querySelector('.tn-flip__bottom span'),
            flapTop: el.querySelector('.tn-flip__flap-top span'),
            flapBottom: el.querySelector('.tn-flip__flap-bottom span')
        };
        var current = null;
        var timer = 0;

        function setAll(value) {
            spans.top.textContent = value;
            spans.bottom.textContent = value;
            spans.flapTop.textContent = value;
            spans.flapBottom.textContent = value;
        }

        return function set(value, animated) {
            if (value === current) return;
            var previous = current === null ? value : current;
            current = value;
            clearTimeout(timer);
            if (!animated) {
                el.classList.remove('is-flipping');
                setAll(value);
                return;
            }
            spans.top.textContent = value;
            spans.flapTop.textContent = previous;
            spans.bottom.textContent = previous;
            spans.flapBottom.textContent = value;
            el.classList.remove('is-flipping');
            void el.offsetWidth;
            el.classList.add('is-flipping');
            timer = setTimeout(function () {
                el.classList.remove('is-flipping');
                setAll(value);
            }, 600);
        };
    }

    /* ---------- Dialog Construction & Lifecycle ---------- */

    function createPopup(root, match, today) {
        var ev = match.event;
        var gsap = window.gsap;
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var animate = !!gsap && !reduceMotion;
        var palette = ev.palette;

        var backdrop = root.querySelector('.tn-gift-popup__backdrop');
        var giftStage = document.getElementById('tnGiftStage');
        var giftBtn = document.getElementById('tnGiftBtn');
        var giftLid = document.getElementById('tnGiftLid');
        var giftBody = document.getElementById('tnGiftBody');
        var card = document.getElementById('tnCard');
        var canvas = document.getElementById('tnSky');
        var flashEl = document.getElementById('tnFlash');
        var img = document.getElementById('tnCardImg');
        var burstBtn = document.getElementById('tnBurstBtn');
        var soundBtn = document.getElementById('tnSoundBtn');

        function field(name) {
            return root.querySelector('[data-vt-event-field="' + name + '"]');
        }

        /* Theme */
        root.style.setProperty('--tn-accent', ev.accent);
        root.style.setProperty('--tn-accent-light', ev.accentLight);
        root.style.setProperty('--tn-accent-dark', darken(ev.accent, 0.4));
        root.style.setProperty('--tn-accent-glow', hexToRgba(ev.accent, 0.45));
        root.style.setProperty('--tn-ribbon', ev.ribbon);

        /* Artwork */
        var imgBase = root.getAttribute('data-img-base') || '/images/shared/event-popup';
        if (img && ev.image) {
            img.src = imgBase + '/' + ev.image;
            img.alt = ev.label + ' festive artwork';
        }

        /* Copy */
        var mainTitle = resolve(ev.titleMain, match.date);
        field('giftTitle').textContent = resolve(ev.giftTitle, match.date);
        field('dateLine').textContent = formatDate(match.date, { day: '2-digit', month: 'short' });
        field('tag').textContent = ev.tag;
        field('emblem').textContent = ev.emblem;
        field('edition').textContent = match.date.slice(0, 4) + ' Festive Edition';
        field('titleSub').textContent = ev.titleSub;
        field('text').textContent = ev.text;
        field('actionIcon').textContent = ev.actionIcon;
        field('actionText').textContent = ev.actionLabel;
        field('cta').href = root.getAttribute('data-cta-url');

        /* Festival offer: revealed in the gift burst, then kept on the card as a seal */
        var offerBurst = document.getElementById('tnOfferBurst');
        if (ev.offer) {
            field('offerValue').textContent = ev.offer.value;
            field('offerLabel').textContent = ev.offer.label;
            field('offerSub').textContent = ev.offer.sub;
            field('offerSealValue').textContent = ev.offer.value;
            field('offerSealLabel').textContent = ev.offer.label;
            var seal = field('offerSeal');
            seal.hidden = false;
            seal.setAttribute('role', 'img');
            seal.setAttribute('aria-label', ev.offer.value + ' ' + ev.offer.label + ' - ' + ev.offer.sub);
            if (ev.offer.line) {
                field('offerLineText').textContent = ev.offer.line;
                field('offerLine').hidden = false;
            }
        }
        document.getElementById('tnCardTitle').setAttribute('aria-label', ev.titleSub + ' ' + mainTitle);

        /* Title split into letters for the drop-in; words stay unbroken so the sheen overlay wraps the same way */
        var titleMainEl = field('titleMain');
        var letters = [];
        titleMainEl.setAttribute('data-text', mainTitle);
        titleMainEl.classList.toggle('is-long', mainTitle.length > 14);
        mainTitle.split(' ').forEach(function (word, w) {
            if (w > 0) titleMainEl.appendChild(document.createTextNode(' '));
            var wordEl = document.createElement('span');
            wordEl.className = 'tn-word';
            Array.from(word).forEach(function (ch) {
                var span = document.createElement('span');
                span.className = 'tn-letter';
                span.textContent = ch;
                wordEl.appendChild(span);
                letters.push(span);
            });
            titleMainEl.appendChild(wordEl);
        });

        /* Upcoming festivals strip (excluding the one on screen) */
        var list = root.querySelector('.tn-gift-popup__strip-list');
        list.innerHTML = '';
        EVENTS.filter(function (item) { return item.id !== ev.id; }).map(function (item) {
            return { event: item, date: nextDate(item, today) };
        }).sort(function (a, b) { return a.date < b.date ? -1 : 1; }).slice(0, 3).forEach(function (item) {
            var li = document.createElement('li');
            var when = document.createElement('b');
            when.textContent = formatDate(item.date, { day: 'numeric', month: 'short' });
            li.appendChild(when);
            li.appendChild(document.createTextNode(item.event.label));
            list.appendChild(li);
        });

        /* Countdown to midnight IST */
        var target = indiaMidnight(match.date);
        var countdownEl = field('countdown');
        var todayEl = field('today');
        var flips = {};
        countdownEl.querySelectorAll('.tn-flip').forEach(function (el) {
            flips[el.getAttribute('data-unit')] = createFlip(el);
        });
        var tickTimer = 0;

        function pad(n) { return n < 10 ? '0' + n : String(n); }

        function tick(animated) {
            var diff = target - Date.now();
            if (diff <= 0) {
                countdownEl.hidden = true;
                todayEl.hidden = false;
                todayEl.textContent = match.date === today ? 'The celebrations are on today!' : 'Festive greetings from Team Trionova';
                clearInterval(tickTimer);
                return;
            }
            var s = Math.floor(diff / 1000);
            var flipAnimated = animated && !reduceMotion;
            flips.days(pad(Math.floor(s / 86400)), flipAnimated);
            flips.hours(pad(Math.floor(s % 86400 / 3600)), flipAnimated);
            flips.mins(pad(Math.floor(s % 3600 / 60)), flipAnimated);
            flips.secs(pad(s % 60), flipAnimated);
        }

        tick(false);

        /* Sound */
        var sound = createSound(storageGet(SOUND_KEY) !== '0');

        function syncSoundBtn() {
            var on = sound.isEnabled();
            soundBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
            soundBtn.setAttribute('aria-label', on ? 'Mute sound' : 'Turn sound on');
        }

        syncSoundBtn();
        soundBtn.addEventListener('click', function () {
            sound.setEnabled(!sound.isEnabled());
            storageSet(SOUND_KEY, sound.isEnabled() ? '1' : '0');
            syncSoundBtn();
        });

        var sky = null;
        var opened = false;
        var stageCard = false;

        function setStage(stage) {
            stageCard = stage === 'card';
            root.setAttribute('data-stage', stage);
        }

        function centerOf(el) {
            var r = el.getBoundingClientRect();
            return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
        }

        /* Scale the card down on short screens instead of letting it scroll */
        var cardStage = root.querySelector('.tn-gift-popup__card-stage');

        function fitCard() {
            if (!stageCard) return;
            var ratio = Math.min(1, window.innerHeight / cardStage.offsetHeight);
            cardStage.style.transform = ratio < 1 ? 'scale(' + ratio.toFixed(3) + ')' : '';
        }

        /* Card entrance */
        function revealCard() {
            setStage('card');
            fitCard();
            window.addEventListener('resize', fitCard);
            if (sky) sky.setMirror(document.getElementById('tnCardSparks'), card);
            card.focus({ preventScroll: true });
            tickTimer = setInterval(function () { tick(true); }, 1000);
            sound.chime();

            if (!animate) return;

            gsap.timeline({ defaults: { ease: 'power3.out' } })
                .fromTo(card,
                    { opacity: 0, scale: 0.6, y: 60, rotationX: 24 },
                    { opacity: 1, scale: 1, y: 0, rotationX: 0, duration: 1, ease: 'back.out(1.4)' })
                .from('.tn-card__media', { opacity: 0, scale: 1.15, duration: 1.2, ease: 'power2.out' }, 0)
                .from('.tn-card__panel', { opacity: 0, y: 40, scale: 0.92, duration: 0.8, ease: 'back.out(1.6)' }, 0.25)
                .from('.tn-card__corner', { opacity: 0, x: -16, duration: 0.5, stagger: 0.1 }, 0.5)
                .from('.tn-card__emblem', { scale: 0, rotation: -40, opacity: 0, duration: 0.7, ease: 'back.out(2.6)' }, 0.5)
                .from('.tn-card__seal', { scale: 0, rotation: -120, opacity: 0, duration: 0.8, ease: 'back.out(2.8)' }, 0.55)
                .from('.tn-card__edition', { opacity: 0, letterSpacing: '0.6em', duration: 0.7 }, 0.6)
                .from('.tn-card__title-sub', { y: 14, opacity: 0, duration: 0.5 }, 0.7)
                .from(letters, {
                    y: -70, opacity: 0, rotationX: -100, scale: 1.5,
                    duration: 0.75, ease: 'back.out(2.4)', stagger: 0.045
                }, 0.8)
                .from('.tn-card__text', { y: 12, opacity: 0, duration: 0.5 }, '-=0.45')
                .from('.tn-card__offer', { scale: 0.6, opacity: 0, duration: 0.6, ease: 'back.out(2.4)' }, '-=0.25')
                .from('.tn-flip', { rotationX: -95, opacity: 0, transformOrigin: '50% 0%', duration: 0.55, stagger: 0.08, ease: 'back.out(1.8)' }, '-=0.3')
                .from('.tn-card__actions', { y: 16, opacity: 0, duration: 0.5, ease: 'back.out(2)' }, '-=0.3')
                .from('.tn-card__signoff', { opacity: 0, y: 8, duration: 0.5 }, '-=0.2')
                .from('.tn-gift-popup__strip', { opacity: 0, y: 12, duration: 0.5 }, '-=0.3');
        }

        /* Gift opening sequence */
        function openGift() {
            if (opened) return;
            opened = true;
            sound.unlock();
            sound.fuse();
            giftBtn.classList.remove('is-idle');
            giftBtn.classList.add('is-opening');
            var c = centerOf(giftBtn);

            function explode() {
                sky.burst(c.x, c.y - 30, 'double');
                sky.burst(c.x, c.y - 30, 'ring');
                setTimeout(function () { sky.burst(c.x - 140 * Math.random() - 40, c.y - 120, 'crackle'); }, 220);
                setTimeout(function () { sky.burst(c.x + 140 * Math.random() + 40, c.y - 140, 'peony'); }, 380);
            }

            function afterReveal() {
                sky.barrage(5, 220);
                sky.startAmbient();
            }

            // The offer number bursts out of the gift together with the crackers
            function showOffer() {
                if (!ev.offer) return;
                offerBurst.style.setProperty('--ox', c.x + 'px');
                offerBurst.style.setProperty('--oy', (c.y - 20) + 'px');
                offerBurst.classList.add('is-on');
                // GSAP owns the centring transform (x/y reset so the CSS translate isn't applied twice)
                gsap.set(offerBurst, { x: 0, y: 0, xPercent: -50, yPercent: -50 });
                gsap.timeline()
                    .fromTo(offerBurst,
                        { opacity: 0, scale: 0.15, rotation: -16 },
                        { opacity: 1, scale: 1, rotation: 0, duration: 0.85, ease: 'back.out(2.4)' })
                    .from('.tn-offer-burst__value', { scale: 1.6, duration: 0.6, ease: 'power3.out' }, 0)
                    .from('.tn-offer-burst__label', { y: 18, opacity: 0, letterSpacing: '1em', duration: 0.6 }, 0.25)
                    .from('.tn-offer-burst__sub', { y: 14, opacity: 0, duration: 0.5 }, 0.45);
                var gold = [ev.accentLight, ev.accent, '#ffffff'];
                setTimeout(function () { sky.burst(c.x, c.y - 20, 'ring', gold); }, 120);
                setTimeout(function () { sky.burst(c.x - 220, c.y - 60, 'peony', gold); }, 520);
                setTimeout(function () { sky.burst(c.x + 220, c.y - 80, 'crackle', gold); }, 700);
            }

            function hideOffer() {
                if (!ev.offer) return;
                gsap.to(offerBurst, {
                    opacity: 0, scale: 0.3, y: -80, duration: 0.45, ease: 'power2.in',
                    onComplete: function () { offerBurst.classList.remove('is-on'); }
                });
            }

            if (!animate) {
                explode();
                revealCard();
                afterReveal();
                return;
            }

            gsap.killTweensOf(giftBtn);
            gsap.timeline()
                .to(giftBtn, {
                    keyframes: [
                        { rotation: -9, scale: 1.06, duration: 0.08 },
                        { rotation: 9, duration: 0.08 },
                        { rotation: -11, scale: 1.1, duration: 0.08 },
                        { rotation: 11, duration: 0.08 },
                        { rotation: -6, scale: 0.92, duration: 0.08 },
                        { rotation: 0, scale: 1.12, duration: 0.12 }
                    ]
                })
                .add(explode)
                .add(showOffer, '<')
                .to(giftLid, { y: -320, x: 90, rotation: 40, opacity: 0, duration: 0.9, ease: 'power2.out' })
                .to(giftBody, { scale: 1.35, opacity: 0, duration: 0.45, ease: 'power2.in' }, '<')
                .to(['.tn-gift__rays', '.tn-gift__halo', '.tn-gift__orbit', '.tn-gift__shadow'], { scale: 2.2, opacity: 0, duration: 0.6 }, '<')
                .to(['.tn-gift-popup__gift-eyebrow', '.tn-gift-popup__gift-title', '.tn-gift-popup__gift-cta'], { y: -20, opacity: 0, duration: 0.35, stagger: 0.05 }, '<')
                .to(giftStage, { x: 6, duration: 0.05, repeat: 5, yoyo: true, ease: 'none', clearProps: 'x' }, '<')
                .add(ev.offer ? hideOffer : function () {}, ev.offer ? '+=1' : '+=0')
                .add(revealCard, ev.offer ? '+=0.2' : '-=0.2')
                .add(afterReveal, '+=0.6');
        }

        giftBtn.addEventListener('click', openGift);

        /* Burst button */
        var lastBarrage = 0;
        var labelTimer = 0;
        burstBtn.addEventListener('click', function () {
            sound.unlock();
            var now = Date.now();
            if (now - lastBarrage < 700) return;
            lastBarrage = now;
            sky.barrage(7, 140);
            burstBtn.classList.remove('is-popped');
            void burstBtn.offsetWidth;
            burstBtn.classList.add('is-popped');
            field('actionText').textContent = ev.actionDone;
            clearTimeout(labelTimer);
            labelTimer = setTimeout(function () { field('actionText').textContent = 'Burst Again'; }, 2600);
        });

        /* Tap the sky to launch a rocket */
        root.addEventListener('click', function (e) {
            if (!sky || e.target.closest('button, a, .tn-card')) return;
            sound.unlock();
            sky.launch(e.clientX, e.clientY);
        });

        // Wake the audio engine on the very first press/key inside the popup, so it is already
        // running by the time the gift bursts (pointerdown fires before the click that opens it)
        ['pointerdown', 'keydown', 'touchstart'].forEach(function (type) {
            root.addEventListener(type, function () { sound.unlock(); }, { passive: true });
        });

        /* Gentle tilt (desktop) */
        if (animate && window.matchMedia('(pointer: fine)').matches) {
            card.addEventListener('mousemove', function (e) {
                var r = card.getBoundingClientRect();
                gsap.to(card, {
                    rotationY: ((e.clientX - r.left) / r.width - 0.5) * 5,
                    rotationX: -((e.clientY - r.top) / r.height - 0.5) * 5,
                    duration: 0.6, ease: 'power2.out', overwrite: 'auto'
                });
            });
            card.addEventListener('mouseleave', function () {
                gsap.to(card, { rotationY: 0, rotationX: 0, duration: 0.8, ease: 'power3.out', overwrite: 'auto' });
            });
        }

        /* Focus trap & Escape */
        var lastFocus = null;

        function onKeydown(e) {
            if (e.key === 'Escape') {
                close();
                return;
            }
            if (e.key !== 'Tab') return;
            var items = Array.prototype.filter.call(
                root.querySelectorAll('a[href], button:not([disabled])'),
                function (el) { return el.offsetParent !== null; }
            );
            if (!items.length) return;
            var first = items[0];
            var lastItem = items[items.length - 1];
            if (e.shiftKey && (document.activeElement === first || document.activeElement === card)) {
                e.preventDefault();
                lastItem.focus();
            } else if (!e.shiftKey && document.activeElement === lastItem) {
                e.preventDefault();
                first.focus();
            }
        }

        var isOpen = false;
        var closing = false;

        function open() {
            if (isOpen) return;
            if (document.hidden) {
                document.addEventListener('visibilitychange', function retry() {
                    document.removeEventListener('visibilitychange', retry);
                    setTimeout(open, 600);
                });
                return;
            }
            if (document.body.classList.contains('modal-open')) {
                setTimeout(open, 4000);
                return;
            }

            isOpen = true;
            closing = false;
            lastFocus = document.activeElement;
            root.hidden = false;
            document.documentElement.classList.add('vt-event-popup-open');
            document.addEventListener('keydown', onKeydown);
            storageSet(seenKey(match), '1');
            sky = createSky(canvas, flashEl, sound, palette);

            // Reduced motion skips the gift and goes straight to the card
            if (reduceMotion) {
                backdrop.style.opacity = '1';
                revealCard();
                return;
            }

            setStage('gift');
            giftBtn.focus({ preventScroll: true });

            if (animate) {
                gsap.timeline({
                    defaults: { ease: 'power3.out' },
                    onComplete: function () {
                        if (opened) return;
                        gsap.set(giftBtn, { clearProps: 'transform' });
                        giftBtn.classList.add('is-idle');
                    }
                })
                    .to(backdrop, { opacity: 1, duration: 0.6 })
                    .from(giftBtn, { scale: 0, rotation: -30, duration: 0.9, ease: 'back.out(1.8)' }, '-=0.25')
                    .from(['.tn-gift-popup__gift-eyebrow', '.tn-gift-popup__gift-title'], { y: 20, opacity: 0, duration: 0.5, stagger: 0.1 }, '-=0.6')
                    .from('.tn-gift-popup__gift-cta', { y: 14, opacity: 0, duration: 0.45 }, '-=0.25')
                    .from('.tn-gift-popup__controls', { opacity: 0, duration: 0.4 }, '-=0.3');
            } else {
                backdrop.style.opacity = '1';
                giftBtn.classList.add('is-idle');
            }

            // A few quiet rockets while the gift waits
            setTimeout(function () {
                if (isOpen && !opened) sky.launch(window.innerWidth * 0.2, window.innerHeight * 0.25);
            }, 900);
            setTimeout(function () {
                if (isOpen && !opened) sky.launch(window.innerWidth * 0.8, window.innerHeight * 0.2);
            }, 1700);
        }

        function finish() {
            isOpen = false;
            root.hidden = true;
            if (sky) sky.destroy();
            sky = null;
            sound.destroy();
            if (animate) gsap.killTweensOf([card, backdrop, giftBtn, root]);

            // Reset so the popup can be opened again (e.g. from the announcement bar) with a fresh gift
            opened = false;
            stageCard = false;
            giftBtn.classList.remove('is-opening', 'is-idle');
            offerBurst.classList.remove('is-on');
            if (gsap) {
                var animated = [giftBtn, giftLid, giftBody, giftStage, cardStage, card, backdrop, canvas, offerBurst]
                    .concat(Array.prototype.slice.call(root.querySelectorAll(
                        '.tn-gift__rays, .tn-gift__halo, .tn-gift__orbit, .tn-gift__shadow, ' +
                        '.tn-gift-popup__gift-eyebrow, .tn-gift-popup__gift-title, .tn-gift-popup__gift-cta')));
                gsap.killTweensOf(animated);
                gsap.set(animated, { clearProps: 'all' });
            }

            document.documentElement.classList.remove('vt-event-popup-open');
            document.removeEventListener('keydown', onKeydown);
            window.removeEventListener('resize', fitCard);
            clearInterval(tickTimer);
            clearTimeout(labelTimer);
            if (lastFocus && typeof lastFocus.focus === 'function') {
                // preventScroll: focusing a button inside the announcement bar's clipped track
                // must not scroll that track and push its slides out of view
                try { lastFocus.focus({ preventScroll: true }); } catch (e) { }
            }
            document.dispatchEvent(new CustomEvent('tn:event-popup-closed'));
        }

        function close() {
            if (!isOpen || closing) return;
            closing = true;
            if (sky) sky.stopAmbient();
            if (!animate) {
                finish();
                return;
            }
            gsap.timeline({ onComplete: finish })
                .to(stageCard ? cardStage : giftStage, { y: 40, opacity: 0, scale: 0.92, duration: 0.35, ease: 'power2.in' })
                .to([backdrop, canvas], { opacity: 0, duration: 0.3 }, '-=0.15');
        }

        root.querySelectorAll('[data-vt-event-close]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                close();
            });
        });

        return { open: open };
    }

    /* ---------- Rotating Announcement Bar ---------- */

    var BAR_INTERVAL = 6500;

    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (text) node.textContent = text;
        return node;
    }

    function upcomingAfter(match, today, count) {
        var afterDate = match ? (addDays(match.date, 1) > today ? addDays(match.date, 1) : today) : today;
        return EVENTS
            .filter(function (ev) { return !match || ev.id !== match.event.id; })
            .map(function (ev) { return { event: ev, date: nextDate(ev, afterDate) }; })
            .sort(function (a, b) { return a.date < b.date ? -1 : 1; })
            .slice(0, count || 1);
    }

    function countdownLabel(date, today) {
        var diff = indiaMidnight(date) - Date.now();
        if (diff <= 0) return date === today ? 'Today!' : '';
        var s = Math.floor(diff / 1000);
        var pad = function (n) { return n < 10 ? '0' + n : String(n); };
        return pad(Math.floor(s / 86400)) + 'd ' + pad(Math.floor(s % 86400 / 3600)) + 'h ' +
            pad(Math.floor(s % 3600 / 60)) + 'm ' + pad(s % 60) + 's';
    }

    /* Turns the header's static announcement into a rotator:
       [original message] -> [live event greeting] -> [up next]. */
    function initAnnouncementBar(active, today, popup) {
        var bar = document.getElementById('announcementBar');
        if (!bar) return;

        // Closing hides the bar for this page view only; it comes back on the next load
        var closeBtn = bar.querySelector('.announcement-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                bar.style.display = 'none';
            });
        }

        var original = bar.querySelector('.announcement-content');
        if (!original) return;

        var items = [];
        if (active) {
            items.push({ kind: 'now', event: active.event, date: active.date });
        }
        var upcoming = upcomingAfter(active, today, active ? 1 : 2);
        upcoming.forEach(function (up) {
            items.push({ kind: 'next', event: up.event, date: up.date });
        });

        if (!items.length) return;

        var wrap = el('div', 'vt-ann');
        var track = el('div', 'vt-ann__track');
        var progress = el('span', 'vt-ann__progress');
        progress.setAttribute('aria-hidden', 'true');
        original.parentNode.insertBefore(wrap, original);
        wrap.appendChild(track);
        bar.appendChild(progress);
        bar.classList.add('vt-ann-host');
        bar.style.setProperty('--vt-ann-interval', BAR_INTERVAL + 'ms');

        var slides = [];
        var first = el('div', 'vt-ann__slide');
        first.appendChild(original);
        track.appendChild(first);
        slides.push({ node: first, accent: '#38bdf8' });

        var counters = [];
        items.forEach(function (item) {
            var slide = el('div', 'vt-ann__slide');
            slide.style.setProperty('--vt-ann-accent', item.event.accent);

            var badgeText = item.kind === 'now'
                ? (item.event.announcementBadge || item.event.label)
                : (item.event.announcementBadgeNext || 'Up next');

            var badge = el('span', 'vt-ann__badge');
            badge.appendChild(el('span', 'vt-ann__pulse'));
            badge.appendChild(document.createTextNode(badgeText));
            slide.appendChild(badge);

            var defaultNowText = (item.event.emblem || '✨') + ' Happy ' + item.event.label + ' from Team Trionova!';
            var defaultNextText = (item.event.emblem || '✨') + ' ' + item.event.label + ' · ' + formatDate(item.date, { day: 'numeric', month: 'short' });

            var textContent = item.kind === 'now'
                ? (item.event.announcementText || defaultNowText)
                : (item.event.announcementNext || defaultNextText);
            slide.appendChild(el('span', 'vt-ann__text', textContent));

            var count = el('span', 'vt-ann__count');
            slide.appendChild(count);
            counters.push({ node: count, date: item.date });

            if (item.kind === 'now' && popup) {
                var link = el('button', 'vt-ann__link');
                link.type = 'button';
                link.appendChild(document.createTextNode(item.event.announcementCta || 'See greeting'));
                var arrow = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                arrow.setAttribute('width', '12');
                arrow.setAttribute('height', '12');
                arrow.setAttribute('viewBox', '0 0 24 24');
                arrow.setAttribute('fill', 'none');
                arrow.setAttribute('stroke', 'currentColor');
                arrow.setAttribute('stroke-width', '2.2');
                arrow.setAttribute('stroke-linecap', 'round');
                arrow.setAttribute('stroke-linejoin', 'round');
                var line1 = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                line1.setAttribute('x1', '5');
                line1.setAttribute('y1', '12');
                line1.setAttribute('x2', '19');
                line1.setAttribute('y2', '12');
                var poly1 = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
                poly1.setAttribute('points', '12 5 19 12 12 19');
                arrow.appendChild(line1);
                arrow.appendChild(poly1);
                link.appendChild(arrow);
                link.addEventListener('click', function () { popup.open(); });
                slide.appendChild(link);
            }

            track.appendChild(slide);
            slides.push({ node: slide, accent: item.event.accent });
        });

        function updateCounters() {
            counters.forEach(function (c) {
                var label = countdownLabel(c.date, today);
                c.node.textContent = label;
                c.node.hidden = !label;
            });
        }
        updateCounters();
        setInterval(updateCounters, 1000);

        var index = 0;

        function show(i) {
            var prev = slides[index];
            index = i;
            var current = slides[index];
            if (prev !== current) {
                prev.node.classList.remove('is-active');
                prev.node.classList.add('is-leaving');
                setTimeout(function () {
                    if (prev !== slides[index]) prev.node.classList.remove('is-leaving');
                }, 800);
            }
            current.node.classList.remove('is-leaving');
            current.node.classList.add('is-active');
            bar.style.setProperty('--vt-ann-accent', current.accent);
            progress.classList.remove('is-running');
            void progress.offsetWidth;
            progress.classList.add('is-running');
        }

        progress.addEventListener('animationend', function () {
            show((index + 1) % slides.length);
        });

        // The track clips its slides, so it must never be scrolled (focus can do that)
        [bar, wrap, track].forEach(function (node) {
            node.addEventListener('scroll', function () {
                node.scrollTop = 0;
                node.scrollLeft = 0;
            });
        });

        // After the popup closes, make sure exactly the current slide is showing and the timer runs
        document.addEventListener('tn:event-popup-closed', function () {
            [bar, wrap, track].forEach(function (node) {
                node.scrollTop = 0;
                node.scrollLeft = 0;
            });
            slides.forEach(function (s, i) {
                s.node.classList.toggle('is-active', i === index);
                if (i === index) s.node.classList.remove('is-leaving');
            });
            progress.classList.remove('is-running');
            void progress.offsetWidth;
            progress.classList.add('is-running');
        });

        show(active ? 1 : 0);
    }

    /* ---------- Initialization ---------- */

    function init() {
        var root = document.getElementById('vtEventPopup');
        var today = todayInIndia();
        var prevId = previewId();
        var match = prevId ? findById(prevId, today) : findActive(today);
        var active = findActive(today);

        var popup = null;
        if (root && match) {
            popup = createPopup(root, match, today);
            if (prevId || storageGet(seenKey(match)) !== '1') {
                setTimeout(popup.open, prevId ? 250 : SHOW_DELAY);
            }
        }

        initAnnouncementBar(active || (prevId && match ? match : null), today, popup);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
