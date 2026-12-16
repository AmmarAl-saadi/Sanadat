<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('voucher-search');
    var typeSelect = document.getElementById('voucher-type');
    var dateInput = document.getElementById('voucher-date');
    var clearBtn = document.getElementById('search-clear');
    var table = document.getElementById('vouchers-table');
    if (!input || !table) return;

    var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
    var noResults = document.getElementById('no-results');

    function applyFilter() {
        var q = input.value.trim().toLowerCase();
        var t = typeSelect.value;
        var d = dateInput.value;
        var count = 0;

        rows.forEach(function (row) {
            var num = (row.getAttribute('data-number') || '').toLowerCase();
            var cust = (row.getAttribute('data-customer') || '').toLowerCase();
            var type = row.getAttribute('data-type') || '';
            var date = row.getAttribute('data-date') || '';

            var match = true;
            if (q !== '' && num.indexOf(q) === -1 && cust.indexOf(q) === -1) match = false;
            if (t !== '' && type !== t) match = false;
            if (d !== '' && date !== d) match = false;

            row.style.display = match ? '' : 'none';
            if (match) count++;
        });

        clearBtn.style.display = (input.value.trim() !== '' || t !== '' || d !== '') ? 'inline-block' : 'none';
        if (noResults) noResults.style.display = count === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', applyFilter);
    typeSelect.addEventListener('change', applyFilter);
    dateInput.addEventListener('change', applyFilter);

    clearBtn.addEventListener('click', function () {
        input.value = '';
        typeSelect.value = '';
        dateInput.value = '';
        input.focus();
        applyFilter();
    });

    applyFilter();
});
</script>

<script>
/* ── Customer autocomplete for search (registered names) ── */
(function () {
    var input = document.getElementById('voucher-search');
    var panel = document.getElementById('customerDrop');
    var list  = document.getElementById('customerDropList');
    if (!input || !panel || !list) return;

    var names = @json($customerNames ?? []);
    var active = -1;

    function close() {
        panel.style.display = 'none';
        input.setAttribute('aria-expanded', 'false');
        active = -1;
    }

    function pick(name) {
        input.value = name;
        close();
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.focus();
    }

    function render() {
        var q = input.value.trim();
        var ql = q.toLowerCase();
        var visible = names.filter(function (n) { return !q || n.toLowerCase().indexOf(ql) !== -1; }).slice(0, 50);
        list.innerHTML = '';
        active = -1;

        visible.forEach(function (n) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'cust-item';
            b.setAttribute('role', 'option');
            var label = document.createElement('span');
            label.className = 'cust-name';
            label.textContent = n;
            b.appendChild(label);
            b.addEventListener('mousedown', function (e) { e.preventDefault(); pick(n); });
            list.appendChild(b);
        });

        if (!visible.length) {
            var em = document.createElement('div');
            em.className = 'cust-empty';
            em.textContent = q === '' ? @json(t('لا يوجد عملاء مسجلون بعد')) : @json(t('لا يوجد عميل مسجل بهذا الاسم — يمكنك إكمال الكتابة للبحث'));
            list.appendChild(em);
        }

        panel.style.display = 'flex';
        input.setAttribute('aria-expanded', 'true');
    }

    function setActive(i) {
        var items = list.querySelectorAll('.cust-item');
        if (!items.length) return;
        active = (i + items.length) % items.length;
        items.forEach(function (el, idx) {
            if (idx === active) { el.classList.add('active'); el.scrollIntoView({ block: 'nearest' }); }
            else { el.classList.remove('active'); }
        });
    }

    input.addEventListener('focus', render);
    input.addEventListener('input', render);
    input.addEventListener('keydown', function (e) {
        if (panel.style.display === 'none') return;
        if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
        else if (e.key === 'Enter') {
            var items = list.querySelectorAll('.cust-item');
            if (active >= 0 && items[active]) { e.preventDefault(); pick(items[active].querySelector('.cust-name').textContent); }
        }
        else if (e.key === 'Escape') { close(); }
    });
    input.addEventListener('blur', function () { setTimeout(close, 120); });
})();
</script>