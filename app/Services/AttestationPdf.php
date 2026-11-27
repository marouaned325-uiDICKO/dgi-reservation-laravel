<?php

namespace App\Services;

use App\Models\Reservation;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\Builder\Builder;

class AttestationPdf
{
    /** Génère le contenu binaire du PDF de l'attestation. */
    public static function generer(Reservation $reservation): string
    {
        $reservation->load(['salle.direction', 'utilisateur', 'traitePar']);

        $debut = Carbon::parse($reservation->date_reserv);
        $fin = $reservation->date_fin ? Carbon::parse($reservation->date_fin) : $debut;
        $periode = $debut->isSameDay($fin)
            ? $debut->format('d/m/Y')
            : $debut->format('d/m/Y') . ' au ' . $fin->format('d/m/Y');

        $hd = $reservation->heure_debut ? substr($reservation->heure_debut, 0, 5) : null;
        $hf = $reservation->heure_fin ? substr($reservation->heure_fin, 0, 5) : null;
        $horaire = ($hd && $hf) ? $hd . ' - ' . $hf
            : ($hd ? 'À partir de ' . $hd
            : ($hf ? "Jusqu'à " . $hf : 'Journée entière'));

        $direction = is_object($reservation->direction)
            ? ($reservation->direction->nom_direction ?? '-')
            : ($reservation->direction ?: '-');
        $service = is_object($reservation->service)
            ? ($reservation->service->nom_service ?? '-')
            : ($reservation->service ?: '-');

        $valideur = $reservation->traitePar;
        $roleValideur = $valideur
            ? ($valideur->role === 'admin'
                ? ($valideur->libelle_role ?? 'Administrateur')
                : ($valideur->role === 'gestionnaire' ? 'Gestionnaire' : ucfirst((string) $valideur->role)))
            : '';

        // Logo intégré dans le PDF (image encodée)
        $logoPath = public_path('images/logo_dgi.jpeg');
        $logo = is_file($logoPath)
            ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        // QR code
        $qr = (new Builder(
            data: url('/verification/' . $reservation->reference),
            size: 200,
            margin: 4,
        ))->build()->getDataUri();

        $html = view('attestations.reservation', [
            'r'              => $reservation,
            'salle'          => $reservation->salle,
            'demandeur'      => $reservation->utilisateur,
            'direction'      => $direction,
            'service'        => $service,
            'periode'        => $periode,
            'horaire'        => $horaire,
            'valideur'       => $valideur,
            'roleValideur'   => $roleValideur,
            'dateValidation' => $reservation->traite_le
                ? Carbon::parse($reservation->traite_le)->format('d/m/Y à H:i')
                : '-',
            'logo'           => $logo,
            'qr'             => $qr,
            'genereLe'       => now()->format('d/m/Y à H:i'),
        ])->render();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);
        $options->setChroot(base_path());

        $pdf = new Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return $pdf->output();
    }

    /** Nom du fichier, ex. Attestation_RES-2026-0034.pdf */
    public static function nomFichier(Reservation $reservation): string
    {
        return 'Attestation_' . preg_replace('/[^A-Za-z0-9_-]/', '_', (string) $reservation->reference) . '.pdf';
    }
}