<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Cursus — {{ $etudiant->prenom }} {{ $etudiant->nom }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            color: #1e293b;
            background: #fff;
            padding: 20px 25px;
        }

        /* ── EN-TÊTE ── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-left {
            font-size: 13px;
            font-weight: 700;
            color: #1e40af;
        }

        .header-right {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
        }

        /* ── INFOS ÉTUDIANT ── */
        .student-info {
            margin-bottom: 14px;
            line-height: 1.8;
        }

        .student-info .name {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .student-info span {
            font-size: 10px;
            color: #334155;
        }

        .student-grid {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        /* ── SECTION ANNÉE ── */
        .annee-block {
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            overflow: hidden;
        }

        .annee-title {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 12px;
            border-bottom: 1px solid #bfdbfe;
        }

        /* ── TABLEAU NOTES ── */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        thead tr th {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            text-align: center;
            font-weight: 600;
            color: #475569;
        }

        thead tr.session-header th {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 9px;
        }

        thead tr.col-header th {
            background: #f8fafc;
            color: #64748b;
            font-size: 8px;
        }

        tbody td {
            border: 1px solid #e2e8f0;
            padding: 5px 6px;
            vertical-align: middle;
        }

        .td-matiere {
            text-align: left;
            min-width: 140px;
        }

        .td-center {
            text-align: center;
        }

        .note-ok {
            color: #16a34a;
            font-weight: 700;
        }

        .note-fail {
            color: #dc2626;
            font-weight: 700;
        }

        .note-old {
            color: #d97706;
            font-weight: 700;
        }

        /* validation antérieure */

        /* ── TOTAL CRÉDITS ── */
        .total-credits {
            text-align: center;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 10px;
            padding: 6px;
            border-top: 1px solid #bfdbfe;
            background: #eff6ff;
        }

        /* ── TABLEAU RÉCAP FINAL ── */
        .recap-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .recap-table th {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            text-align: center;
            padding: 6px;
            border: 1px solid #bfdbfe;
            font-size: 10px;
        }

        .recap-table td {
            text-align: center;
            padding: 8px;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 12px;
        }

        .recap-title {
            text-align: center;
            color: #1d4ed8;
            font-weight: 700;
            font-size: 11px;
            padding: 8px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
        }

        /* ── FOOTER ── */
        .footer {
            margin-top: 16px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 8px;
            color: #94a3b8;
        }

        /* ── PAGE BREAK ── */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    {{-- 
     EN-TÊTE
 --}}
    <div class="header">
        <div class="header-right">{{ $etudiant->prenom }} {{ $etudiant->nom }}</div>
    </div>

    {{-- INFOS ÉTUDIANT --}}
    <div class="student-info">
        <div class="name">{{ $etudiant->prenom }} {{ $etudiant->nom }}</div>
        <div class="student-grid" style="margin-top:4px">
            <span><strong>Matricule :</strong> {{ $etudiant->matricule ?? '—' }}</span>
            <span><strong>Date de Naissance :</strong> {{ $etudiant->date_naissance?->format('d/m/Y') ?? '—' }}</span>
            <span><strong>Sexe :</strong> {{ $etudiant->sexe === 'M' ? 'M' : 'F' }}</span>
            @if ($etudiant->telephone)
                <span><strong>Téléphone :</strong> {{ $etudiant->telephone }}</span>
            @endif
            @if ($etudiant->user?->email)
                <span><strong>Email :</strong> {{ $etudiant->user->email }}</span>
            @endif
        </div>
    </div>

    {{-- 
     NOTES PAR ANNÉE
 --}}
    @php $inscriptionIndex = 0; @endphp

    @foreach ($inscriptions as $inscription)
        @php
            $annee = $inscription->annee_academique;
            $filiere = $inscription->filiere;
            $niveau = $inscription->niveau ?? '';
            $notes = $notesParAnnee->get($annee, collect());

            // Grouper par matière → notes normale + rattrapage
            $notesFinales = collect();
            foreach ($notes->groupBy('matiere_id') as $matiereId => $groupNotes) {
                $normale = $groupNotes->where('session', 'normale')->first();
                $rattrapage = $groupNotes->where('session', 'rattrapage')->first();
                $notesFinales->push([
                    'matiere' => $normale?->matiere ?? $rattrapage?->matiere,
                    'normale' => $normale,
                    'rattrapage' => $rattrapage,
                ]);
            }
            $notesFinales = $notesFinales->sortBy(fn($n) => $n['matiere']?->code ?? $n['matiere']?->nom);

            // Crédits validés
            $creditsValides = 0;

            foreach ($notesFinales as $row) {
                $noteNormale = $row['normale']?->note;
                $noteRattrapage = $row['rattrapage']?->note;

                if ($noteNormale !== null && $noteNormale >= 10) {
                    $noteFinale = $noteNormale;
                } elseif ($noteNormale !== null && $noteNormale < 10 && $noteRattrapage !== null) {
                    $noteFinale = $noteRattrapage;
                } elseif ($noteNormale === null && $noteRattrapage !== null) {
                    $noteFinale = $noteRattrapage;
                } else {
                    $noteFinale = null;
                }

                if (($noteFinale ?? 0) >= 10) {
                    $creditsValides += (int) ($row['matiere']?->credit ?? 0);
                }
            }
            // Crédits validés
            $creditsValides = 0;

            foreach ($notesFinales as $row) {
                $noteNormale = $row['normale']?->note;
                $noteRattrapage = $row['rattrapage']?->note;

                if ($noteNormale !== null && $noteNormale >= 10) {
                    $noteFinale = $noteNormale;
                } elseif ($noteNormale !== null && $noteNormale < 10 && $noteRattrapage !== null) {
                    $noteFinale = $noteRattrapage;
                } elseif ($noteNormale === null && $noteRattrapage !== null) {
                    $noteFinale = $noteRattrapage;
                } else {
                    $noteFinale = null;
                }

                if (($noteFinale ?? 0) >= 10) {
                    $creditsValides += (int) ($row['matiere']?->credit ?? 0);
                }
            }

            $inscriptionIndex++;
        @endphp

        <div class="annee-block">

            {{-- Titre de la section --}}
            <div class="annee-title">
                {{ $filiere?->nom ?? '—' }} ({{ $annee }})
                @if ($niveau)
                    · {{ $niveau }}
                @endif
            </div>

            @if ($notes->isEmpty())
                <div style="padding:10px;color:#94a3b8;text-align:center">
                    Aucune note disponible pour cette année
                </div>
            @else
                {{-- Tableau --}}
                <table>
                    <thead>
                        <tr class="session-header">
                            <th rowspan="2" style="text-align:left;padding-left:8px">Unité d'Enseignement</th>
                            <th rowspan="2">Crédit</th>
                            <th colspan="4" style="color:#1d4ed8">Session normale</th>
                            <th colspan="4" style="color:#0f766e">Session de remplacement</th>
                        </tr>
                        <tr class="col-header">
                            <th>ECRIT</th>
                            <th>TP</th>
                            <th>ORAL</th>
                            <th>MOY</th>
                            <th>ECRIT</th>
                            <th>TP</th>
                            <th>ORAL</th>
                            <th>MOY</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notesFinales as $row)
                            @php
                                $matiere = $row['matiere'];
                                $normale = $row['normale'];
                                $rattrapage = $row['rattrapage'];

                                $noteNorm = $normale?->note ?? null;
                                $noteRattra = $rattrapage?->note ?? null;

                                // Note finale = rattrapage si ajourné en normale, sinon normale
                                $noteFinale = null;
                                if ($noteNorm !== null && $noteNorm >= 10) {
                                    $noteFinale = $noteNorm;
                                } elseif ($noteRattra !== null) {
                                    $noteFinale = $noteRattra;
                                } else {
                                    $noteFinale = $noteNorm;
                                }

                                $reussie = ($noteFinale ?? 0) >= 10;
                            @endphp
                            <tr
                                style="{{ $reussie && $noteFinale !== null ? 'background:#f0fdf4' : ($noteFinale !== null && !$reussie ? 'background:#fff1f2' : '') }}">
                                <td class="td-matiere">
                                    @if ($matiere?->code)
                                        <strong>{{ $matiere->code }}</strong>
                                    @endif
                                    @if ($matiere?->nom)
                                        ({{ $matiere->nom }})
                                    @endif
                                </td>
                                <td class="td-center" style="color:#1d4ed8;font-weight:700">
                                    {{ $matiere?->credit ?? '—' }}
                                </td>

                                {{-- Session normale --}}
                                <td class="td-center">
                                    @if ($noteNorm !== null)
                                        <span class="{{ $noteNorm >= 10 ? 'note-ok' : 'note-fail' }}">
                                            {{ number_format($noteNorm, 2) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="td-center">—</td>
                                <td class="td-center">—</td>
                                <td class="td-center">
                                    @if ($noteNorm !== null)
                                        <span class="{{ $noteNorm >= 10 ? 'note-ok' : 'note-fail' }}">
                                            {{ number_format($noteNorm, 2) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Session rattrapage --}}
                                <td class="td-center">
                                    @if ($noteRattra !== null)
                                        <span class="{{ $noteRattra >= 10 ? 'note-ok' : 'note-fail' }}">
                                            {{ number_format($noteRattra, 2) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="td-center">—</td>
                                <td class="td-center">—</td>
                                <td class="td-center">
                                    @if ($noteRattra !== null)
                                        <span class="{{ $noteRattra >= 10 ? 'note-ok' : 'note-fail' }}">
                                            {{ number_format($noteRattra, 2) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Total crédits --}}
                <div class="total-credits">
                    TOTAL DES CREDITS DES DISCIPLINES VALIDÉES : {{ $creditsValides }}
                </div>
            @endif
        </div>

        @if (!$loop->last)
            <div style="margin-bottom:12px"></div>
        @endif
    @endforeach

    {{-- RÉCAPITULATIF FINAL --}}
    @if ($inscriptions->count() >= 1)
        <div class="page-break"></div>

        <div class="header">
            <div class="header-right">{{ $etudiant->prenom }} {{ $etudiant->nom }}</div>
        </div>

        <div style="border:1px solid #bfdbfe;border-radius:4px;overflow:hidden;margin-top:20px">
            <div class="recap-title">TOTAUX DES CREDITS OBTENUS</div>
            <table class="recap-table">
                <thead>
                    <tr>
                        @foreach ($inscriptions as $insc)
                            <th>{{ $insc->filiere?->nom ?? $insc->annee_academique }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @foreach ($inscriptions as $insc)
                            @php
                                $notesInsc = $notesParAnnee->get($insc->annee_academique, collect());
                                $creditsInsc = 0;

                                foreach ($notesInsc->groupBy('matiere_id') as $mId => $gNotes) {
                                    $norm = $gNotes->where('session', 'normale')->first();
                                    $rattr = $gNotes->where('session', 'rattrapage')->first();

                                    $noteNormale = $norm?->note ?? null;
                                    $noteRattrapage = $rattr?->note ?? null;

                                    // Note finale selon logique normale/rattrapage
                                    if ($noteNormale !== null && $noteNormale >= 10) {
                                        // Admis en normale
                                        $noteFinale = $noteNormale;
                                    } elseif ($noteNormale !== null && $noteNormale < 10 && $noteRattrapage !== null) {
                                        // Ajourné en normale → rattrapage
                                        $noteFinale = $noteRattrapage;
                                    } else {
                                        $noteFinale = $noteNormale;
                                    }

                                    // Ajouter les crédits si admis
                                    if ($noteFinale !== null && $noteFinale >= 10) {
                                        $creditsInsc += $norm?->matiere?->credit ?? ($rattr?->matiere?->credit ?? 0);
                                    }
                                }
                            @endphp

                            <td>{{ $creditsInsc }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="footer">
        <span>* = validation antérieure ; &lt;-- = EU/ECUE correspondant ;</span>
        <span>Généré le {{ $dateGeneration }}</span>
    </div>

</body>

</html>
