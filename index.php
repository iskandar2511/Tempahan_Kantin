<!DOCTYPE html>
<html>
    <head>
        <title>Borang Tempahan Makanan Kantin</title>
        <link rel="stylesheet" type="text/css" href="style.css">
    </head>

    <body>
        <div class="box">
        <h1>Tempahan Makanan Kantin</h1><br>

<form method="POST" action="simpan_tempahan.php">
<b>Nama : </b>
<input type="text" name="nama"><br><br>
<b>Menu : </b>
<select name="menu"> 
<option>Nasi Lemak</option>
<option>Roti Canai</option>
</select><br><br>
<b>Cara pembayaran : </b>
<select name="menu">
<option>E-Wallet</option>
<option>Tunai</option>
</select><br> <br>

<button type="submit" >Tempah</button>
</form>
</div>
    </body>
</html>