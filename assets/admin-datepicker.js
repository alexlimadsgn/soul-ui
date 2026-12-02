/**
 * Soul UI — Calendário para input[type=date]
 * A janela nativa do navegador não aceita CSS, então abrimos um calendário
 * no estilo shadcn. O campo continua sendo o input nativo (valor yyyy-mm-dd,
 * min/max, eventos input/change), então formulários e scripts de temas seguem iguais.
 * Use data-native-picker no input para manter o calendário do navegador.
 */
(function () {
    'use strict';

    if (window.matchMedia && !window.matchMedia('(pointer: fine)').matches) return; // toque: nativo

    var MONTHS = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    var DAYS = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'];
    var CHEV_L = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
    var CHEV_R = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';

    var pop = null, input = null, view = null;

    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function iso(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }
    function parse(v) {
        var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || '');
        return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null;
    }

    function eligible(el) {
        return el && el.tagName === 'INPUT' && el.type === 'date' && !el.disabled && !el.readOnly && !el.hasAttribute('data-native-picker');
    }

    function render() {
        var sel = parse(input.value), today = iso(new Date());
        var min = input.min || '', max = input.max || '';
        var y = view.getFullYear(), m = view.getMonth();
        var first = new Date(y, m, 1), start = new Date(y, m, 1 - first.getDay());

        var html = '<div class="wn-dp-head">' +
            '<button type="button" class="wn-dp-nav" data-nav="-1" aria-label="Mês anterior">' + CHEV_L + '</button>' +
            '<span class="wn-dp-title">' + MONTHS[m] + ' ' + y + '</span>' +
            '<button type="button" class="wn-dp-nav" data-nav="1" aria-label="Próximo mês">' + CHEV_R + '</button></div>' +
            '<div class="wn-dp-grid" role="grid">';
        DAYS.forEach(function (d) { html += '<span class="wn-dp-dow">' + d + '</span>'; });
        for (var i = 0; i < 42; i++) {
            var d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
            var v = iso(d);
            var cls = 'wn-dp-day';
            if (d.getMonth() !== m) cls += ' is-out';
            if (v === today) cls += ' is-today';
            if (sel && v === iso(sel)) cls += ' is-selected';
            var off = (min && v < min) || (max && v > max);
            html += '<button type="button" class="' + cls + '" data-date="' + v + '"' + (off ? ' disabled' : '') + ' tabindex="-1">' + d.getDate() + '</button>';
        }
        html += '</div><div class="wn-dp-foot"><button type="button" class="wn-dp-link" data-act="clear">Limpar</button>' +
            '<button type="button" class="wn-dp-link" data-act="today">Hoje</button></div>';
        pop.innerHTML = html;
    }

    function position() {
        var r = input.getBoundingClientRect();
        var ph = pop.offsetHeight, pw = pop.offsetWidth;
        var top = r.bottom + 6;
        if (top + ph > window.innerHeight - 8 && r.top - ph - 6 > 8) top = r.top - ph - 6;
        var left = Math.min(r.left, window.innerWidth - pw - 8);
        pop.style.top = top + 'px';
        pop.style.left = Math.max(8, left) + 'px';
    }

    function open(el) {
        if (input === el && pop) return;
        close();
        input = el;
        view = parse(el.value) || new Date();
        view = new Date(view.getFullYear(), view.getMonth(), 1);
        pop = document.createElement('div');
        pop.className = 'wn-dp';
        pop.setAttribute('role', 'dialog');
        document.body.appendChild(pop);
        render();
        position();
    }

    function close() {
        if (pop) pop.remove();
        pop = null; input = null;
    }

    function set(v) {
        input.value = v;
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    // Abre ao clicar no campo (o ícone nativo fica oculto por CSS).
    document.addEventListener('click', function (e) {
        var el = e.target;
        if (eligible(el)) {
            e.preventDefault(); // evita a janela nativa no Chrome
            open(el);
            return;
        }
        if (!pop || pop.contains(el)) return;
        close();
    }, true);

    document.addEventListener('mousedown', function (e) {
        if (!pop || !pop.contains(e.target)) return;
        e.preventDefault(); // mantém o foco no campo
        var nav = e.target.closest('[data-nav]');
        if (nav) { view = new Date(view.getFullYear(), view.getMonth() + (+nav.getAttribute('data-nav')), 1); render(); return; }
        var day = e.target.closest('[data-date]');
        if (day && !day.disabled) { set(day.getAttribute('data-date')); close(); return; }
        var act = e.target.closest('[data-act]');
        if (act) { set(act.getAttribute('data-act') === 'today' ? iso(new Date()) : ''); close(); }
    });

    document.addEventListener('keydown', function (e) {
        if (!pop) return;
        if (e.key === 'Escape') { close(); return; }
        if (e.key === 'Tab') close();
    });

    // Digitação no campo atualiza o mês exibido
    document.addEventListener('input', function (e) {
        if (!pop || e.target !== input) return;
        var d = parse(input.value);
        if (d) { view = new Date(d.getFullYear(), d.getMonth(), 1); render(); }
    });

    window.addEventListener('resize', close);
    window.addEventListener('scroll', function () { if (pop) position(); }, true);
    document.addEventListener('wp-pjax-loaded', close);
})();
