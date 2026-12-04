
<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>

    <style>
        body {
            font-family: Arial;
            background-color: white;
        }

        header {
            background-color: #00609b;
            padding: 15px;
            border-radius: 10px;
        }

        button {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
        }

        nav {
            float: right;
            margin-top: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
        }

        .data {
            background-color: gray;
            padding: 10px;
            margin: 50px auto;
            width: 80%;
            border-radius: 15px;
        }

        .guru {
            background-color: #50839f;
            display: flex;
            align-items: center;
            margin: 15px 0;
            color: white;
            height: 55px;
        }

        .guru img {
            width: 100px;
            height: 55px;
        }

        .guru p {
            width: 25%;
            text-align: center;
            font-size: 14px;
        }

        .kosong {
            background-color: #50839f;
            height: 55px;
            margin: 15px 0;
        }
    </style>
</head>

<body>

    <header>
        <button>Selanjutnya</button>

        <nav>
            <a href="/">Dashboard</a>
            <a href="/dataguru">Data Guru</a>
            <a href="about.html">About</a>
        </nav>
    </header>

    <div class="data">

        <div class="guru">
            <img src="guru1.jpg">
            <p>Bapa andi permana</p>
            <p>Pelajaran</p>
            <p>Figma</p>
        </div>

        <div class="guru">
            <img src="guru2.jpg">
            <p>Bapa ayi kurnia</p>
            <p>Pelajaran</p>
            <p>Matematika</p>
        </div>

        <div class="guru">
            <img src="guru3.jpg">
            <p>Ibu Epi Puspita</p>
            <p>Pelajaran</p>
            <p>B.Inggris</p>
        </div>

        <div class="guru">
            <img src="guru4.jpg">
            <p>Ibu euis nursidah</p>
            <p>Pelajaran</p>
            <p>PAI</p>
        </div>

        <div class="kosong"></div>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\asas_udo_xipplg1_kkrp\resources\views/dataguru.blade.php ENDPATH**/ ?>