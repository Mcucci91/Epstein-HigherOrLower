<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <title>Informazioni su Epstein</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const userToggle = document.getElementById("userToggle");
        const dropdownMenu = document.getElementById("dropdownMenu");

        if (userToggle && dropdownMenu) {
            userToggle.addEventListener("click", () => {
                dropdownMenu.classList.toggle("active");
            });

            document.addEventListener("click", (e) => {
                if (!userToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.remove("active");
                }
            });
        }
    });
</script>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <div class="rules-container">

        <h1 class="rules-title">Informazioni su Epstein e sugli Epstein Files</h1>

        <p class="rules-text" style="text-align: left;">

            Jeffrey Epstein è stato un finanziere americano coinvolto in una rete di relazioni
            con figure politiche, economiche e culturali di alto profilo. Nel corso degli anni,
            Epstein ha costruito un vasto network di conoscenze, spesso sfruttato per ottenere
            influenza e protezione. La sua attività è stata oggetto di indagini federali che hanno
            portato alla luce accuse estremamente gravi, tra cui traffico di minori, sfruttamento
            sessuale e gestione di una rete criminale organizzata.

            <br><br>

            Gli <strong>Epstein Files</strong> sono un insieme di documenti resi pubblici dal governo
            degli Stati Uniti nell’ambito delle indagini e dei processi collegati al caso. Questi
            documenti includono:
        <ul style="margin-top: 15px; margin-bottom: 15px;">
            <li>trascrizioni di deposizioni</li>
            <li>documenti giudiziari</li>
            <li>registri di volo</li>
            <li>testimonianze di vittime e collaboratori</li>
            <li>materiale sequestrato durante le indagini</li>
        </ul>

        La pubblicazione degli Epstein Files ha generato enorme attenzione mediatica e pubblica,
        poiché all’interno dei documenti compaiono nomi di centinaia di persone: politici,
        imprenditori, celebrità, accademici e altre figure pubbliche. La presenza di un nome
        nei documenti non implica automaticamente un coinvolgimento in attività criminali:
        in molti casi si tratta semplicemente di contatti, conoscenze, collaborazioni o
        apparizioni in registri di volo o rubriche telefoniche.

        <br><br>

        Il caso Epstein ha avuto un impatto significativo sul dibattito pubblico riguardo
        l’abuso di potere, la protezione delle vittime e la trasparenza nelle indagini
        che coinvolgono figure influenti. Le indagini hanno portato alla luce dinamiche
        complesse, reti di complicità e omissioni istituzionali che hanno permesso a Epstein
        di operare indisturbato per molti anni.

        <br><br>

        I documenti continuano a essere analizzati da giornalisti, ricercatori e autorità,
        e rappresentano una delle più vaste raccolte di materiale giudiziario mai rese
        pubbliche in un caso di questo tipo.

        <br><br><br>

        <strong>DISCLAIMER IMPORTANTE</strong><br>
        La presenza di un nome all’interno degli Epstein Files <strong>non implica in alcun modo</strong>
        colpevolezza o coinvolgimento in attività criminali.
        I dati utilizzati in questo sito provengono da documenti pubblici rilasciati dal
        governo degli Stati Uniti e sono aggiornati a <strong>marzo 2026</strong>.
        </p>

    </div>

    <script>
        lucide.createIcons();
    </script>

</body>

</html>