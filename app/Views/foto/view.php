<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/kasir.png') ?>">
    <title><?= esc($album['NamaAlbum']) ?></title>
    <style>
        :root{
            --yellow-main:#F4D03F;
            --yellow-soft:#FFF6D6;
            --yellow-accent:#F9E79F;
            --text-dark:#5D4E37;
        }

        body{
            background:linear-gradient(135deg,#FFFBEA,#FFF3C4);
            font-family:'Poppins',sans-serif;
            color:#333;
        }

        .container{
            width:90%;
            max-width:1200px;
            margin:40px auto;
            padding-top:70px;
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }
        h2{
            font-weight:700;
            color:var(--text-dark);
        }
        h2 i{
            color:var(--yellow-main);
        }

        .btn{
            background:linear-gradient(135deg,var(--yellow-main),var(--yellow-accent));
            color:var(--text-dark);
            border:none;
            padding:10px 18px;
            border-radius:10px;
            font-weight:600;
            box-shadow:0 4px 12px rgba(244,208,63,.35);
            transition:.25s;
            display:inline-flex;
            align-items:center;
            gap:8px;
        }
        .btn:hover{
            transform:translateY(-3px);
            box-shadow:0 8px 20px rgba(244,208,63,.45);
        }
        .btn-secondary{
            background:#eee;
            color:#555;
            box-shadow:none;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
            gap:20px;
        }

        .photo{
            position:relative;
            border-radius:18px;
            overflow:hidden;
            background:#fff;
            box-shadow:0 8px 20px rgba(0,0,0,.08);
            transition:.35s ease;
            cursor:pointer;
        }
        .photo:hover{
            transform:translateY(-8px);
            box-shadow:0 18px 40px rgba(244,208,63,.35);
        }

        .photo-actions{
            position:absolute;
            top:10px;
            right:10px;
            opacity:0;
            transition:.3s;
        }

        .photo:hover .photo-actions{
            opacity:1;
        }
        .photo img{
            width:100%;
            height:260px;
            object-fit:cover;
        }

        .overlay{
            position:absolute;
            inset:0;
            background:rgba(244,208,63,.85);
            display:flex;
            justify-content:center;
            align-items:center;
            gap:24px;
            font-weight:600;
            color:var(--text-dark);
            opacity:0;
            transition:.25s;
        }
        .photo:hover .overlay{
            opacity:1;
        }

        .empty{
            background:#fff;
            border-radius:20px;
            padding:60px;
            text-align:center;
            box-shadow:0 12px 30px rgba(244,208,63,.25);
        }
        .empty i{
            color:var(--yellow-main);
        }

        #dropArea{
            border:2px dashed var(--yellow-main);
            padding:35px;
            text-align:center;
            border-radius:18px;
            cursor:pointer;
            color:var(--yellow-main);
            font-weight:600;
            background:#fff;
            transition:.25s;
        }
        #dropArea:hover{
            background:var(--yellow-soft);
            border-color:var(--yellow-accent);
        }

        .preview-image{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:14px;
            box-shadow:0 6px 16px rgba(244,208,63,.35);
            transition:.25s;
        }
        .preview-image:hover{
            transform:scale(1.05);
        }

        .remove-btn{
            position:absolute;
            top:-6px;
            right:-6px;
            background:#F1948A;
            color:#fff;
            border:none;
            border-radius:50%;
            width:26px;
            height:26px;
            font-weight:700;
            box-shadow:0 4px 10px rgba(0,0,0,.25);
        }

        .modal-content{
            border-radius:18px;
            overflow:hidden;
        }
        .modal-body{
            background:var(--yellow-soft);
        }
        .modal-header h5 i{
            color:var(--yellow-main);
        }

        .nav-icons{
            position:fixed;
            top:20px;
            right:20px;
            display:flex;
            gap:12px;
            z-index:999;
        }
        .nav-icon{
            width:48px;
            height:48px;
            border-radius:50%;
            background:linear-gradient(135deg,var(--yellow-main),var(--yellow-accent));
            color:var(--text-dark);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.2rem;
            text-decoration:none;
            box-shadow:0 6px 14px rgba(244,208,63,.35);
            transition:.3s;
        }
        .nav-icon:hover{
            transform:translateY(-4px) scale(1.05);
        }
        .nav-icon.logout{
            background:linear-gradient(135deg,#F1948A,#EC7063);
            color:#fff;
        }
    </style>
</head>
<body>

    <div class="nav-icons">
        <a href="<?= base_url('album') ?>" class="nav-icon" title="Dashboard" style="background: linear-gradient(135deg, #28a745, #20c997);">
            <i class="fa-regular fa-images"></i>
        </a>
        <a href="<?= base_url('logout') ?>" class="nav-icon logout" title="Logout">
            <i class="fas fa-arrow-right-from-bracket"></i>
        </a>
    </div>

    <div class="container">
    <div class="header">
        <h2><i class="fas fa-images" style="color:#f4d03f;"></i> <?= esc($album['NamaAlbum']) ?></h2>
        <button class="btn" data-bs-toggle="modal" data-bs-target="#uploadModal" title="Tambah Foto Baru">
        <i class="fas fa-camera"></i> Tambah Foto
        </button>
        <a href="<?= base_url('album') ?>" class="btn btn-secondary" title="Kembali ke Album"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if (empty($foto)): ?>
        <div class="empty">
        <i class="fas fa-images fa-3x mb-3" style="color:#f4d03f;"></i>
        <h3>Belum ada foto</h3>
        <p>Mulai isi album dengan mengklik tombol "Tambah Foto"</p>
        </div>
    <?php endif ?>

    <div class="grid">
        <?php foreach ($foto as $f): ?>
        <div class="photo">
            <div class="photo-actions">
                <a href="<?= base_url('foto/delete/' . $f['FotoID']) ?>" class="btn btn-sm btn-danger" onclick="event.stopPropagation(); return confirm('Apakah Anda yakin ingin menghapus foto ini?')" title="Hapus Foto"><i class="fas fa-trash"></i></a>
            </div>
            <div onclick="openFotoModal(<?= $f['FotoID'] ?>)">
                <img src="<?= base_url($f['LokasiFile']) ?>" alt="Foto">
                <div class="overlay">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-heart"></i>
                        <span id="like-count-<?= $f['FotoID'] ?>"><?= $f['like_count'] ?? 0 ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-comment"></i>
                        <span id="comment-count-<?= $f['FotoID'] ?>"><?= $f['comment_count'] ?? 0 ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach ?>
    </div>
    </div>

    <div class="modal fade" id="fotoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-body d-flex gap-3">
                <div style="flex:1">
                <img id="modalFoto" class="img-fluid rounded">
                </div>

                <div style="flex:1">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <button class="btn btn-sm" onclick="toggleLike()" title="Like Foto">
                        <i class="fas fa-heart"></i> <span id="modalLikeCount">0</span>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteCurrentFoto()" title="Hapus Foto">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
                <hr>
                <div id="komentarList" style="max-height:300px; overflow:auto"></div>
                <div class="mt-2">
                    <input type="text" id="komentarInput" class="form-control" placeholder="Tulis komentar...">
                    <button class="btn btn-sm mt-2" onclick="kirimKomentar()" title="Kirim Komentar"><i class="fas fa-paper-plane"></i> Kirim</button>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?= base_url('foto/store') ?>" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-upload" style="color:#f4d03f;"></i> Upload Foto</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="AlbumID" value="<?= $album['AlbumID'] ?>">
                <input type="hidden" name="foto_bukti_data" id="foto_bukti_data">

                <div class="mb-3">
                    <label for="JudulFoto" class="form-label">Judul Foto</label>
                    <input type="text" class="form-control" id="JudulFoto" name="JudulFoto" required>
                </div>
                <div class="mb-3">
                    <label for="DeskripsiFoto" class="form-label">Deskripsi Foto</label>
                    <textarea class="form-control" id="DeskripsiFoto" name="DeskripsiFoto" rows="3"></textarea>
                </div>
                <div id="dropArea" class="drop-area">
                Klik / Drop Foto di sini
                <br><small>Bisa upload banyak foto</small>
                </div>
                <input type="file" id="fileInput" accept="image/*" multiple hidden>
                <div id="previewArea" class="d-flex flex-wrap mt-3"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn">Upload</button>
            </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="cropModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">✂️ Crop Foto</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <img id="cropImage" style="width:100%; max-height:500px;">
            </div>

            <div class="modal-footer">
                <button class="btn btn-outline-secondary" data-bs-dismiss="modal" title="Batal Crop"><i class="fas fa-times"></i> Batal</button>
                <button id="saveCrop" class="btn" title="Simpan Crop"><i class="fas fa-save"></i> Simpan</button>
            </div>

            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
    let filesArray = [];
    let cropper = null;
    let currentIndex = null;

    const dropArea = document.getElementById("dropArea");
    const input = document.getElementById("fileInput");
    const preview = document.getElementById("previewArea");
    const hiddenInput = document.getElementById("foto_bukti_data");

    const cropModal = new bootstrap.Modal(document.getElementById("cropModal"));
    const cropImage = document.getElementById("cropImage");

    function renderPreview() {
        preview.innerHTML = "";

        filesArray.forEach((file, index) => {
            const wrap = document.createElement("div");
            wrap.className = "position-relative me-2 mb-2";

            const img = document.createElement("img");
            img.src = file.cropped ?? file.original;
            img.className = "preview-image";
            img.style.cursor = "pointer";

            img.onclick = function () {
                currentIndex = index;

                if (cropper) cropper.destroy();

                cropImage.onload = function () {
                    cropper = new Cropper(cropImage, {
                        viewMode: 1,
                        autoCropArea: 1,
                        responsive: true
                    });
                };

                cropImage.src = file.cropped ?? file.original;
                cropModal.show();
            };

            const btn = document.createElement("button");
            btn.className = "remove-btn";
            btn.innerHTML = "&times;";
            btn.onclick = () => {
                filesArray.splice(index, 1);
                renderPreview();
            };

            wrap.appendChild(img);
            wrap.appendChild(btn);
            preview.appendChild(wrap);
        });

        hiddenInput.value = JSON.stringify(
            filesArray.map(f => ({
                name: f.name,
                dataUrl: f.cropped ?? f.original
            }))
        );
    }

    input.addEventListener("change", function(e) {
        const files = e.target.files;

        Array.from(files).forEach(file => {
            if (!file.type.startsWith("image/")) return;

            const reader = new FileReader();
            reader.onload = ev => {
                filesArray.push({
                    name: file.name,
                    original: ev.target.result,
                    cropped: null
                });
                renderPreview();
            };
            reader.readAsDataURL(file);
        });

        input.value = "";
    });

    dropArea.addEventListener("click", () => input.click());

    document.addEventListener("dragover", e => e.preventDefault());
    document.addEventListener("drop", e => e.preventDefault());

    dropArea.addEventListener("dragover", e => {
        e.preventDefault();
        dropArea.style.borderColor = "#4CAF50";
    });

    dropArea.addEventListener("dragleave", () => {
        dropArea.style.borderColor = "#bbb";
    });

    dropArea.addEventListener("drop", e => {
        e.preventDefault();
        dropArea.style.borderColor = "#bbb";

        const files = e.dataTransfer.files;

        Array.from(files).forEach(file => {
            if (!file.type.startsWith("image/")) return;

            const reader = new FileReader();
            reader.onload = ev => {
                filesArray.push({
                    name: file.name,
                    original: ev.target.result,
                    cropped: null
                });
                renderPreview();
            };
            reader.readAsDataURL(file);
        });
    });

    document.getElementById("saveCrop").onclick = function () {
        if (!cropper || currentIndex === null) return;

        const canvas = cropper.getCroppedCanvas({ width: 1000 });
        const cropped = canvas.toDataURL("image/jpeg", 0.9);

        filesArray[currentIndex].cropped = cropped;

        renderPreview();
        cropModal.hide();
    };
</script>
<script>
    let csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let currentFotoID = null;

function openFotoModal(fotoID) {
    currentFotoID = fotoID;

    fetch(`<?= base_url('foto/detail') ?>/${fotoID}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalFoto').src = data.foto;
            document.getElementById('modalLikeCount').innerText = data.like_count;

            renderKomentar(data.komentar);

            new bootstrap.Modal(document.getElementById('fotoModal')).show();
        });
}

function toggleLike() {
    fetch(`<?= base_url('foto/like') ?>`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify({ foto_id: currentFotoID })
})

    .then(res => res.json())
    .then(data => {
        document.getElementById('modalLikeCount').innerText = data.like_count;
        // Update overlay count in grid
        const overlayLikeCount = document.getElementById(`like-count-${currentFotoID}`);
        if (overlayLikeCount) {
            overlayLikeCount.innerText = data.like_count;
        }
    });
}

function kirimKomentar() {
    const isi = document.getElementById('komentarInput').value;

    fetch(`<?= base_url('foto/komentar') ?>`, {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify({
        foto_id: currentFotoID,
        isi: isi
    })
})

    .then(res => {
        if (res.status === 403) {
            // Refresh CSRF token and retry
            return fetch(`<?= base_url('csrf-refresh') ?>`)
                .then(refreshRes => refreshRes.json())
                .then(refreshData => {
                    document.querySelector('meta[name="csrf-token"]').content = refreshData.csrf_hash;
                    csrfToken = refreshData.csrf_hash;
                    // Retry the request
                    return fetch(`<?= base_url('foto/komentar') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            foto_id: currentFotoID,
                            isi: isi
                        })
                    });
                });
        }
        return res;
    })
    .then(res => res.json())
    .then(data => {
        if (data.komentar) {
            renderKomentar(data.komentar);
            document.getElementById('komentarInput').value = '';
            // Update comment count in overlay
            const overlayCommentCount = document.getElementById(`comment-count-${currentFotoID}`);
            if (overlayCommentCount) {
                overlayCommentCount.innerText = data.komentar.length;
            }
        } else {
            console.error('No komentar data received');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteCurrentFoto() {
    if (!confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
        return;
    }

    fetch(`<?= base_url('foto/delete') ?>/${currentFotoID}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => {
        if (res.status === 403) {
            // Refresh CSRF token and retry
            return fetch(`<?= base_url('csrf-refresh') ?>`)
                .then(refreshRes => refreshRes.json())
                .then(refreshData => {
                    document.querySelector('meta[name="csrf-token"]').content = refreshData.csrf_hash;
                    csrfToken = refreshData.csrf_hash;
                    // Retry the request
                    return fetch(`<?= base_url('foto/delete') ?>/${currentFotoID}`, {
                        method: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                });
        }
        return res;
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            // Close modal and reload page
            bootstrap.Modal.getInstance(document.getElementById('fotoModal')).hide();
            location.reload();
        } else {
            alert(data.message || 'Gagal menghapus foto');
        }
    })
    .catch(error => console.error('Error:', error));
}

function deleteKomentar(komentarId) {
    if (!confirm('Apakah Anda yakin ingin menghapus komentar ini?')) {
        return;
    }

    fetch(`<?= base_url('foto/delete-komentar') ?>`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            KomentarID: komentarId
        })
    })
    .then(res => {
        if (res.status === 403) {
            // Refresh CSRF token and retry
            return fetch(`<?= base_url('csrf-refresh') ?>`)
                .then(refreshRes => refreshRes.json())
                .then(refreshData => {
                    document.querySelector('meta[name="csrf-token"]').content = refreshData.csrf_hash;
                    csrfToken = refreshData.csrf_hash;
                    // Retry the request
                    return fetch(`<?= base_url('foto/delete-komentar') ?>`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            KomentarID: komentarId
                        })
                    });
                });
        }
        return res;
    })
    .then(res => res.json())
    .then(data => {
        if (data.status) {
            // Refresh comments
            fetch(`<?= base_url('foto/detail') ?>/${currentFotoID}`)
                .then(res => res.json())
                .then(data => {
                    renderKomentar(data.komentar);
                    // Update comment count in overlay
                    const overlayCommentCount = document.getElementById(`comment-count-${currentFotoID}`);
                    if (overlayCommentCount) {
                        overlayCommentCount.innerText = data.komentar.length;
                    }
                });
        } else {
            alert(data.message || 'Gagal menghapus komentar');
        }
    })
    .catch(error => console.error('Error:', error));
}

function renderKomentar(list) {
    const wrap = document.getElementById('komentarList');
    wrap.innerHTML = '';

    list.forEach(k => {
        wrap.innerHTML += `
            <div class="mb-2 d-flex justify-content-between align-items-start">
                <div>
                    <strong>${k.username}</strong><br>
                    ${k.isi}
                </div>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteKomentar(${k.id})" title="Hapus Komentar">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
    });
}
</script>
</body>
</html>
