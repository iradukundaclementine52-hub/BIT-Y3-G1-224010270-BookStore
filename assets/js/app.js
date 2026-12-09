(function () {
    'use strict';

    /* ---------- mobile nav ---------- */
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- confirm dialogs ---------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                ev.preventDefault();
            }
        });
    });

    /* ---------- client-side form validation (server still re-validates) ---------- */
    function fieldMessage(input) {
        var value = input.value.trim();
        var custom = input.getAttribute('data-msg');
        var optional = input.hasAttribute('data-optional');

        if (optional && value === '') { return ''; }
        if (input.hasAttribute('required') && value === '') { return 'This field is required.'; }
        if (value === '') { return ''; }

        if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return 'Enter a valid email address.';
        }
        var min = input.getAttribute('minlength');
        if (min && input.value.length < parseInt(min, 10)) {
            return 'Must be at least ' + min + ' characters.';
        }
        var pattern = input.getAttribute('pattern');
        if (pattern && !new RegExp('^(?:' + pattern + ')$').test(value)) {
            return custom || 'Invalid format.';
        }
        if (input.hasAttribute('data-strong') && !(/[A-Za-z]/.test(input.value) && /\d/.test(input.value))) {
            return custom || 'Use letters and numbers.';
        }
        if (input.type === 'number') {
            var n = parseFloat(value);
            if (isNaN(n)) { return 'Enter a number.'; }
            if (input.min !== '' && n < parseFloat(input.min)) { return 'Must be ' + input.min + ' or more.'; }
        }
        var matchId = input.getAttribute('data-match');
        if (matchId) {
            var other = document.getElementById(matchId);
            if (other && other.value !== input.value) { return 'Passwords do not match.'; }
        }
        return '';
    }

    function showMessage(input, msg) {
        var holder = input.closest('.field');
        var out = holder ? holder.querySelector('.field-error') : null;
        if (out) { out.textContent = msg; }
        input.classList.toggle('invalid', msg !== '');
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        var inputs = form.querySelectorAll('input:not([type=hidden]), select');
        inputs.forEach(function (input) {
            input.addEventListener('blur', function () { showMessage(input, fieldMessage(input)); });
            input.addEventListener('input', function () {
                if (input.classList.contains('invalid')) { showMessage(input, fieldMessage(input)); }
            });
        });
        form.addEventListener('submit', function (ev) {
            var ok = true;
            inputs.forEach(function (input) {
                var msg = fieldMessage(input);
                showMessage(input, msg);
                if (msg) { ok = false; }
            });
            if (!ok) { ev.preventDefault(); }
        });
    });

    /* ---------- live search (Fetch + JSON API) ---------- */
    var search = document.getElementById('liveSearch');
    var category = document.getElementById('categoryFilter');
    var grid = document.getElementById('bookGrid');
    var info = document.getElementById('resultInfo');
    if (!search || !grid || !window.fetch) { return; }

    var api = search.getAttribute('data-api');
    var timer = null;
    var counter = 0;

    function money(n) {
        return 'RWF ' + Number(n).toLocaleString('en-US', { maximumFractionDigits: 0 });
    }

    function el(tag, className, text) {
        var node = document.createElement(tag);
        if (className) { node.className = className; }
        if (text !== undefined) { node.textContent = text; }   // textContent => XSS-safe
        return node;
    }

    function hidden(name, value) {
        var i = document.createElement('input');
        i.type = 'hidden'; i.name = name; i.value = value;
        return i;
    }

    function card(b) {
        var art = el('article', 'book-card');
        art.appendChild(el('span', 'tag', b.category));
        var h = el('h3');
        var a = el('a', '', b.title);
        a.href = b.url;
        h.appendChild(a);
        art.appendChild(h);
        art.appendChild(el('p', 'muted', 'by ' + b.author));
        art.appendChild(el('p', 'price', money(b.price)));

        if (b.stock > 0) {
            art.appendChild(el('p', 'stock ok', b.stock + ' in stock'));
            var form = document.createElement('form');
            form.method = 'post';
            form.action = document.body.getAttribute('data-cart-add-url');
            form.appendChild(hidden('csrf_token', document.body.getAttribute('data-csrf')));
            form.appendChild(hidden('book_id', b.book_id));
            form.appendChild(hidden('quantity', 1));
            var btn = el('button', 'btn btn-block', 'Add to cart');
            btn.type = 'submit';
            form.appendChild(btn);
            art.appendChild(form);
        } else {
            art.appendChild(el('p', 'stock out', 'Out of stock'));
        }
        return art;
    }

    function run() {
        var id = ++counter;
        var url = api + '&q=' + encodeURIComponent(search.value.trim()) +
                  '&category=' + encodeURIComponent(category ? category.value : '');
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json(); })
            .then(function (json) {
                if (id !== counter || !json.success) { return; }   // ignore stale responses
                grid.textContent = '';
                json.data.forEach(function (b) { grid.appendChild(card(b)); });
                info.textContent = json.total + ' book(s) found' + (json.pages > 1 ? ' (showing first ' + json.data.length + ' - refine your search)' : '');
                var empty = document.getElementById('emptyMsg');
                if (empty) { empty.style.display = json.data.length ? 'none' : ''; }
                var pag = document.getElementById('pagination');
                if (pag) { pag.style.display = 'none'; }
                if (!json.data.length && !empty) {
                    var p = el('p', 'card center', 'No books match your search.');
                    p.id = 'emptyMsg';
                    grid.parentNode.insertBefore(p, grid.nextSibling);
                }
            })
            .catch(function () { info.textContent = 'Search failed. Please try again.'; });
    }

    search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(run, 250);   // debounce
    });
    if (category) { category.addEventListener('change', run); }
    document.getElementById('searchForm').addEventListener('submit', function (ev) {
        ev.preventDefault();
        run();
    });
})();
