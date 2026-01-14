<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/kasir.png') ?>">
    <title>YourPage</title>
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
            margin:0;
        }

        .container{
            max-width:1200px;
            margin:60px auto;
            padding:0 20px;
        }

        .header{
            text-align:center;
            margin-bottom:50px;
        }
        .header h1{
            font-weight:700;
            color:var(--text-dark);
        }
        .header h1 i{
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
            transition:.3s ease;
        }
        .nav-icon:hover{
            transform:translateY(-4px) scale(1.05);
        }
        .nav-icon.logout{
            background:linear-gradient(135deg,#F1948A,#EC7063);
            color:#fff;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
            gap:28px;
        }

        .photo-card{
            background:#fff;
            border-radius:18px;
            overflow:hidden;
            cursor:pointer;
            box-shadow:0 10px 24px rgba(0,0,0,.08);
            transition:.35s ease;
            position:relative;
        }
        .photo-card:hover{
            transform:translateY(-8px);
            box-shadow:0 18px 40px rgba(244,208,63,.35);
        }
        .photo-card img{
            width:100%;
            height:210px;
            object-fit:cover;
        }

        .photo-info{
            padding:16px;
        }
        .user-info{
            display:flex;
            align-items:center;
            gap:10px;
            margin-bottom:8px;
        }
        .user-avatar{
            width:34px;
            height:34px;
            border-radius:50%;
            background:linear-gradient(135deg,var(--yellow-main),var(--yellow-accent));
            display:flex;
            align-items:center;
            justify-content:center;
            color:var(--text-dark);
            font-weight:600;
        }
        .photo-info h5{
            margin:6px 0;
            font-size:16px;
            font-weight:600;
        }

        .stats{
            display:flex;
            gap:18px;
            margin-top:10px;
        }
        .stat-item{
            display:flex;
            align-items:center;
            gap:6px;
            font-size:14px;
            color:#777;
        }
        .stat-item i{
            color:var(--yellow-main);
        }

        .photo-overlay{
            position:absolute;
            inset:0;
            background:rgba(244,208,63,.85);
            display:flex;
            align-items:center;
            justify-content:center;
            gap:30px;
            font-size:18px;
            color:var(--text-dark);
            opacity:0;
            transition:.25s;
        }
        .photo-card:hover .photo-overlay{
            opacity:1;
        }

        .empty{
            background:#fff;
            border-radius:20px;
            padding:70px;
            text-align:center;
            box-shadow:0 10px 30px rgba(244,208,63,.25);
        }
        .empty i{
            color:var(--yellow-main);
        }

        .modal-content{
            border-radius:18px;
        }
        .modal-body{
            background:var(--yellow-soft);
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
            <h1><i class="fas fa-globe" style="color:#f4d03f;"></i> YourPage</h1>
        </div>

        <?php if (empty($fotos)): ?>
            <div class="empty">
                <i class="fas fa-images fa-4x mb-4"></i>
                <h3>Belum ada foto</h3>
                <p>Foto-foto dari pengguna akan muncul di sini</p>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($fotos as $f): ?>
                <div class="photo-card" onclick="openFotoModal(<?= $f['FotoID'] ?>)">
                    <img src="<?= base_url($f['LokasiFile']) ?>" alt="Foto">
                    <div class="photo-info">
                        <div class="user-info">
                            <div class="user-avatar">
                                <?= strtoupper(substr($f['NamaAlbum'] ?? 'U', 0, 1)) ?>
                            </div>
                            <div>
                                <small>
                                    Album: <?= esc($f['NamaAlbum'] ?? 'Unknown') ?>
                                </small>
                            </div>
                        </div>
                        <?php if (!empty($f['JudulFoto'])): ?>
                            <h5><?= esc($f['JudulFoto']) ?></h5>
                        <?php endif; ?>
                        <div class="stats">
                            <div class="stat-item">
                                <i class="fas fa-heart"></i>
                                <span id="like-count-<?= $f['FotoID'] ?>"><?= $f['like_count'] ?? 0 ?></span>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-comment"></i>
                                <span id="comment-count-<?= $f['FotoID'] ?>"><?= $f['comment_count'] ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="photo-overlay">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-heart"></i>
                            <span id="overlay-like-count-<?= $f['FotoID'] ?>"><?= $f['like_count'] ?? 0 ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-comment"></i>
                            <span id="overlay-comment-count-<?= $f['FotoID'] ?>"><?= $f['comment_count'] ?? 0 ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <!-- Foto Modal -->
    <div class="modal fade" id="fotoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body d-flex gap-3">
                    <div style="flex:1">
                        <img id="modalFoto" class="img-fluid rounded" alt="Foto">
                    </div>
                    <div style="flex:1">
                        <button class="btn btn-sm" onclick="toggleLike()" title="Like Foto">
                            <i class="fas fa-heart"></i> <span id="modalLikeCount">0</span>
                        </button>
                        <hr>
                        <div id="komentarList" style="max-height:300px; overflow:auto"></div>
                        <div class="mt-2">
                            <input type="text" id="komentarInput" class="form-control" placeholder="Tulis komentar...">
                            <button class="btn btn-sm mt-2" onclick="kirimKomentar()" title="Kirim Komentar">
                                <i class="fas fa-paper-plane"></i> Kirim
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let currentFotoID = null;

        function openFotoModal(fotoID) {
            currentFotoID = fotoID;

            fetch(`<?= base_url('yourpage/detail') ?>/${fotoID}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('modalFoto').src = data.foto;
                    document.getElementById('modalLikeCount').innerText = data.like_count;
                    renderKomentar(data.komentar);

                    new bootstrap.Modal(document.getElementById('fotoModal')).show();
                });
        }

        function toggleLike() {
            fetch(`<?= base_url('yourpage/like') ?>`, {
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
                // Update overlay counts
                const overlayLikeCount = document.getElementById(`overlay-like-count-${currentFotoID}`);
                const cardLikeCount = document.getElementById(`like-count-${currentFotoID}`);
                if (overlayLikeCount) overlayLikeCount.innerText = data.like_count;
                if (cardLikeCount) cardLikeCount.innerText = data.like_count;
            });
        }

        function kirimKomentar() {
            const isi = document.getElementById('komentarInput').value;

            fetch(`<?= base_url('yourpage/komentar') ?>`, {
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
            .then(res => res.json())
            .then(data => {
                if (data.komentar) {
                    renderKomentar(data.komentar);
                    document.getElementById('komentarInput').value = '';
                    // Update comment counts
                    const overlayCommentCount = document.getElementById(`overlay-comment-count-${currentFotoID}`);
                    const cardCommentCount = document.getElementById(`comment-count-${currentFotoID}`);
                    if (overlayCommentCount) overlayCommentCount.innerText = data.komentar.length;
                    if (cardCommentCount) cardCommentCount.innerText = data.komentar.length;
                }
            });
        }

        function deleteKomentar(komentarId) {
            if (!confirm('Apakah Anda yakin ingin menghapus komentar ini?')) {
                return;
            }

            fetch(`<?= base_url('yourpage/delete-komentar') ?>`, {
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
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    fetch(`<?= base_url('yourpage/detail') ?>/${currentFotoID}`)
                        .then(res => res.json())
                        .then(data => {
                            renderKomentar(data.komentar);
                            // Update comment counts
                            const overlayCommentCount = document.getElementById(`overlay-comment-count-${currentFotoID}`);
                            const cardCommentCount = document.getElementById(`comment-count-${currentFotoID}`);
                            if (overlayCommentCount) overlayCommentCount.innerText = data.komentar.length;
                            if (cardCommentCount) cardCommentCount.innerText = data.komentar.length;
                        });
                } else {
                    alert(data.message || 'Gagal menghapus komentar');
                }
            });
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
