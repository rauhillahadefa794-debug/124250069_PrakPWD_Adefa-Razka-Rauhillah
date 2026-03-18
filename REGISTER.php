<html>
<head>
    <title>HealthCare+</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet" href="css/stylee.css">
</head>


        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">

       
        <a class="navbar-brand">HealthCare+</a>

        
        <div class="d-flex align-items-center gap-3 ms-auto">
            <a href="index.php" class="btn btn-light btn-sm">Home</a>
            <a href="register.php" class="btn btn-light btn-sm">Daftar</a>
            <a href="tel:1234567890" class="text-white">Hubungi</a>
            <a href="https://maps.app.goo.gl/F56ZezZdiQ5gUPUR7" class="text-white">Alamat</a>
            <a href="https://mail.google.com/mail/u/0/?hl=en#inbox" class="text-white">Email</a>
        </div>

    </div>
</nav>

<body>
<form action="procces.php" method="post" class="container mt-5">
<h2> FORM PENDAFTARAN </h2>
NAMA:
<input type="text" name="nama" class="form-control" required>

umur:
<input type="number" name="umur" class="form-control" required>

jenis kelamin:
<select name="jenis kelamin" class="form-control">
<option value="laki-laki">laki-laki</option>
<option value="perempuan">perempuan</option>
</select>

keluhan:
<textarea name="keluhan" class="form-control" required></textarea>

pilih layanan:
<select name="layanan" class="form-control">
<option>Dokter Umum</option>
<option>Dokter Spesialis</option>
</select>

<button action="succes.php" type = "submit" class="btn btn-primary mt-3">Daftar</button>    

</form>
</body>
</html>