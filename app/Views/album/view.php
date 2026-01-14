<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="<?= base_url('assets2/img/kasir.png') ?>">
    <title>Album</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        *{
            font-family:'Poppins',sans-serif;
            box-sizing:border-box;
        }

        body{
            background:linear-gradient(135deg,#fef9e7,#fdf2ce);
            margin:0;
            color:#5d4e37;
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
            margin-bottom:40px;
            gap:20px;
        }

        .header h2{
            font-size:2.2rem;
            font-weight:700;
            color:#495057;
            margin:0;
        }

        .header form{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .header input[type="text"]{
            padding:10px 14px;
            border-radius:10px;
            border:2px solid #f4d03f;
            background:#fffdf2;
            font-weight:500;
            outline:none;
        }

        .header input[type="text"]:focus{
            border-color:#f7dc6f;
            box-shadow:0 0 0 3px rgba(244,208,63,.25);
        }

        .btn{
            background:linear-gradient(135deg,#f4d03f,#f7dc6f);
            color:#5d4e37;
            border:none;
            padding:12px 18px;
            border-radius:10px;
            font-weight:600;
            display:inline-flex;
            align-items:center;
            gap:8px;
            box-shadow:0 4px 12px rgba(244,208,63,.35);
            transition:.25s ease;
        }

        .btn:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(244,208,63,.45);
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
            gap:30px;
        }

        .card{
            background:#fff;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 6px 18px rgba(0,0,0,.1);
            transition:.3s;
            position:relative;
        }

        .card:hover{
            transform:translateY(-8px);
            box-shadow:0 10px 28px rgba(244,208,63,.35);
        }

        .card-actions{
            position:absolute;
            top:10px;
            right:10px;
            opacity:0;
            transition:.3s;
        }

        .card:hover .card-actions{
            opacity:1;
        }

        .card img{
            width:100%;
            height:200px;
            object-fit:cover;
        }

        .card-link{
            text-decoration:none;
            color:inherit;
        }

        .info{
            padding:18px;
        }

        .info h4{
            margin:0 0 6px;
            font-size:1.1rem;
            font-weight:600;
            color:#495057;
        }

        .info small{
            color:#6c757d;
            font-weight:500;
        }

        .nav-icons{
            position:fixed;
            top:20px;
            right:20px;
            display:flex;
            gap:12px;
            z-index:10000;
            pointer-events: auto;
        }

        .nav-icon{
            pointer-events: auto;
        }

        .nav-icon{
            width:48px;
            height:48px;
            border-radius:50%;
            background:linear-gradient(135deg,#f4d03f,#f7dc6f);
            color:#5d4e37;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.2rem;
            box-shadow:0 4px 12px rgba(244,208,63,.35);
            transition:.25s ease;
        }

        .nav-icon:hover{
            transform:translateY(-3px) scale(1.05);
        }

        .nav-icon.logout{
            background:linear-gradient(135deg,#f1948a,#ec7063);
            color:#fff;
        }

        @media(max-width:768px){
            .container{
                width:95%;
                padding-top:100px;
            }

            .header{
                flex-direction:column;
                text-align:center;
            }
        }
    </style>

</head>
<body>
    <div class="nav-icons">
        <a href="<?= base_url('yourpage') ?>" class="nav-icon" title="YourPage">
            <i class="fas fa-globe"></i>
        </a>
        <a href="<?= base_url('album') ?>" class="nav-icon active" title="Album" style="background: linear-gradient(135deg, #28a745, #20c997);">
            <i class="fas fa-images"></i>
        </a>
        <a href="<?= base_url('logout') ?>" class="nav-icon logout" title="Logout">
            <i class="fas fa-arrow-right-from-bracket"></i>
        </a>
    </div>

<div class="container">
    <div class="header">
        <h2>Album Saya</h2>
        <form method="post" action="<?= base_url('album/store') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="text" name="NamaAlbum" placeholder="Nama Album" required style="padding: 10px; border: 2px solid #f4d03f; border-radius: 8px; margin-right: 10px; font-size: 16px; outline: none; transition: border-color 0.3s ease; background: rgba(255, 255, 255, 0.9);">
            <button class="btn" title="Tambah Album Baru"><i class="fas fa-plus"></i> Album</button>
        </form>
    </div>

    <div class="grid">
        <?php foreach ($albums as $a): ?>
            <div class="card" onclick="window.location.href='<?= base_url('foto/'.$a['AlbumID']) ?>'">
                <div class="card-actions">
                    <a href="<?= base_url('album/delete/' . $a['AlbumID']) ?>" class="btn btn-sm btn-danger" onclick="event.stopPropagation(); return confirm('Apakah Anda yakin ingin menghapus album ini?')" title="Hapus Album"><i class="fas fa-trash"></i></a>
                </div>
                <img src="<?= $a['cover'] ? base_url($a['cover']) : base_url('default.jpg') ?>" alt="Cover Album">
                <div class="info">
                    <h4><?= $a['NamaAlbum'] ?></h4>
                    <small><?= $a['total_foto'] ?> foto</small>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>

</body>
</html>
