<script>
/* ── Customer autocomplete (registered names + free text) ── */
(function () {
    function init() {
        var input = document.getElementById('customer_name');
        var panel = document.getElementById('customerDrop');
        var list  = document.getElementById('customerDropList');
        if (!input || !panel || !list) return;

        var names = @json($customerNames ?? []);
        var visible = [];
        var active = -1;

        function close() {
            panel.style.display = 'none';
            input.setAttribute('aria-expanded', 'false');
            active = -1;
        }

        function render() {
            var q = input.value.trim();
            var ql = q.toLowerCase();
            visible = names.filter(function (n) { return !q || n.toLowerCase().indexOf(ql) !== -1; }).slice(0, 50);
            var exact = names.some(function (n) { return n.toLowerCase() === ql; });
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
                b.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    input.value = n;
                    close();
                    input.focus();
                });
                list.appendChild(b);
            });

            if (q !== '' && !exact) {
                var nb = document.createElement('button');
                nb.type = 'button';
                nb.className = 'cust-item cust-item-new';
                var nl = document.createElement('span');
                nl.className = 'cust-name';
                nl.textContent = @json(t('استخدام :name كعميل جديد')).replace(':name', q);
                nb.appendChild(nl);
                nb.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    close();
                    input.focus();
                });
                list.appendChild(nb);
            }

            if (!visible.length && (q === '' || exact)) {
                var em = document.createElement('div');
                em.className = 'cust-empty';
                em.textContent = @json(t('لا يوجد عملاء مسجلون بعد — اكتب الاسم وسيُحفظ مع السند'));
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
                if (idx === active) {
                    el.classList.add('active');
                    el.scrollIntoView({ block: 'nearest' });
                } else {
                    el.classList.remove('active');
                }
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
                if (active >= 0 && items[active] && !items[active].classList.contains('cust-item-new')) {
                    e.preventDefault();
                    input.value = items[active].querySelector('.cust-name').textContent;
                    close();
                }
            }
            else if (e.key === 'Escape') { close(); }
        });
        input.addEventListener('blur', function () { setTimeout(close, 120); });
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
</script>

<script>
/* ── Dynamic Items Table ── */
let rowCount = {{ $isEdit ? $voucher->items->count() : 1 }};

const ITEM_PH = @json(t('اسم القطعة'));
const QTY_PH = @json(t('الكمية'));
const DESC_PH = @json(t('الوصف'));
const DELETE_TITLE = @json(t('حذف'));
const PREVIEW_ALT = @json(t('معاينة'));

