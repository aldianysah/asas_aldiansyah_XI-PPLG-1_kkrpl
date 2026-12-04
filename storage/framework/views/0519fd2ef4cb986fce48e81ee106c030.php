
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #ffffff;
        }

        /* HEADER */
        header {
            background-color: #777777;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .logo {
            font-size: 35px;
            font-weight: bold;
            color: #20aaa8;
        }

        nav a {
            text-decoration: none;
            color: black;
            margin-left: 45px;
            font-size: 14px;
        }

        nav a:hover {
            color: white;
        }

        /* KONTEN UTAMA */
        .container {
            padding: 55px 35px;
        }

        /* PENJELASAN PPLG */
        .intro {
            background-color: #79b9b7;
            border-radius: 12px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            min-height: 140px;
        }

        .intro-logo {
            font-size: 45px;
            color: #078b99;
            font-weight: bold;
        }

        .intro-content {
            flex: 1;
        }

        .intro p {
            font-size: 14px;
            line-height: 1.5;
            color: #111;
        }

        .intro button {
            margin-top: 15px;
            padding: 9px 30px;
            border: none;
            background-color: #eeeeee;
            cursor: pointer;
            float: right;
        }

        .intro button:hover {
            background-color: #dddddd;
        }

        /* KARTU INFORMASI */
        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 18px;
        }

        .card {
            border-radius: 17px;
            padding: 15px;
            color: white;
            min-height: 200px;
        }

        .card:nth-child(1) {
            background-color: #00629b;
        }

        .card:nth-child(2) {
            background-color: #60bfd5;
        }

        .card:nth-child(3) {
            background-color: #a0dfe8;
            color: #222;
        }

        .card img {
            width: 100%;
            height: 110px;
            object-fit: cover;
            display: block;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 13px;
            line-height: 1.4;
        }

        /* FOOTER */
        footer {
            background-color: #777777;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 30px;
        }

        /* RESPONSIVE */
        @media (max-width: 700px) {
            header {
                padding: 15px;
                height: auto;
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 8px;
            }

            .container {
                padding: 25px 15px;
            }

            .intro {
                flex-direction: column;
                align-items: flex-start;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="logo">PPLG</div>

        <nav>
            <a href="/">Dashboard</a>
            <a href="/dataguru">Data Guru</a>
            <a href="/about">About</a>
        </nav>
    </header>

    <!-- KONTEN -->
    <main class="container">

        <!-- PENJELASAN -->
        <section class="intro">
            <div class="intro-logo">P</div>

            <div class="intro-content">
                <p>
                    <b>PPLG</b> adalah singkatan dari Pengembangan
                    Perangkat Lunak dan Gim, yaitu jurusan di Sekolah
                    Menengah Kejuruan (SMK) yang mempelajari cara
                    merancang, membuat, menguji, dan memelihara
                    perangkat lunak, aplikasi, situs web, serta gim.
                    Jurusan ini merupakan penamaan baru dari
                    <b>RPL (Rekayasa Perangkat Lunak).</b>
                </p>

                <button onclick="alert('Selamat datang di website PPLG!')">
                    Selanjutnya
                </button>
            </div>
        </section>

        <!-- KARTU INFORMASI -->
        <section class="cards">

            <div class="card">
                <img src="komputer.jpg" alt="Fasilitas komputer">

                <p>
                    Fasilitas praktik komputer untuk mendukung
                    pembelajaran pemrograman dan rekayasa
                    perangkat lunak bagi siswa jurusan PPLG.
                </p>
            </div>

            <div class="card">
                <img src="guru.jpg" alt="Pendidik profesional">

                <p>
                    Pendidik profesional yang bertugas mendidik,
                    mengajar, membimbing, mengarahkan, melatih,
                    menilai, dan mengevaluasi peserta didik.
                </p>
            </div>

            <div class="card">
                <img src="sekolah.jpg" alt="Lingkungan sekolah">

                <p>
                    Terima kasih telah membimbing kami dengan hati.
                    Jasamu akan selalu kami kenang.
                </p>
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer>
        <p>&copy; 2026 Website PPLG. All Rights Reserved.</p>
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_udo_xipplg1_kkrp\resources\views/dasbord.blade.php ENDPATH**/ ?>