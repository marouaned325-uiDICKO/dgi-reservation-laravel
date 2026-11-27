@php
    $r = $reservation;
    $ok = $type === 'confirmation';
    $couleur = $ok ? '#1A8969' : '#b42318';

    $nomUtilisateur = $r->utilisateur->name ?? $r->utilisateur->nom ?? '';
    $debut = \Carbon\Carbon::parse($r->date_reserv);
    $fin = \Carbon\Carbon::parse($r->date_fin ?? $r->date_reserv);
    $date = $debut->equalTo($fin)
        ? $debut->format('d/m/Y')
        : 'Du ' . $debut->format('d/m/Y') . ' au ' . $fin->format('d/m/Y');
    $horaire = ($r->heure_debut && $r->heure_fin)
        ? substr($r->heure_debut, 0, 5) . ' - ' . substr($r->heure_fin, 0, 5)
        : 'Journée entière';
    $reference = $r->reference ?? str_pad((string) $r->id, 5, '0', STR_PAD_LEFT);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background:#f3f5f4;font-family:Arial,Helvetica,sans-serif;color:#333;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f5f4;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e3e8e5;">

                {{-- En-tête --}}
                <tr>
                    <td style="background:{{ $couleur }};padding:24px 30px;color:#ffffff;border-bottom:4px solid #D4AF37;">
                        <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.9;">Direction Générale des Impôts</div>
                        <div style="font-size:22px;font-weight:bold;margin-top:6px;">
                            {{ $ok ? 'Réservation confirmée' : 'Réservation refusée' }}
                        </div>
                    </td>
                </tr>

                {{-- Message --}}
                <tr>
                    <td style="padding:28px 30px 6px;font-size:15px;line-height:1.6;">
                        <p style="margin:0 0 14px;">Bonjour <strong>{{ $nomUtilisateur }}</strong>,</p>
                        <p style="margin:0 0 18px;">{{ $texte }}</p>
                    </td>
                </tr>

                {{-- Récapitulatif --}}
                <tr>
                    <td style="padding:0 30px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6faf8;border:1px solid #d9ebe3;border-radius:10px;">
                            <tr>
                                <td style="padding:14px 20px;font-size:14px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="padding:6px 0;color:#6b7a73;width:100px;">Référence</td>
                                            <td style="padding:6px 0;font-weight:bold;">N° {{ $reference }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0;color:#6b7a73;">Salle</td>
                                            <td style="padding:6px 0;font-weight:bold;">{{ $r->salle->nom ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0;color:#6b7a73;">Date</td>
                                            <td style="padding:6px 0;font-weight:bold;">{{ $date }}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding:6px 0;color:#6b7a73;">Horaire</td>
                                            <td style="padding:6px 0;font-weight:bold;">{{ $horaire }}</td>
                                        </tr>
                                        @if (! $ok && ! empty($r->motif_refus))
                                        <tr>
                                            <td style="padding:6px 0;color:#6b7a73;vertical-align:top;">Motif</td>
                                            <td style="padding:6px 0;color:#b42318;">{{ $r->motif_refus }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Bouton --}}
                <tr>
                    <td align="center" style="padding:24px 30px 4px;">
                        <a href="{{ url('/') }}"
                           style="display:inline-block;background:#1A8969;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 28px;border-radius:24px;">
                            Voir mes réservations
                        </a>
                    </td>
                </tr>

                {{-- Informations --}}
                <tr>
                    <td style="padding:20px 30px 4px;font-size:14px;line-height:1.6;color:#555;">
                        @if ($ok)
                            <p style="margin:0 0 10px;">
                                📎 Votre <strong>attestation de réservation</strong> (PDF officiel) est jointe à ce message.
                                Conservez-la et présentez-la si nécessaire.
                            </p>
                            <p style="margin:0;">
                                En cas d'empêchement, annulez votre réservation depuis la plateforme afin de libérer la salle.
                            </p>
                        @else
                            <p style="margin:0;">
                                Vous pouvez effectuer une nouvelle demande pour une autre date ou une autre salle depuis la plateforme.
                            </p>
                        @endif
                    </td>
                </tr>

                {{-- Signature --}}
                <tr>
                    <td style="padding:20px 30px 26px;font-size:14px;line-height:1.6;">
                        Cordialement,<br>
                        <strong>Direction Générale des Impôts</strong><br>
                        <span style="color:#6b7a73;">Service de réservation des salles</span>
                    </td>
                </tr>

                {{-- Pied --}}
                <tr>
                    <td style="background:#f3f5f4;padding:14px 30px;font-size:11.5px;color:#8a9a92;text-align:center;border-top:1px solid #e3e8e5;">
                        Message automatique, merci de ne pas y répondre. · Direction Générale des Impôts - Burkina Faso
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>