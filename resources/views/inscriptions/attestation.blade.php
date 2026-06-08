<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Attestation d'inscription</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            color: #1a1a1a;
            background: #fff;
            padding: 40px 60px;
            position: relative;
        }

        /* ── Filigrane ── */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0, 100, 0, 0.04);
            font-weight: bold;
            letter-spacing: 10px;
            white-space: nowrap;
            z-index: -1;
            pointer-events: none;
        }

        /* ── En-tête ── */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1a5c1a;
            padding-bottom: 20px;
        }

        .logo-placeholder {
            width: 90px;
            height: 90px;
            margin: 0 auto 12px;
            border-radius: 50%;
            border: 3px solid #1a5c1a;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f7f0;
        }

        .logo-placeholder img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: contain;
        }

        .university-name {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .university-sub {
            font-size: 11px;
            color: #444;
            line-height: 1.6;
        }

        /* ── Titre document ── */
        .doc-title {
            text-align: center;
            margin: 28px 0 32px;
        }

        .doc-title h1 {
            font-size: 15px;
            font-weight: bold;
            color: #1a5c1a;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: underline;
        }

        /* ── Corps ── */
        .body-text {
            line-height: 2;
            text-align: justify;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .body-text strong {
            font-weight: bold;
        }

        /* ── Infos étudiant ── */
        .student-info {
            background: #f9fdf9;
            border-left: 4px solid #1a5c1a;
            padding: 16px 20px;
            margin: 24px 0;
            border-radius: 0 8px 8px 0;
        }

        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-info td {
            padding: 5px 8px;
            font-size: 12px;
            vertical-align: top;
        }

        .student-info td:first-child {
            color: #555;
            width: 40%;
            font-weight: bold;
        }

        .student-info td:last-child {
            color: #1a1a1a;
            font-weight: bold;
        }

        /* ── Note de bas ── */
        .closing-text {
            margin-top: 20px;
            line-height: 1.8;
            text-align: justify;
            font-size: 12px;
        }

        /* ── Signature ── */
        .signature-section {
            margin-top: 50px;
            display: table;
            width: 100%;
        }

        .sig-left {
            display: table-cell;
            width: 40%;
            vertical-align: bottom;
        }

        .sig-right {
            display: table-cell;
            width: 60%;
            text-align: center;
            vertical-align: top;
        }

        .sig-date {
            font-size: 12px;
            margin-bottom: 40px;
        }

        .sig-title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 60px;
        }

        .sig-name {
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        /* ── QR placeholder ── */
        .qr-box {
            width: 80px;
            height: 80px;
            border: 2px dashed #999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #999;
            text-align: center;
        }

        /* ── Pied de page ── */
        .footer {
            position: fixed;
            bottom: 20px;
            left: 60px;
            right: 60px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }

        /* ── Numéro de page ── */
        .page-number {
            position: fixed;
            bottom: 10px;
            right: 60px;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>

    {{-- Filigrane --}}
    <div class="watermark">UNIVERSITÉ D'ABOMEY-CALAVI</div>

    {{-- Pied de page fixe --}}
    <div class="footer">
        01 BP 526 Cotonou, Bénin &nbsp;|&nbsp;
        Tél : +229 98 34 04 04 &nbsp;|&nbsp;
        E-mail : vraa.uac@uac.bj &nbsp;|&nbsp;
        Site web : www.uac.bj
    </div>

    {{-- En-tête --}}
    <div class="header">
        <div class="logo-placeholder">
            <img src="/public/storage/photos/Universite-calavi_4-removebg-preview.png" alt="">
        </div>
        <div class="university-name">Université d'Abomey-Calavi</div>
        <div class="university-sub">
            Vice-Rectorat<br>
            Chargé des affaires académiques
        </div>
    </div>

    {{-- Titre --}}
    <div class="doc-title">
        <h1>Attestation d'inscription</h1>
    </div>

    {{-- Corps --}}
    <div class="body-text">
        Le Vice-Recteur chargé des Affaires Académiques (VR-AA) de l'Université
        d'Abomey-Calavi (UAC)
    </div>

    {{-- Bloc infos --}}
    <div class="student-info">
        <table>
            <tr>
                <td>Nom & Prénom :</td>
                <td>{{ strtoupper($inscription->etudiant->nom) }} {{ ucfirst($inscription->etudiant->prenom) }}</td>
            </tr>
            <tr>
                <td>Date de naissance :</td>
                <td>
                    {{ $inscription->etudiant->date_naissance
                        ? \Carbon\Carbon::parse($inscription->etudiant->date_naissance)->translatedFormat('d F Y')
                        : '—' }}
                </td>
            </tr>
            <tr>
                <td>Lieu de naissance :</td>
                <td>{{ $inscription->etudiant->lieu_naissance ?? '—' }}</td>
            </tr>
            <tr>
                <td>Numéro matricule :</td>
                <td>{{ $inscription->etudiant->matricule ?? '—' }}</td>
            </tr>
            <tr>
                <td>Entité :</td>
                <td>{{ optional($inscription->entite)->nom ?? '—' }}</td>
            </tr>
            <tr>
                <td>Filière :</td>
                <td>{{ optional($inscription->filiere)->nom ?? '—' }}</td>
            </tr>
            <tr>
                <td>Niveau :</td>
                <td>{{ $inscription->niveau ?? '—' }}</td>
            </tr>
            <tr>
                <td>Année académique :</td>
                <td>{{ $inscription->annee_academique }}</td>
            </tr>
        </table>
    </div>

    <div class="body-text">
        Atteste que l'étudiant(e) nommé(e) ci-dessus est régulièrement inscrit(e)
        à l'Université d'Abomey-Calavi (UAC) pour l'année académique
        <strong>{{ $inscription->annee_academique }}</strong>.
    </div>

    <div class="closing-text">
        Cette attestation a été délivrée à l'intéressé(e) pour servir et valoir ce que de droit.
    </div>

    {{-- Signature --}}
    <div class="signature-section">
        <div class="sig-left">
            <div class="qr-box">QR Code<br>vérification</div>
        </div>
        <div class="sig-right">
            <div class="sig-date">
                Fait à Abomey-Calavi le
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </div>
            <div class="sig-title">Le Vice-Recteur chargé des<br>Affaires Académiques</div>
            <div style="height:50px"></div>
            <div class="sig-name">Professeur</div>
        </div>
    </div>

</body>
</html>