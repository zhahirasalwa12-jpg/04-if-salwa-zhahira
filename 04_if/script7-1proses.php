<html>
    <head>
        <title>Pencari Bilangan Terbesar dari 3 Bilangan</title>
    </head>
    <body>
        <h1>Pencari Bilangan Terbesar dari 3 Bilangan</h1>

        <?php
        $bilangan1 = $_POST['bil1'];
        $bilangan2 = $_POST['bil2'];
        $bilangan3 = $_POST['bil3'];

        // Cara ke-1
        if ($bilangan1 > $bilangan2)
            $maxSementara = $bilangan1;
        else
            $maxSementara = $bilangan2;

        echo "<p>Nilai maksimum dari ".$bilangan1.", ".$bilangan2.", dan ".$bilangan3." adalah ".$maxSementara.".</p>";

        // Cara ke-2
        if (($bilangan1 > $bilangan2) && ($bilangan1 > $bilangan3))
            $maxAkhir = $bilangan1;
        else if (($bilangan2 > $bilangan1) && ($bilangan2 > $bilangan3))
            $maxAkhir = $bilangan2;
        else if (($bilangan3 > $bilangan1) && ($bilangan3 > $bilangan2))
            $maxAkhir = $bilangan3;

        echo "<p>Nilai maksimum dari ".$bilangan1.", ".$bilangan2.", dan ".$bilangan3." adalah ".$maxAkhir.".</p>";
        ?>

        <?php
        // Cara ke-3
        if ($bilangan1 > $bilangan2)
            $maxAkhir = $bilangan1;
        else
            $maxAkhir = $bilangan2;

        if ($bilangan3 > $maxAkhir)
            $maxAkhir = $bilangan3;

        echo "<p>Nilai maksimum dari ".$bilangan1.", ".$bilangan2.", dan ".$bilangan3." adalah ".$maxAkhir.".</p>";
        ?>
    </body>
</html>