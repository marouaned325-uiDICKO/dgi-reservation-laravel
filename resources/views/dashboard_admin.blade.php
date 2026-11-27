@extends('layouts.dgi')

@section('title', 'Tableau de bord - DGI')

@section('content')
<style>
    .svg { width: 20px; height: 20px; flex-shrink: 0; }

    /* ===== Bannière ===== */
    .banner {
        background: linear-gradient(135deg, #1A8969 0%, #146e54 100%);
        border-radius: 14px; padding: 26px 30px; margin-bottom: 22px;
        display: flex; align-items: center; justify-content: space-between;
        color: white; flex-wrap: wrap; gap: 14px;
        position: relative; overflow: hidden; border-bottom: 3px solid #D4AF37;
    }
    .banner::after {
        content: ""; position: absolute; right: -60px; top: -80px;
        width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,0.06);
    }
    .banner .texte { position: relative; z-index: 1; }
    .banner .texte h2 { font-size: 21px; margin-bottom: 6px; font-weight: 700; }
    .banner .texte p { color: #d9f0e3; font-size: 14px; }
    .banner .direction-ligne {
        display: inline-flex; align-items: center; gap: 8px; margin-top: 10px;
        background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22);
        padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; color: white;
    }
    .banner .direction-ligne .svg { width: 16px; height: 16px; }
    .banner .droite { position: relative; z-index: 1; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    .banner .date-badge {
        background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22);
        padding: 10px 20px; border-radius: 10px; text-align: center;
        font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px;
    }
    .banner .date-badge .jour { font-size: 22px; font-weight: bold; display: block; letter-spacing: 0; }
    .banner .actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn-banniere {
        display: inline-flex; align-items: center; gap: 8px;
        background: white; color: #1A8969; text-decoration: none;
        font-size: 13px; font-weight: 700; padding: 10px 16px; border-radius: 22px;
        border: 2px solid white; transition: 0.2s ease;
    }
    .btn-banniere .svg { width: 16px; height: 16px; }
    .btn-banniere:hover { background: #D4AF37; border-color: #D4AF37; color: #1a1a1a; transform: translateY(-2px); }
    .btn-banniere.secondaire { background: transparent; color: white; border-color: rgba(255,255,255,0.7); }
    .btn-banniere.secondaire:hover { background: rgba(255,255,255,0.15); border-color: white; color: white; }

    /* ===== Titres de section ===== */
    .section-titre {
        font-size: 13px; font-weight: 700; color: #5b6b63;
        text-transform: uppercase; letter-spacing: 0.7px;
        margin: 30px 0 14px; display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: 8px;
    }
    .section-titre .texte-titre { display: flex; align-items: center; flex: 1; }
    .section-titre .texte-titre::before {
        content: ""; width: 4px; height: 16px; background: #D4AF37; border-radius: 2px; margin-right: 10px;
    }

    .btn-voir-tout {
        display: inline-flex; align-items: center; gap: 6px;
        background: white; color: #1A8969; border: 1.3px solid #1A8969;
        text-decoration: none; font-size: 12px; font-weight: 700;
        text-transform: none; letter-spacing: 0; padding: 6px 14px; border-radius: 20px; transition: 0.2s ease;
    }
    .btn-voir-tout .svg { width: 14px; height: 14px; }
    .btn-voir-tout:hover { background: #1A8969; color: white; }

    /* ===== Alertes ===== */
    .alerte-direction {
        display: flex; align-items: center; gap: 12px; padding: 13px 16px; margin-bottom: 14px;
        border-radius: 10px; font-size: 13.5px; font-weight: 600;
        background: #fff8e1; color: #7a5d05; border: 1px solid #ecd58a; border-left: 5px solid #D4AF37;
    }
    .alerte-direction a { color: #7a5d05; text-decoration: underline; }
    .alerte-direction a.bouton-alerte {
        margin-left: auto; background: #D4AF37; color: #1a1a1a; text-decoration: none;
        font-size: 12px; font-weight: 700; padding: 7px 16px; border-radius: 20px;
        white-space: nowrap; transition: 0.2s ease;
    }
    .alerte-direction a.bouton-alerte:hover { background: #1A8969; color: white; }

    /* ===== Cartes de statistiques ===== */
    .mini-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
    .mini-card {
        background: white; border-radius: 12px; padding: 16px 18px;
        display: flex; align-items: center; gap: 14px; border: 1px solid #eef1ef;
        transition: transform 0.2s ease, box-shadow 0.2s ease; min-width: 0;
    }
    .mini-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.07); }
    .mini-card.a-traiter { border-color: #ecd58a; background: #fffdf5; }
    .mini-icone {
        width: 44px; height: 44px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .ton-vert  { background: #e8f5e9; color: #1A8969; }
    .ton-bleu  { background: #e3f2fd; color: #1565c0; }
    .ton-or    { background: #fff6dd; color: #b8860b; }
    .ton-rouge { background: #fdeaea; color: #d9534f; }
    .ton-gris  { background: #eef1ef; color: #5b6b63; }
    .mini-card .valeur { font-size: 22px; font-weight: 800; color: #1a1a1a; line-height: 1.1; }
    .mini-card .libelle { font-size: 12px; color: #777; margin-top: 3px; }

    /* ===== Cartes boutons (section Activité des réservations uniquement) ===== */
    a.mini-card {
        text-decoration: none; color: inherit; cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    a.mini-card:hover {
        border-color: #1A8969; transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(26,137,105,0.16);
    }
    a.mini-card:active { transform: translateY(-1px); }
    a.mini-card:focus-visible { outline: 2px solid #D4AF37; outline-offset: 3px; }
    a.mini-card .fleche {
        margin-left: auto; width: 28px; height: 28px; border-radius: 50%;
        background: #f1f4f2; color: #5b6b63;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        transition: background 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }
    a.mini-card .fleche .svg { width: 14px; height: 14px; }
    a.mini-card:hover .fleche { background: #1A8969; color: #fff; transform: translateX(2px); }
    a.mini-card.a-traiter .fleche { background: #fbe9a8; color: #7a5d05; }

    /* ===== Occupation ===== */
    .occupation-card { background: white; border-radius: 12px; padding: 22px 26px; border: 1px solid #eef1ef; }
    .occupation-header {
        display: flex; justify-content: space-between; align-items: baseline;
        margin-bottom: 12px; flex-wrap: wrap; gap: 6px;
    }
    .occupation-header strong { font-size: 26px; color: #1A8969; }
    .occupation-header span { font-size: 12.5px; color: #888; }
    .barre-fond { background: #f0f0f0; border-radius: 20px; height: 10px; overflow: hidden; display: flex; }
    .barre-segment { height: 100%; transition: width 0.6s ease; }
    .legende-barre { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 14px; font-size: 12.5px; color: #555; }
    .legende-barre span { display: inline-flex; align-items: center; gap: 7px; }
    .legende-barre i { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

    /* ===== Graphiques ===== */
    .graphiques-grille { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
    .graphique-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #eef1ef; }
    .graphique-card h4 { font-size: 13px; color: #444; margin-bottom: 14px; text-align: center; font-weight: 700; }
    .graphique-canvas-wrapper { max-width: 230px; margin: 0 auto; }
    .graphique-vide { text-align: center; color: #999; font-size: 13px; padding: 40px 0; }

    /* ===== Tableaux ===== */
    .table-wrapper {
        background: white; border-radius: 12px; overflow-x: auto;
        -webkit-overflow-scrolling: touch; border: 1px solid #eef1ef;
    }
    table { width: 100%; background: white; border-collapse: collapse; }
    th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #f0f0f0; font-size: 13px; white-space: nowrap; }
    th {
        background: #1A8969; color: white; font-weight: 600;
        text-transform: uppercase; font-size: 11px; letter-spacing: 0.4px;
    }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #f7faf8; }
    td { color: #333; }
    td.col-ref { font-weight: 700; color: #555; font-size: 12.5px; }
    .table-direction td.nb, .table-direction th.nb { text-align: center; }

    .cellule-nom { display: flex; align-items: center; gap: 10px; }
    .avatar {
        width: 30px; height: 30px; border-radius: 50%; background: #e8f5e9; color: #1A8969;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 700; flex-shrink: 0;
    }

    .role-badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .role-agent { background: #e8f5e9; color: #1A8969; }
    .role-gestionnaire { background: #e3f2fd; color: #1565c0; }
    .role-admin { background: #fdeaea; color: #d9534f; }
    .empty-row { text-align: center; color: #999; padding: 30px; font-size: 13px; }

    .nb-attente { background: #fbe9a8; color: #7a5d05; font-weight: 700; font-size: 12px; padding: 3px 11px; border-radius: 20px; }
    .nb-zero { color: #bbb; }
    .etat-ok { background: #e8f5e9; color: #1A8969; font-weight: 700; font-size: 11px; padding: 4px 12px; border-radius: 20px; text-transform: uppercase; }
    .etat-alerte { background: #fdeaea; color: #d9534f; font-weight: 700; font-size: 11px; padding: 4px 12px; border-radius: 20px; text-transform: uppercase; }

    /* ===== Responsive ===== */
    @media (max-width: 900px) {
        .graphiques-grille { grid-template-columns: 1fr; }
        .mini-stats { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .banner { padding: 18px; flex-direction: column; align-items: flex-start; }
        .banner .texte h2 { font-size: 17px; }
        .banner .texte p { font-size: 12.5px; }
        .banner .droite { width: 100%; flex-direction: column; align-items: stretch; }
        .banner .actions { flex-direction: column; }
        .btn-banniere { justify-content: center; }
        .banner .date-badge {
            display: flex; align-items: center;
            justify-content: space-between; padding: 8px 14px;
        }
        .banner .date-badge .jour { font-size: 15px; display: inline; }
        .alerte-direction { flex-wrap: wrap; }
        .alerte-direction a.bouton-alerte { margin-left: 0; }
        .mini-stats { grid-template-columns: 1fr; gap: 12px; }
        .mini-card { padding: 13px; }
        .occupation-card { padding: 16px; }
        .occupation-header strong { font-size: 21px; }
        .graphique-card { padding: 14px; }
        .graphique-canvas-wrapper { max-width: 190px; }
        th, td { padding: 9px 10px; font-size: 12px; }
    }
</style>

@php
    $totalSalles    = max($statsSalles['total'], 1);
    $pctDispo       = round($statsSalles['disponibles'] / $totalSalles * 100);
    $pctIndispo     = round($statsSalles['indisponibles'] / $totalSalles * 100);
    $pctMaintenance = max(100 - $pctDispo - $pctIndispo, 0);
    $estSysteme     = (bool) auth()->user()->est_principal;
    $rolesLibelles  = ['gestionnaire' => 'Gestionnaire', 'agent' => 'Agent'];
    $nbAttenteTotal = $statsReservations['en_attente'];

    // Récapitulatif : 5 directions seulement (les plus actives d'abord), le reste est sur la page dédiée
    $directionsRecap = collect($directions)
        ->sortByDesc(fn ($d) => ($sallesParDirection[$d->id] ?? 0) * 1000 + ($attenteParDirection[$d->id] ?? 0))
        ->take(5);
    $utilisateursRecents = collect($derniersUtilisateurs)->take(5);

    // Contenu des icônes (tracés SVG)
    $icones = [
        'calendrier'   => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
        'horloge'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'valide'       => '<path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9"/>',
        'salle'        => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 20v-6h6v6"/><path d="M7 8h2M11 8h2M15 8h2"/>',
        'direction'    => '<path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-5h6v5"/><path d="M9 11h.01M15 11h.01"/>',
        'service'      => '<path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/>',
        'outil'        => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.2-.5-.5-2.2 2.2-2.8z"/>',
        'agent'        => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'gestionnaire' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M3 13h18"/>',
        'admin'        => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
        'utilisateurs' => '<path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M21 21v-2a4 4 0 0 0-3-3.8"/><path d="M16 3.2a4 4 0 0 1 0 7.6"/>',
        'attention'    => '<path d="M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
        'fleche'       => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'chevron'      => '<path d="M9 6l6 6-6 6"/>',
        'reserver'     => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M12 14v4M10 16h4"/>',
        'demandes'     => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
    ];

    // Activité des réservations : ces 4 cartes sont des BOUTONS (liens)
    $cartesReservations = [
        ['href' => route('validation.index'), 'ton' => 'ton-gris', 'icone' => 'calendrier',
         'valeur' => $statsReservations['total'], 'libelle' => 'Réservations au total',
         'aria' => 'Voir toutes les réservations'],
        ['href' => route('validation.index', ['statut' => 'en_attente']), 'ton' => 'ton-or', 'icone' => 'horloge',
         'valeur' => $statsReservations['en_attente'],
         'libelle' => 'En attente' . ($nbAttenteTotal > 0 ? ' : à traiter' : ''),
         'classe' => $nbAttenteTotal > 0 ? 'a-traiter' : '',
         'aria' => 'Voir les demandes en attente'],
        ['href' => route('validation.index', ['statut' => 'confirmee']), 'ton' => 'ton-vert', 'icone' => 'valide',
         'valeur' => $statsReservations['confirmee'], 'libelle' => 'Confirmées',
         'aria' => 'Voir les réservations confirmées'],
        ['href' => route('admin.salles.index'), 'ton' => 'ton-bleu', 'icone' => 'salle',
         'valeur' => $sallesOccupeesAujourdhui, 'libelle' => "Salles occupées aujourd'hui",
         'aria' => 'Voir les salles'],
    ];

    // Structure et utilisateurs : simples cartes d'information (pas de lien)
    $cartesStructure = [
        ['ton' => 'ton-vert', 'icone' => 'direction', 'valeur' => $statsStructure['directions'], 'libelle' => 'Directions'],
        ['ton' => 'ton-bleu', 'icone' => 'service', 'valeur' => $statsStructure['services'], 'libelle' => 'Services'],
        ['ton' => 'ton-gris', 'icone' => 'salle', 'valeur' => $statsSalles['total'], 'libelle' => 'Salles au total'],
        ['ton' => 'ton-rouge', 'icone' => 'outil', 'valeur' => $statsSalles['indisponibles'] + $statsSalles['maintenance'], 'libelle' => 'Salles hors service'],
    ];

    $cartesUtilisateurs = [
        ['ton' => 'ton-vert', 'icone' => 'agent', 'valeur' => $statsUtilisateurs['agents'], 'libelle' => 'Agents'],
        ['ton' => 'ton-bleu', 'icone' => 'gestionnaire', 'valeur' => $statsUtilisateurs['gestionnaires'], 'libelle' => 'Gestionnaires'],
        ['ton' => 'ton-or', 'icone' => 'admin', 'valeur' => $statsUtilisateurs['admins'], 'libelle' => 'Administrateurs'],
        ['ton' => 'ton-gris', 'icone' => 'utilisateurs', 'valeur' => $statsUtilisateurs['total'], 'libelle' => 'Total'],
    ];
@endphp

{{-- ===== Bannière ===== --}}
<div class="banner">
    <div class="texte">
        <h2>Bonjour, {{ auth()->user()->name }}</h2>
        <p>{{ $estSysteme ? 'Administrateur système' : 'Administrateur' }} : vue d'ensemble de la plateforme de gestion et de réservation des salles.</p>
        <span class="direction-ligne">
            <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['admin'] !!}</svg>
            Toutes les directions
        </span>
    </div>
    <div class="droite">
        <div class="actions">
            <a href="{{ route('salles.liste') }}" class="btn-banniere">
                <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['reserver'] !!}</svg>
                Réserver une salle
            </a>
            <a href="{{ route('reservations.mes_demandes') }}" class="btn-banniere secondaire">
                <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['demandes'] !!}</svg>
                Mes demandes
            </a>
        </div>
        <div class="date-badge">
            <span class="jour">{{ \Carbon\Carbon::now()->translatedFormat('d M') }}</span>
            {{ \Carbon\Carbon::now()->translatedFormat('Y') }}
        </div>
    </div>
</div>

{{-- ===== Alertes ===== --}}
@if ($nbAttenteTotal > 0)
    <div class="alerte-direction">
        <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['horloge'] !!}</svg>
        <span>{{ $nbAttenteTotal }} demande(s) de réservation en attente de traitement.</span>
        <a href="{{ route('validation.index') }}" class="bouton-alerte">Traiter maintenant</a>
    </div>
@endif

@if ($statsSalles['sans_direction'] > 0)
    <div class="alerte-direction">
        <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['attention'] !!}</svg>
        <span>{{ $statsSalles['sans_direction'] }} salle(s) ne sont rattachées à aucune direction : seuls les administrateurs peuvent les voir. <a href="{{ route('admin.salles.index') }}">Attribuer une direction</a></span>
    </div>
@endif

@if ($directionsSansGestionnaire > 0)
    <div class="alerte-direction">
        <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['attention'] !!}</svg>
        <span>{{ $directionsSansGestionnaire }} direction(s) ont des salles mais aucun gestionnaire pour valider les demandes. <a href="{{ route('admin.users.index') }}">Gérer les utilisateurs</a></span>
    </div>
@endif

{{-- ===== Activité des réservations (cartes = boutons) ===== --}}
<div class="section-titre">
    <span class="texte-titre">Activité des réservations</span>
    <a href="{{ route('validation.index') }}" class="btn-voir-tout">Voir les réservations <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['fleche'] !!}</svg></a>
</div>
<div class="mini-stats">
    @foreach ($cartesReservations as $c)
        <a href="{{ $c['href'] }}" class="mini-card {{ $c['classe'] ?? '' }}" aria-label="{{ $c['aria'] }}">
            <div class="mini-icone {{ $c['ton'] }}"><svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones[$c['icone']] !!}</svg></div>
            <div><div class="valeur">{{ $c['valeur'] }}</div><div class="libelle">{{ $c['libelle'] }}</div></div>
            <span class="fleche"><svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['chevron'] !!}</svg></span>
        </a>
    @endforeach
</div>

{{-- ===== Structure et parc de salles ===== --}}
<div class="section-titre"><span class="texte-titre">Structure et parc de salles</span></div>
<div class="mini-stats">
    @foreach ($cartesStructure as $c)
        <div class="mini-card">
            <div class="mini-icone {{ $c['ton'] }}"><svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones[$c['icone']] !!}</svg></div>
            <div><div class="valeur">{{ $c['valeur'] }}</div><div class="libelle">{{ $c['libelle'] }}</div></div>
        </div>
    @endforeach
</div>

{{-- ===== Récapitulatif par direction ===== --}}
<div class="section-titre">
    <span class="texte-titre">Récapitulatif par direction</span>
    @if (count($directions) > 5)
        <a href="{{ route('admin.recapitulatif') }}" class="btn-voir-tout">Voir plus <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['fleche'] !!}</svg></a>
    @endif
</div>
<div class="table-wrapper">
    <table class="table-direction">
        <thead>
            <tr>
                <th>Direction</th>
                <th class="nb">Salles</th>
                <th class="nb">Utilisateurs</th>
                <th class="nb">Gestionnaires</th>
                <th class="nb">Demandes en attente</th>
                <th>État</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($directionsRecap as $d)
                @php
                    $nbSalles  = $sallesParDirection[$d->id] ?? 0;
                    $nbUsers   = $usersParDirection[$d->id] ?? 0;
                    $nbGest    = $gestionnairesParDirection[$d->id] ?? 0;
                    $nbAttente = $attenteParDirection[$d->id] ?? 0;
                    $probleme  = $nbSalles > 0 && $nbGest === 0;
                @endphp
                <tr>
                    <td><strong>{{ $d->nom_direction }}</strong></td>
                    <td class="nb {{ $nbSalles ? '' : 'nb-zero' }}">{{ $nbSalles }}</td>
                    <td class="nb {{ $nbUsers ? '' : 'nb-zero' }}">{{ $nbUsers }}</td>
                    <td class="nb {{ $nbGest ? '' : 'nb-zero' }}">{{ $nbGest }}</td>
                    <td class="nb {{ $nbAttente ? '' : 'nb-zero' }}">
                        @if ($nbAttente > 0)
                            <span class="nb-attente">{{ $nbAttente }}</span>
                        @else
                            0
                        @endif
                    </td>
                    <td>
                        @if ($probleme)
                            <span class="etat-alerte">Sans gestionnaire</span>
                        @else
                            <span class="etat-ok">OK</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty-row">Aucune direction enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ===== Répartition ===== --}}
<div class="section-titre"><span class="texte-titre">Répartition</span></div>
<div class="graphiques-grille">
    <div class="graphique-card">
        <h4>Salles par statut</h4>
        @if ($statsSalles['total'] > 0)
            <div class="graphique-canvas-wrapper"><canvas id="graphSalles"></canvas></div>
        @else
            <div class="graphique-vide">Aucune salle enregistrée.</div>
        @endif
    </div>
    <div class="graphique-card">
        <h4>Réservations par statut</h4>
        @if ($statsReservations['total'] > 0)
            <div class="graphique-canvas-wrapper"><canvas id="graphReservations"></canvas></div>
        @else
            <div class="graphique-vide">Aucune réservation pour le moment.</div>
        @endif
    </div>
</div>

{{-- ===== Taux de disponibilité ===== --}}
<div class="section-titre"><span class="texte-titre">Taux de disponibilité des salles</span></div>
<div class="occupation-card">
    <div class="occupation-header">
        <strong>{{ $pctDispo }}%</strong>
        <span>{{ $statsSalles['disponibles'] }} disponible(s) sur {{ $statsSalles['total'] }} salle(s)</span>
    </div>
    <div class="barre-fond">
        <div class="barre-segment" style="width: {{ $pctDispo }}%; background:#1A8969;"></div>
        <div class="barre-segment" style="width: {{ $pctIndispo }}%; background:#d9534f;"></div>
        <div class="barre-segment" style="width: {{ $pctMaintenance }}%; background:#D4AF37;"></div>
    </div>
    <div class="legende-barre">
        <span><i style="background:#1A8969;"></i>Disponibles ({{ $statsSalles['disponibles'] }})</span>
        <span><i style="background:#d9534f;"></i>Indisponibles ({{ $statsSalles['indisponibles'] }})</span>
        <span><i style="background:#D4AF37;"></i>Maintenance ({{ $statsSalles['maintenance'] }})</span>
    </div>
</div>

{{-- ===== Utilisateurs ===== --}}
<div class="section-titre"><span class="texte-titre">Utilisateurs</span></div>
<div class="mini-stats">
    @foreach ($cartesUtilisateurs as $c)
        <div class="mini-card">
            <div class="mini-icone {{ $c['ton'] }}"><svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones[$c['icone']] !!}</svg></div>
            <div><div class="valeur">{{ $c['valeur'] }}</div><div class="libelle">{{ $c['libelle'] }}</div></div>
        </div>
    @endforeach
</div>

<div class="section-titre">
    <span class="texte-titre">Derniers utilisateurs inscrits</span>
    <a href="{{ route('admin.users.index') }}" class="btn-voir-tout">Voir les utilisateurs <svg class="svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icones['fleche'] !!}</svg></a>
</div>
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Référence</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Direction</th>
                <th>Service</th>
                <th>Rôle</th>
                <th>Inscrit le</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($utilisateursRecents as $u)
            @php
                $libelleRole = $u->role === 'admin'
                    ? ($u->est_principal ? 'Admin système' : 'Admin')
                    : ($rolesLibelles[$u->role] ?? ucfirst($u->role));
            @endphp
            <tr>
                <td class="col-ref">{{ $u->reference }}</td>
                <td>
                    <div class="cellule-nom">
                        <span class="avatar">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                        {{ $u->name }}
                    </div>
                </td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->telephone ?? '-' }}</td>
                <td>{{ $u->direction->nom_direction ?? '-' }}</td>
                <td>{{ $u->service->nom_service ?? '-' }}</td>
                <td><span class="role-badge role-{{ $u->role }}">{{ $libelleRole }}</span></td>
                <td>{{ $u->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-row">Aucun utilisateur pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const optionsCommunes = {
        responsive: true,
        cutout: '68%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 10, usePointStyle: true, font: { size: 11 }, padding: 12 }
            }
        }
    };

    const canvasSalles = document.getElementById('graphSalles');
    if (canvasSalles) {
        new Chart(canvasSalles, {
            type: 'doughnut',
            data: {
                labels: ['Disponibles', 'Indisponibles', 'Maintenance'],
                datasets: [{
                    data: [
                        {{ $statsSalles['disponibles'] }},
                        {{ $statsSalles['indisponibles'] }},
                        {{ $statsSalles['maintenance'] }}
                    ],
                    backgroundColor: ['#1A8969', '#d9534f', '#D4AF37'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: optionsCommunes
        });
    }

    const canvasReservations = document.getElementById('graphReservations');
    if (canvasReservations) {
        new Chart(canvasReservations, {
            type: 'doughnut',
            data: {
                labels: ['En attente', 'Confirmées', 'Refusées'],
                datasets: [{
                    data: [
                        {{ $statsReservations['en_attente'] }},
                        {{ $statsReservations['confirmee'] }},
                        {{ $statsReservations['refusee'] }}
                    ],
                    backgroundColor: ['#D4AF37', '#1A8969', '#d9534f'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: optionsCommunes
        });
    }
</script>
@endsection