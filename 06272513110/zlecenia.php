<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Remonty</title>
<link rel="stylesheet" href="styl.css">
</head>

<body>

<header>
<h1>Malowanie i gipsowanie</h1>
</header>

<main>

<nav>
<a href="kontakt.html">Kontakt</a>
<a href="https://remonty.pl" target="_blank">Partnerzy</a>
</nav>

<section>

<h2>Dla klientów</h2>

<form method="POST">
<label>Ilu co najmniej pracowników potrzebujesz?</label><br>
<input type="number" name="pracownicy" required><br><br>
<button type="submit" name="szukajFirm">Szukaj firm</button>
</form>

<?php
if(isset($_POST['szukajFirm'])){

    $min = $_POST['pracownicy'];

    $conn = mysqli_connect("localhost","root","","remonty");

    $sql = "SELECT nazwa, liczbaPracownikow
            FROM firmy
            WHERE liczbaPracownikow >= $min";

    $result = mysqli_query($conn,$sql);

    while($row = mysqli_fetch_row($result)){
        echo "<p>$row[0], $row[1] pracowników</p>";
    }

    mysqli_close($conn);
}
?>

</section>

<section>

<h2>Dla wykonawców</h2>

<form method="POST">

<select name="miasto">
<?php
$conn = mysqli_connect("localhost","root","","remonty");

$sql = "SELECT DISTINCT miasto FROM klienci ORDER BY miasto ASC";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_row($result)){
    echo "<option value='$row[0]'>$row[0]</option>";
}

mysqli_close($conn);
?>
</select>

<br><br>

<input type="radio" name="rodzaj" value="malowanie" checked> malowanie<br>
<input type="radio" name="rodzaj" value="gipsowanie"> gipsowanie<br><br>

<button type="submit" name="szukajKlientow">Szukaj klientów</button>

</form>

<?php
if(isset($_POST['szukajKlientow'])){

    $miasto = $_POST['miasto'];
    $rodzaj = $_POST['rodzaj'];

    $conn = mysqli_connect("localhost","root","","remonty");

    $sql = "SELECT k.imie, z.cena
            FROM klienci k
            JOIN zlecenia z ON k.id_klienta = z.id_klienta
            WHERE k.miasto='$miasto' AND z.rodzaj='$rodzaj'";

    $result = mysqli_query($conn,$sql);

    echo "<ul>";

    while($row = mysqli_fetch_row($result)){
        echo "<li>$row[0] - $row[1]</li>";
    }

    echo "</ul>";

    mysqli_close($conn);
}
?>


</section>

<aside>
<img src="tapeta_lewa.png" alt="usługi">
<img src="tapeta_prawa.png" alt="usługi">
<img src="tapeta_lewa.png" alt="usługi">
</aside>

</main>

<footer>
<p><strong>Stronę wykonał: 06272513110</strong></p>
</footer>

</body>
</html>
