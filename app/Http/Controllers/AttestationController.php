<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\AttestationPdf;
use Illuminate\Http\Request;

class AttestationController extends Controller
{
    /**
     * Attestation PDF de validation d'une réservation de salle.
     * Accessible : au demandeur, au gestionnaire de la direction de la salle, et à l'administrateur.
     */
    public function reservation(Request $request, Reservation $reservation)
    {
        $u = $request->user();
        $reservation->load(['salle.direction', 'utilisateur', 'traitePar']);

        $autorise = $u->role === 'admin'
            || (int) $reservation->user_id === (int) $u->id
            || (
                $u->role === 'gestionnaire'
                && $u->direction_id
                && (int) optional($reservation->salle)->direction_id === (int) $u->direction_id
            );

        abort_unless($autorise, 403, "Vous n'êtes pas autorisé à consulter cette attestation.");
        abort_unless($reservation->statut === 'confirmee', 403, "L'attestation n'est disponible que pour une réservation confirmée.");

        return response(AttestationPdf::generer($reservation), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => ($request->boolean('telecharger') ? 'attachment' : 'inline')
                . '; filename="' . AttestationPdf::nomFichier($reservation) . '"',
        ]);
    }
}