document.getElementById('addRowBtn').addEventListener('click', function() {
    const tbody = document.getElementById('itemsBody');
    const idx = rowCount;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="no-cell">${rowCount + 1}</td>
        <td><input type="text" name="items[${idx}][item]" placeholder="${ITEM_PH}"></td>
        <td style="width:80px"><input type="text" name="items[${idx}][qty]" placeholder="${QTY_PH}"></td>
        <td><input type="text" name="items[${idx}][description]" placeholder="${DESC_PH}"></td>
        <td style="width:40px"><button type="button" class="remove-btn" onclick="removeRow(this)" title="${DELETE_TITLE}">×</button></td>
    `;
    tbody.appendChild(tr);
    rowCount++;
    renumberRows();
});

function removeRow(btn) {
    const tbody = document.getElementById('itemsBody');
    btn.closest('tr').remove();
    renumberRows();
}

function renumberRows() {
    document.querySelectorAll('#itemsBody tr').forEach((tr, i) => {
        tr.querySelector('.no-cell').textContent = i + 1;
    });
}

/* ── Form Submit (AJAX) ── */
document.getElementById('voucherForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const type = document.querySelector('input[name="voucher_type"]:checked');
    if (!type) {
        alert(@json(t('يرجى اختيار نوع السند أولاً')));
        return;
    }

    const overlay = document.getElementById('spinnerOverlay');
    overlay.classList.add('active');

    const formData = new FormData(this);

    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(data => {
        overlay.classList.remove('active');
        if (data.success && data.download_url) {
            let iframe = document.getElementById('downloadFrame');
            if (!iframe) {
                iframe = document.createElement('iframe');
                iframe.id = 'downloadFrame';
                iframe.style.display = 'none';
                document.body.appendChild(iframe);
            }
            iframe.src = data.download_url;

            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 1000);
        } else {
            alert(@json(t('حدث خطأ أثناء معالجة السند.')));
        }
    })
    .catch(err => {
        overlay.classList.remove('active');
        alert(@json(t('فشل الاتصال بالخادم أو حدث خطأ أثناء الرفع.')));
        console.error(err);
    });
});

/* ── Image Upload & Preview ── */
let selectedFiles = [];

function openGalleryInput() {
    const input = document.getElementById('imageInput');
    input.removeAttribute('capture');
    input.click();
}

function openCameraInput() {
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    const input = document.getElementById('imageInput');
    if (isMobile) {
        input.setAttribute('capture', 'environment');
        input.click();
    } else {
        triggerDesktopCamera();
    }
}

function previewImages(event) {
    const files = Array.from(event.target.files);
    if (!files.length) return;
    files.forEach(file => {
        selectedFiles.push(file);
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                const max_size = 1200;
                let width = img.width, height = img.height;
                if (width > height) { if (width > max_size) { height *= max_size / width; width = max_size; } }
                else { if (height > max_size) { width *= max_size / height; height = max_size; } }
                canvas.width = width; canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);
                canvas.toBlob(blob => {
                    const resizedFile = new File([blob], file.name, {type: 'image/jpeg'});
                    const idx = selectedFiles.indexOf(file);
                    if (idx !== -1) selectedFiles[idx] = resizedFile;
                    rebuildInput();
                    const container = document.createElement('div');
                    container.className = 'image-preview';
                    container.innerHTML = `<img src="${canvas.toDataURL('image/jpeg', 0.7)}" alt="${PREVIEW_ALT}" /><button type="button" class="remove-btn" onclick="removeImage(this)" title="${DELETE_TITLE}">×</button>`;
                    document.getElementById('imagePreviews').appendChild(container);
                }, 'image/jpeg', 0.7);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
    event.target.value = '';
}

function removeImage(btn) {
    const container = btn.closest('.image-preview');
    const idx = Array.from(document.getElementById('imagePreviews').children).indexOf(container);
    selectedFiles.splice(idx, 1);
    container.remove();
    rebuildInput();
}

function rebuildInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    let hiddenInput = document.getElementById('masterImageInput');
    if (!hiddenInput) {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'file';
        hiddenInput.id = 'masterImageInput';
        hiddenInput.name = 'images[]';
        hiddenInput.multiple = true;
        hiddenInput.style.display = 'none';
        document.getElementById('voucherForm').appendChild(hiddenInput);
    }
    hiddenInput.files = dt.files;
}

/* ── Drag & Drop ── */
const dropZone = document.getElementById('imageDropZone');
if (dropZone) {
    dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const fakeEvent = { target: { files: e.dataTransfer.files } };
        previewImages(fakeEvent);
    });
}

/* ── Desktop Camera ── */
let localStream = null;

function triggerDesktopCamera() {
    const modal = document.getElementById('desktopCameraModal');
    const video = document.getElementById('cameraVideo');
    modal.classList.add('active');
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
        .then(stream => { localStream = stream; video.srcObject = stream; })
        .catch(err => { alert(@json(t('عذراً، لم نتمكن من الوصول للكاميرا: ')) + err.message); closeDesktopCamera(); });
}

function closeDesktopCamera() {
    const modal = document.getElementById('desktopCameraModal');
    const video = document.getElementById('cameraVideo');
    if (localStream) {
        localStream.getTracks().forEach(track => track.stop());
        localStream = null;
    }
    video.srcObject = null;
    modal.classList.remove('active');
}

function captureDesktopPhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const context = canvas.getContext('2d');

    if (video.videoWidth > 0 && video.videoHeight > 0) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(blob => {
            const file = new File([blob], "camera-capture-" + Date.now() + ".jpg", { type: "image/jpeg" });
            const fakeEvent = { target: { files: [file] } };
            previewImages(fakeEvent);
            closeDesktopCamera();
        }, 'image/jpeg', 0.9);
    }
}
</script>