<?php

namespace Tests\Feature;

use App\Models\Direction;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Matrice de tests fonctionnels T01 Ã  T18 du rapport (section VI).
 * Chaque mÃ©thode correspond Ã  une ligne de la matrice.
 *
 * ATTENTION : RefreshDatabase vide la base. Ces tests ne tournent que sur une base
 * dont le nom finit par Â« _test Â» (voir beforeRefreshingDatabase).
 */
class PlateformeReservationTest extends TestCase
{
    use RefreshDatabase;

    private const ROLE_AGENT = 'agent';

    private Direction $dirA;
    private Direction $dirB;
    private Salle $salle;      // salle de la direction A, capacitÃ© 20
    private Salle $salleB;     // salle de la direction B
    private User $agent;
    private User $agent2;
    private User $gest;        // gestionnaire de la direction A
    private User $gestB;       // gestionnaire de la direction B

    /** Garde-fou : refuse de vider une base qui n'est pas une base de test. */
    protected function beforeRefreshingDatabase(): void
    {
        $connexion = config('database.default');
        $base = (string) config("database.connections.$connexion.database");

        if (! str_ends_with($base, '_test')) {
            throw new \RuntimeException(
                "SÃ©curitÃ© : la base Â« $base Â» n'est pas une base de test (nom attendu : *_test). Tests annulÃ©s."
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake(); // aucun courriel rÃ©el pendant les tests

        $this->dirA = Direction::forceCreate(['nom_direction' => 'Direction A']);
        $this->dirB = Direction::forceCreate(['nom_direction' => 'Direction B']);

        $this->salle  = $this->creerSalle($this->dirA, 'Salle A1', 20);
        $this->salleB = $this->creerSalle($this->dirB, 'Salle B1', 20);

        $this->agent  = $this->creerUser(self::ROLE_AGENT, $this->dirA, 'agent1@test.bf');
        $this->agent2 = $this->creerUser(self::ROLE_AGENT, $this->dirA, 'agent2@test.bf');
        $this->gest   = $this->creerUser('gestionnaire', $this->dirA, 'gest.a@test.bf');
        $this->gestB  = $this->creerUser('gestionnaire', $this->dirB, 'gest.b@test.bf');
    }

    // ------------------------------------------------------------------ outils

    private function creerSalle(Direction $d, string $nom, int $capacite): Salle
    {
        $salle = new Salle();
        $salle->forceFill([
            'direction_id' => $d->id,
            'nom' => $nom,
            'statut' => 'disponible',
            'capacite' => $capacite,
        ])->save();

        return $salle;
    }

    private function creerUser(string $role, ?Direction $d, string $email): User
    {
        $user = new User();
        $user->forceFill([
            'name' => ucfirst($role) . ' ' . $email,
            'email' => $email,
            'password' => 'MotDePasse123',
            'role' => $role,
            'direction_id' => $d?->id,
            'doit_changer_mot_de_passe' => false,
        ])->save();

        return $user;
    }

    private function creerReservation(User $user, Salle $salle, string $statut, string $date, ?string $debut, ?string $fin): Reservation
    {
        return Reservation::forceCreate([
            'user_id' => $user->id,
            'salle_id' => $salle->id,
            'motif' => 'RÃ©union',
            'statut' => $statut,
            'email' => $user->email,
            'date_reserv' => $date,
            'date_fin' => $date,
            'heure_debut' => $debut,
            'heure_fin' => $fin,
            'nombre' => 5,
        ]);
    }

    private function donnees(array $surcharge = []): array
    {
        $jour = Carbon::now()->addDays(10)->toDateString();

        return array_merge([
            'motif' => 'RÃ©union',
            'date_debut' => $jour,
            'date_fin' => $jour,
            'heure_debut' => '10:00',
            'heure_fin' => '12:00',
            'nombre' => 10,
            'salle_id' => $this->salle->id,
        ], $surcharge);
    }

    private function jour(int $plus = 10): string
    {
        return Carbon::now()->addDays($plus)->toDateString();
    }

    // ------------------------------------------------------------ Authentification

    /** T01 : mauvais mot de passe */
    public function test_t01_connexion_refusee_avec_un_mauvais_mot_de_passe(): void
    {
        $this->post('/login', ['email' => $this->agent->email, 'password' => 'mauvais'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /** T02 : limitation des tentatives (5 essais) */
    public function test_t02_connexion_bloquee_apres_trop_de_tentatives(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $this->agent->email, 'password' => 'mauvais']);
        }

        // 6e tentative avec le BON mot de passe : doit rester refusÃ©e
        $this->post('/login', ['email' => $this->agent->email, 'password' => 'MotDePasse123']);

        $this->assertGuest();
    }

    // ------------------------------------------------------------------ RÃ©servation

    /** T03 : rÃ©server une salle disponible */
    public function test_t03_demande_enregistree_en_attente(): void
    {
        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees())
            ->assertRedirect();

        $this->assertDatabaseHas('reservations', [
            'user_id' => $this->agent->id,
            'salle_id' => $this->salle->id,
            'statut' => 'en_attente',
        ]);
    }

    /** T04 : nombre de participants supÃ©rieur Ã  la capacitÃ© */
    public function test_t04_capacite_depassee_rejetee(): void
    {
        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees(['nombre' => 21]))
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('reservations', 0);
    }

