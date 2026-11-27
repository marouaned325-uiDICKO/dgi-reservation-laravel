@php
    $r = $reservation;
    $nomUtilisateur = $r->utilisateur->name ?? $r->utilisateur->nom ?? '';
    $debut = \Carbon\Carbon::parse($r->date_reserv);
    $fin = \Carbon\Carbon::parse($r->date_fin ?? $r->date_reserv);
    $date = $debut->equalTo($fin)
        ? $debut->format('d/m/Y')
        : 'Du ' . $debut->format('d/m/Y') . ' au ' . $fin->format('d/m/Y');
    $horaire = ($r->heure_debut && $r->heure_fin)
        ? substr($r->heure_debut, 0, 5) . ' - ' . substr($r->heure_fin, 0, 5)
        : 'Journée entière';
    $reference = str_pad((string) $r->id, 5, '0', STR_PAD_LEFT);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Confirmation de réservation N° {{ $reference }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; margin: 0; }
        .bandeau { background: #1A8969; color: #fff; padding: 28px 40px; border-bottom: 5px solid #D4AF37; }
        .bandeau .org { font-size: 10px; letter-spacing: 1px; text-transform: uppercase; }
        .bandeau h1 { margin: 8px 0 0; font-size: 21px; }
        .contenu { padding: 30px 40px; }
        .ref { text-align: right; color: #6b7a73; font-size: 11px; margin-bottom: 16px; }
        .ref strong { color: #1A8969; font-size: 14px; }
        p { line-height: 1.6; }
        .statut { background: #e8f5e9; color: #1A8969; font-weight: bold; padding: 4px 12px; font-size: 11px; }
        table.recap { width: 100%; border-collapse: collapse; margin: 18px 0 24px; }
        table.recap td { padding: 11px 14px; border: 1px solid #d9ebe3; }
        table.recap td.lib { background: #f6faf8; color: #5b6b63; width: 28%; font-weight: bold; }
        .consignes { background: #fafafa; border-left: 3px solid #1A8969; padding: 12px 16px; }
        .consignes ul { margin: 6px 0 0 16px; padding: 0; }
        .consignes li { margin-bottom: 4px; }
        .signature { margin-top: 32px; }
        .pied { position: fixed; bottom: 0; left: 0; right: 0; padding: 12px 40px;
                border-top: 1px solid #e3e8e5; font-size: 9.5px; color: #8a9a92; text-align: center; }
    </style>
</head>
<body>

    <div class="bandeau">
        <div class="org">Direction Générale des Impôts - Burkina Faso</div>
        <h1>Confirmation de réservation de salle</h1>
    </div>

    <div class="contenu">
        <div class="ref">Référence : <strong>N° {{ $reference }}</strong></div>

        <p>Bonjour <strong>{{ $nomUtilisateur }}</strong>,</p>
        <p>La Direction Générale des Impôts confirme votre réservation. &nbsp;<span class="statut">CONFIRMÉE</span></p>

        <table class="recap">
            <tr><td class="lib">Salle</td><td>{{ $r->salle->nom ?? '-' }}</td></tr>
            <tr><td class="lib">Date</td><td>{{ $date }}</td></tr>
            <tr><td class="lib">Horaire</td><td>{{ $horaire }}</td></tr>
            <tr><td class="lib">Demandeur</td><td>{{ $nomUtilisateur }}</td></tr>
        </table>

        <div class="consignes">
            <strong>À retenir</strong>
            <ul>
                <li>Merci de respecter les horaires de réservation.</li>
                <li>Laissez la salle propre et en ordre après utilisation.</li>
                <li>En cas d'empêchement, annulez votre réservation depuis la plateforme.</li>
            </ul>
        </div>

        <div class="signature">
            Cordialement,<br>
            <strong>Direction Générale des Impôts</strong><br>
            Service de réservation des salles
        </div>
    </div>

    <div class="pied">Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}</div>

</body>
</html>