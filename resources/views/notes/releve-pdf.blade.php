<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Relevé de Notes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
            color: #000;
            background: #fff;
            padding: 20px 30px;
        }

        /* ── En-tête ── */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }

        .header-left {
            display: table-cell;
            width: 20%;
            vertical-align: middle;
            text-align: center;
        }

        .header-center {
            display: table-cell;
            width: 60%;
            vertical-align: middle;
            text-align: center;
        }

        .header-right {
            display: table-cell;
            width: 20%;
            vertical-align: middle;
            text-align: center;
        }

        .logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid #1a5c1a;
        }

        .etablissement {
            font-size: 10px;
            font-weight: bold;
            text-align: left;
            line-height: 1.5;
        }

        .titre-releve {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin: 8px 0 4px;
        }

        .numero-releve {
            font-size: 9px;
            color: #333;
        }

        /* ── Infos étudiant ── */
        .info-section {
            display: table;
            width: 100%;
            margin: 10px 0;
            border: 1px solid #000;
        }

        .info-left {
            display: table-cell;
            width: 50%;
            padding: 6px 10px;
            vertical-align: top;
            border-right: 1px solid #000;
        }

        .info-right {
            display: table-cell;
            width: 50%;
            padding: 6px 10px;
            vertical-align: top;
        }

        .info-line {
            font-size: 10px;
            margin-bottom: 3px;
            line-height: 1.5;
        }

        .info-line strong {
            font-weight: bold;
        }

        /* ── Tableau notes ── */
        .notes-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .notes-table th {
            background: #d0d0d0;
            border: 1px solid #000;
            padding: 5px 4px;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
        }

        .notes-table td {
            border: 1px solid #000;
            padding: 5px 4px;
            font-size: 10px;
            vertical-align: middle;
        }

        .notes-table td.matiere {
            text-align: left;
            padding-left: 6px;
        }

        .notes-table td.center {
            text-align: center;
        }

        .notes-table tr:nth-child(even) {
            background: #f5f5f5;
        }

        /* Couleurs résultats */
        .reussi {
            color: #006600;
            font-weight: bold;
        }

        .echoue {
            color: #cc0000;
            font-weight: bold;
        }

        /* ── Totaux ── */
        .totaux {
            margin: 8px 0;
            font-size: 11px;
            font-weight: bold;
        }

        .totaux p {
            margin-bottom: 3px;
        }

        /* ── Signature ── */
        .signature-section {
            display: table;
            width: 100%;
            margin-top: 20px;
        }

        .sig-left {
            display: table-cell;
            width: 50%;
            vertical-align: bottom;
            font-size: 9px;
            color: #555;
            font-style: italic;
        }

        .sig-right {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .sig-ville-date {
            font-size: 10px;
            margin-bottom: 8px;
        }

        .sig-titre {
            font-size: 10px;
            margin-bottom: 50px;
        }

        .sig-nom {
            font-size: 11px;
            font-weight: bold;
        }

        /* ── Filigrane ── */
        .watermark {
            position: fixed;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(0, 0, 0, 0.04);
            font-weight: bold;
            letter-spacing: 8px;
            white-space: nowrap;
            z-index: -1;
        }

        /* ── Pied de page ── */
        .footer {
            position: fixed;
            bottom: 10px;
            left: 30px;
            right: 30px;
            font-size: 8px;
            color: #555;
            font-style: italic;
            border-top: 1px solid #ccc;
            padding-top: 4px;
        }

        .separator {
            border: none;
            border-top: 2px solid #000;
            marg in: 6px 0;
        }

        .header-right {
            text-align: center;
        }

        .logo-uac {
            width: 65px;
            height: auto;
            display: block;
            margin: 0 auto 3px auto;
            /* espace entre image et texte */
        }

        .uac-text {
            font-size: 9px;
            line-height: 1.2;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- Filigrane --}}
    <div class="watermark">FAST-UAC</div>

    {{-- Pied de page --}}
    <div class="footer">
        N.B: Ce relevé ne peut en aucun cas tenir lieu d'attestation de Diplôme.
    </div>

    {{-- En-tête --}}
    <div class="header">
        <div class="header-left">
              <img src="{{ public_path('storage/photos/Universite-calavi_3-removebg-preview.png') }}" class="logo-uac">

            <div class="uac-text">
                Faculté des Sciences<br>
                et Techniques
            </div>
        </div>
        <div class="header-center">
            <div class="titre-releve">Relevé de Notes</div>
            <div class="numero-releve">
                N° {{ $numeroReleve ?? 'L' . date('y') . '-' . date('Y') . '/UAC/FAST/VD/SE/SSE' }}
            </div>
            <div style="font-size:9px;margin-top:3px">
                Année Académique : <strong>{{ $anneeAcademique }}</strong>
            </div>
        </div>
        <div class="header-right">
            <img src="{{ public_path('storage/photos/Universite-calavi_4-removebg-preview.png') }}" class="logo-uac">

            <div class="uac-text">
                Université<br>d'Abomey-Calavi
            </div>
        </div>
    </div>

    <hr class="separator">

    {{-- Infos étudiant --}}
    <div class="info-section">
        <div class="info-left">
            <div class="info-line"><strong>Grade :</strong> {{ $inscription?->filiere?->niveau ?? 'Licence' }}</div>
            <div class="info-line"><strong>Domaine :</strong> Sciences Et Technologies</div>
            <div class="info-line"><strong>Mention :</strong>
                {{ optional($inscription?->filiere?->departement)->nom ?? '—' }}</div>
            <div class="info-line"><strong>Spécialité :</strong> {{ $semestre?->nom ?? '—' }}
            </div>
            <div class="info-line"><strong>Semestre :</strong> {{ $semestre?->nom ?? ($semestreLabel ?? '—') }}</div>
        </div>
        <div class="info-right">
            <div class="info-line"><strong>Nom :</strong> {{ strtoupper($etudiant->nom) }}</div>
            <div class="info-line"><strong>Prénoms :</strong> {{ $etudiant->prenom }}</div>
            <div class="info-line"><strong>Sexe :</strong> {{ $etudiant->sexe }}</div>
            <div class="info-line">
                <strong>Matricule :</strong> {{ $etudiant->matricule ?? '—' }}
            </div>
            <div class="info-line">
                <strong>Date et lieu de naissance :</strong>
                {{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}
                à {{ $etudiant->lieu_naissance ?? '—' }}
            </div>
        </div>
    </div>

    {{-- Tableau des notes --}}
    <table class="notes-table">
        <thead>
            <tr>
                <th style="width:12%">Code UE</th>
                <th style="width:38%">Unité d'Enseignement (UE)</th>
                <th style="width:8%">Crédits</th>
                <th style="width:12%">Note/20</th>
                <th style="width:15%">Session</th>
                <th style="width:15%">Appréciation</th>
            </tr>
        </thead>
        <tbody>
            @forelse($notes as $note)
                @php
                    $noteValeur = $note->note ?? 0;

                    $reussie = $noteValeur >= 10;

                    $moisSaisie = $note->created_at ? $note->created_at->translatedFormat('F Y') : '—';

                    $sessionLabel =
                        ($note->session ?? '') === 'rattrapage' ? 'Rattrapage - ' . $moisSaisie : $moisSaisie;
                @endphp
                <tr>
                    <td class="center">{{ $note->matiere?->code ?? '—' }}</td>
                    <td class="matiere">{{ $note->matiere?->nom ?? '—' }}</td>
                    <td class="center">{{ $note->matiere?->credit ?? '—' }}</td>
                    <td class="center {{ $reussie ? 'reussi' : 'echoue' }}">{{ number_format($noteValeur, 2) }}</td>
                    <td class="center">{{ ucfirst($sessionLabel) }}</td>
                    <td class="center">{{ $note->appreciation ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:10px;color:#666">
                        Aucune note disponible
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totaux crédits --}}
    <div class="totaux">
        <p>Total des crédits du semestre : &nbsp;&nbsp;
            <strong>{{ $totalCreditsSemestre ?? $notes->sum(fn($n) => $n->matiere?->credit ?? 0) }}</strong>
        </p>
        <p>Total des crédits capitalisés : &nbsp;&nbsp; <strong>{{ $totalCredits }}</strong></p>
    </div>

    {{-- Signature --}}
    <div class="signature-section">
        <div class="sig-left">
            {{-- Espace pour tampon --}}
        </div>
        <div class="sig-right">
            <div class="sig-ville-date">
                Abomey-Calavi, le {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </div>
            <div class="sig-titre">Le Vice-Doyen,</div>
            <div class="sig-nom">{{ $signataire ?? 'Professeur ...' }}</div>
        </div>
    </div>

</body>

</html>