    /** T05 : date passÃ©e */
    public function test_t05_date_passee_rejetee(): void
    {
        $hier = Carbon::now()->subDay()->toDateString();

        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees(['date_debut' => $hier, 'date_fin' => $hier]))
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('reservations', 0);
    }

    /** T06 : crÃ©neau dÃ©jÃ  confirmÃ© */
    public function test_t06_creneau_deja_confirme_rejete(): void
    {
        $this->creerReservation($this->agent2, $this->salle, 'confirmee', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees())
            ->assertSessionHasErrors();

        $this->assertDatabaseCount('reservations', 1);
    }

    /** T07 : disponibilitÃ© calculÃ©e sur la pÃ©riode demandÃ©e (date future) */
    public function test_t07_disponibilite_a_une_date_future(): void
    {
        $jour = $this->jour(15);
        $this->creerReservation($this->agent2, $this->salle, 'confirmee', $jour, '10:00:00', '12:00:00');

        // 11 h - 13 h : chevauche le crÃ©neau confirmÃ© -> refusÃ©
        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees([
                'date_debut' => $jour, 'date_fin' => $jour, 'heure_debut' => '11:00', 'heure_fin' => '13:00',
            ]))
            ->assertSessionHasErrors();

        // 12 h - 14 h : juste aprÃ¨s le crÃ©neau confirmÃ© -> acceptÃ©
        $this->actingAs($this->agent)
            ->post('/reserver', $this->donnees([
                'date_debut' => $jour, 'date_fin' => $jour, 'heure_debut' => '12:00', 'heure_fin' => '14:00',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reservations', ['user_id' => $this->agent->id, 'statut' => 'en_attente']);
    }

    // ------------------------------------------------------------ Validation / refus

    /** T08 : le gestionnaire confirme une demande */
    public function test_t08_validation_confirme_et_cree_une_notification(): void
    {
        $r = $this->creerReservation($this->agent, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->gest)
            ->post("/valider/{$r->id}", ['action' => 'valider'])
            ->assertRedirect(route('validation.index'));

        $r->refresh();
        $this->assertSame('confirmee', $r->statut);
        $this->assertSame($this->gest->id, (int) $r->traite_par);
        $this->assertNotNull($r->traite_le);

        $this->assertDatabaseHas('notifs_reservations', [
            'user_id' => $this->agent->id,
            'reservation_id' => $r->id,
            'type' => 'confirmation',
        ]);
    }

    /** T09 : deux demandes concurrentes, confirmation de A -> B refusÃ©e automatiquement */
    public function test_t09_demande_concurrente_refusee_automatiquement(): void
    {
        $a = $this->creerReservation($this->agent, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');
        $b = $this->creerReservation($this->agent2, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->gest)->post("/valider/{$a->id}", ['action' => 'valider']);

        $this->assertSame('confirmee', $a->fresh()->statut);

        $b->refresh();
        $this->assertSame('refusee', $b->statut);
        $this->assertStringContainsString('indisponible', (string) $b->motif_refus);

        $this->assertDatabaseHas('notifs_reservations', ['reservation_id' => $b->id, 'type' => 'refus']);
        $this->assertSame(1, Reservation::where('salle_id', $this->salle->id)->where('statut', 'confirmee')->count());
    }

    /**
     * T10 : une seule rÃ©servation confirmÃ©e par crÃ©neau, mÃªme si le gestionnaire
     * tente de valider la seconde demande aprÃ¨s la premiÃ¨re.
     * (La simultanÃ©itÃ© rÃ©elle de deux navigateurs se vÃ©rifie Ã  la main : voir le rapport.)
     */
    public function test_t10_une_seule_confirmation_par_creneau(): void
    {
        $a = $this->creerReservation($this->agent, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');
        $b = $this->creerReservation($this->agent2, $this->salle, 'en_attente', $this->jour(), '11:00:00', '13:00:00');

        $this->actingAs($this->gest)->post("/valider/{$a->id}", ['action' => 'valider']);
        $this->actingAs($this->gest)->post("/valider/{$b->id}", ['action' => 'valider']);

        $this->assertSame(1, Reservation::where('salle_id', $this->salle->id)->where('statut', 'confirmee')->count());
        $this->assertNotSame('confirmee', $b->fresh()->statut);
    }

    /** T11 : une demande dÃ©jÃ  traitÃ©e ne peut pas Ãªtre confirmÃ©e Ã  nouveau */
    public function test_t11_demande_deja_refusee_non_reconfirmable(): void
    {
        $r = $this->creerReservation($this->agent, $this->salle, 'refusee', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->gest)->post("/valider/{$r->id}", ['action' => 'valider']);

        $this->assertSame('refusee', $r->fresh()->statut);
    }

    /** T12 : refus sans motif bloquÃ©, refus avec motif enregistrÃ© */
    public function test_t12_refus_exige_un_motif(): void
    {
        $r = $this->creerReservation($this->agent, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->gest)
            ->post("/valider/{$r->id}", ['action' => 'refuser'])
            ->assertSessionHasErrors('motif_refus');
        $this->assertSame('en_attente', $r->fresh()->statut);

        $this->actingAs($this->gest)
            ->post("/valider/{$r->id}", ['action' => 'refuser', 'motif_refus' => 'Salle rÃ©servÃ©e pour la hiÃ©rarchie'])
            ->assertRedirect(route('validation.index'));

        $r->refresh();
        $this->assertSame('refusee', $r->statut);
        $this->assertSame('Salle rÃ©servÃ©e pour la hiÃ©rarchie', $r->motif_refus);
        $this->assertDatabaseHas('notifs_reservations', ['reservation_id' => $r->id, 'type' => 'refus']);
    }

    // ------------------------------------------------------------------ Autorisation

    /** T13 : un gestionnaire ne traite pas les demandes d'une autre direction */
    public function test_t13_gestionnaire_autre_direction_refuse(): void
    {
        $agentB = $this->creerUser(self::ROLE_AGENT, $this->dirB, 'agent.b@test.bf');
        $r = $this->creerReservation($agentB, $this->salleB, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->gest) // gestionnaire de la direction A
            ->post("/valider/{$r->id}", ['action' => 'valider'])
            ->assertForbidden();

        $this->assertSame('en_attente', $r->fresh()->statut);
    }

    /** T14 : un agent ne peut pas ouvrir ni annuler la demande d'un autre agent (identifiant dans l'URL) */
    public function test_t14_agent_ne_peut_pas_acceder_a_la_demande_d_un_autre(): void
    {
        $r = $this->creerReservation($this->agent2, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->agent)->get("/modifier/{$r->id}")->assertForbidden();
        $this->actingAs($this->agent)->post("/annuler/{$r->id}")->assertForbidden();

        $this->assertSame('en_attente', $r->fresh()->statut);
    }

    // ------------------------------------------------------------------ Attestation

    /** T15 : attestation refusÃ©e pour une demande en attente */
    public function test_t15_attestation_refusee_si_demande_en_attente(): void
    {
        $r = $this->creerReservation($this->agent, $this->salle, 'en_attente', $this->jour(), '10:00:00', '12:00:00');

        $this->actingAs($this->agent)
            ->get("/reservations/{$r->id}/attestation")
            ->assertForbidden();
    }

    /** T16 : attestation PDF gÃ©nÃ©rÃ©e pour une demande confirmÃ©e */
    public function test_t16_attestation_pdf_pour_demande_confirmee(): void
    {
        $r = $this->creerReservation($this->agent, $this->salle, 'confirmee', $this->jour(), '10:00:00', '12:00:00');
        $r->forceFill(['traite_par' => $this->gest->id, 'traite_le' => now()])->save();

        $reponse = $this->actingAs($this->agent)->get("/reservations/{$r->id}/attestation");

        $reponse->assertOk();
        $this->assertStringContainsString('pdf', (string) $reponse->headers->get('content-type'));
    }

    // ------------------------------------------------------------------ Compte

    /** T17 : lien d'activation signÃ©, expirable (3 jours), non falsifiable */
    public function test_t17_lien_d_activation_signe_et_expirable(): void
    {
        $nouveau = $this->creerUser(self::ROLE_AGENT, $this->dirA, 'nouveau@test.bf');
        $nouveau->forceFill(['doit_changer_mot_de_passe' => true])->save();

        // lien valide -> connecte et envoie sur Â« changer le mot de passe Â»
        $valide = URL::temporarySignedRoute('compte.activation', now()->addDays(3), ['user' => $nouveau->id]);
        $this->get($valide)->assertRedirect(route('mot-de-passe.changer'));
        $this->post('/logout');

        // lien sans signature -> refusÃ©
        $this->get(route('compte.activation', ['user' => $nouveau->id]))->assertForbidden();

        // lien dont la date de validitÃ© est dÃ©passÃ©e -> refusÃ©
        $perime = URL::temporarySignedRoute('compte.activation', now()->subMinute(), ['user' => $nouveau->id]);
        $this->get($perime)->assertForbidden();
    }

    /** T18 : un agent ne peut pas ouvrir la liste des demandes Ã  valider */
    public function test_t18_agent_refuse_sur_la_page_de_validation(): void
    {
        $this->actingAs($this->agent)->get('/a-valider')->assertForbidden();
    }
}
