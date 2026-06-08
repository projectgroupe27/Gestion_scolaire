<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #1a1a1a; font-size: 14px; }
        .container { max-width: 600px; margin: 0 auto; padding: 32px; }
        .header { text-align: center; margin-bottom: 32px; }
        .header h1 { color: #1a5c1a; font-size: 20px; }
        .content { line-height: 1.8; }
        .info-box { background: #f0f7f0; border-left: 4px solid #1a5c1a; padding: 16px 20px; margin: 20px 0; border-radius: 0 8px 8px 0; }
        .info-box p { margin: 4px 0; }
        .footer { margin-top: 40px; font-size: 12px; color: #666; border-top: 1px solid #ddd; padding-top: 16px; text-align: center; }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>Université d'Abomey-Calavi</h1>
        <p style="color:#666">Vice-Rectorat chargé des affaires académiques</p>
    </div>

    <div class="content">
        <p>Madame / Monsieur <strong>{{ $inscription->etudiant->prenom }} {{ strtoupper($inscription->etudiant->nom) }}</strong>,</p>

        <p>Nous avons le plaisir de vous informer que votre inscription pour l'année académique
        <strong>{{ $inscription->annee_academique }}</strong> a été <strong style="color:#1a5c1a">validée</strong>.</p>

        <div class="info-box">
            <p><strong>Filière :</strong> {{ optional($inscription->filiere)->nom ?? '—' }}</p>
            <p><strong>Niveau :</strong> {{ $inscription->niveau ?? '—' }}</p>
            <p><strong>Année académique :</strong> {{ $inscription->annee_academique }}</p>
            <p><strong>Matricule :</strong> {{ $inscription->etudiant->matricule ?? '—' }}</p>
        </div>

        <p>Veuillez trouver en pièce jointe votre attestation d'inscription officielle.</p>

        <p>Cordialement,<br>
        <strong>Le Vice-Rectorat chargé des Affaires Académiques</strong><br>
        Université d'Abomey-Calavi</p>
    </div>

    <div class="footer">
        01 BP 526 Cotonou, Bénin | Tél : +229 98 34 04 04 | vraa.uac@uac.bj | www.uac.bj
    </div>

</div>
</body>
</html>