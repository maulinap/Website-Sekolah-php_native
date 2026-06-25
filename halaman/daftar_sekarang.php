<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran Sekolah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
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

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .upload-box {
            border: 2px dashed #ccc;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            width: 100%;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            background-color: #fff;
        }

        .upload-box img {
            width: 50px;
            opacity: 0.7;
            margin-bottom: 10px;
        }

        .upload-box p {
            margin: 5px 0;
            color: #333;
            font-weight: bold;
        }

        .upload-box small {
            color: #666;
        }

        #upload_file {
            display: none;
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
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>

    <script>
        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }

        function validateForm() {
            var x = document.forms["form_daftar"]["nama_siswa"].value;
            if (x == "" || x == null) {
                alert("Nama harus diisi!");
                return false;
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            document.getElementById("upload_file").addEventListener("change", function() {
                var fileName = this.files[0].name;
                document.getElementById("file-label").innerText = "File: " + fileName;
            });
        });
    </script>
</head>
<body>

<h3 style="text-align: center;">Form Pendaftaran Sekolah</h3>

<form name="form_daftar" method="post" action="proses/proses_daftar.php" enctype="multipart/form-data" onsubmit="return validateForm()">
    
    <label for="nama_siswa">Nama Siswa</label>
    <input type="text" id="nama_siswa" name="nama_siswa" placeholder="Nama Lengkap Calon Siswa.." required>

    <label for="tempat_lahir">Tempat Lahir</label>
    <input type="text" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat Lahir.." required>

    <label for="tgl_lahir">Tanggal Lahir</label>
    <input type="date" id="tgl_lahir" name="tgl_lahir" required>

    <label for="nik">NIK</label>
    <input type="text" maxlength="16" id="nik" name="nik" onkeypress="return hanyaAngka(event)" placeholder="NIK di Kartu Keluarga.." required>

    <label for="nama_ortu">Nama Wali</label>
    <input type="text" id="nama_ortu" name="nama_ortu" placeholder="Nama Orang Tua/Wali.." required>

    <label for="jenis_kelamin">Jenis Kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin" required>
        <option value="">Pilih</option>
        <option value="laki_laki">Laki - Laki</option>
        <option value="perempuan">Perempuan</option>
    </select>

    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" placeholder="Alamat.." required>

    <label for="telp">Nomor Telepon</label>
    <input type="text" maxlength="12" id="telp" name="telp" onkeypress="return hanyaAngka(event)" placeholder="Nomor Telepon.." required>

    <label for="lembaga">Lembaga</label>
    <select id="lembaga" name="lembaga" required>
        <option value="">Pilih</option>
        <option value="TPA Al Mansur">TPA Al Mansur</option>
        <option value="TK Islam Al Mansur">TK Islam Al Mansur</option>
    </select>

    <!-- Tampilan Unggah Berkas -->
    <label for="upload_file">Unggah Berkas Persyaratan (KK, Akta, Foto, dll.)</label>
    <label for="upload_file">
        <div class="upload-box" onclick="document.getElementById('upload_file').click()">
            <img src="https://cdn-icons-png.flaticon.com/512/126/126477.png" alt="Upload Icon">  
            <p id="file-label">Klik untuk mengunggah</p>
            <small>Seret dan lepas berkas di sini</small>
        </div>
    </label>

    <input type="file" id="upload_file" name="file" accept=".jpg,.jpeg,.png,.pdf" required>

    <input type="submit" name="submit" value="Proses Daftar">
</form>

</body>
</html>
