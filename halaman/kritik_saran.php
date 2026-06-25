<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kritik dan Saran</title>
    <link rel="stylesheet" type="text/css" href="css/kritik.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h3 {
            text-align: center;
        }

        form {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .rating {
            display: flex;
            flex-direction: row-reverse; /* Membalik urutan bintang */
            justify-content: center;
            gap: 5px;
            margin-top: 10px;
        }

        .rating input {
            display: none;
        }

        .rating label {
            font-size: 30px;
            cursor: pointer;
            color: #ccc;
        }

        /* Perbaikan: Ubah warna bintang yang dipilih dan sebelumnya */
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label {
            color: gold;
        }


        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 15px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
    <script>
        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        function validateForm() {
            var x = document.forms["form_kritik"]["nama"].value;
            if (x == "" || x == null) {
                alert("Nama harus diisi!");
                return false;
            }
        }
    </script>
</head>
<body>

<h3>Kritik dan Saran</h3>

<div>
    <form name="form_kritik" method="post" action="proses/proses_kritik.php" onsubmit="return validateForm()">
        <label for="nama">Nama Anda</label>
        <input type="text" id="nama" name="nama" placeholder="Silahkan Isikan Nama Anda.." required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Isikan Email Anda.." required>

        <label for="telp">Nomor Telepon</label>
        <input type="text" maxlength="12" id="telp" name="telp" onkeypress="return hanyaAngka(event)" placeholder="Silahkan Inputkan Nomor Telepon Anda.." required>

        <label for="kritik">Kritik dan Saran Anda</label>
        <textarea id="kritik" name="kritik" placeholder="Silahkan Masukkan Kritik dan Saran Anda.." required></textarea>



        <input type="submit" name="submit" value="Kirim Kritik dan Saran">
    </form>
</div>

</body>
</html>