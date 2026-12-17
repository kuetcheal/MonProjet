<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

$departValue = trim($_POST['input1'] ?? $_SESSION['depart'] ?? '');
$arriveeValue = trim($_POST['input2'] ?? $_SESSION['arrivee'] ?? '');
$dateValue = trim($_POST['input3'] ?? $_SESSION['date'] ?? '');
$dateRetourValue = trim($_POST['input4'] ?? $_SESSION['dateretour'] ?? '');
$tripType = $_POST['inlineRadioOptions'] ?? ($_SESSION['tripType'] ?? 'option1');

$_SESSION['tripType'] = $tripType;

$destinations = [];

try {
    $query = $pdo->query('SELECT Nom_ville FROM destination ORDER BY Nom_ville ASC');
    $destinations = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $destinations = [];
}

/* =========================================================
   Liste des villes pour l'autocomplétion (même logique que homeSlide.php)
   ========================================================= */
$autocompleteDestinations = [];
$seenCities = [];

foreach ($destinations as $donnee) {
    if (!empty($donnee['Nom_ville'])) {
        $ville = trim($donnee['Nom_ville']);
        $key = mb_strtolower($ville, 'UTF-8');

        if (!isset($seenCities[$key])) {
            $autocompleteDestinations[] = [
                'ville' => $ville
            ];

            $seenCities[$key] = true;
        }
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatDateDisplay($date)
{
    if (!$date) return '';

    $timestamp = strtotime($date);

    return $timestamp ? date('d/m/Y', $timestamp) : '';
}

$routeSummary = (!empty($departValue) || !empty($arriveeValue))
    ? (($departValue ?: 'Départ') . ' - ' . ($arriveeValue ?: 'Arrivée'))
    : 'Choisir un trajet';

$dateSummary = '';

if (!empty($dateValue)) {
    $dateSummary .= 'Aller : ' . formatDateDisplay($dateValue);
}

if ($tripType === 'option2' && !empty($dateRetourValue)) {
    $dateSummary .= (!empty($dateSummary) ? ' • ' : '') . 'Retour : ' . formatDateDisplay($dateRetourValue);
}

if (empty($dateSummary)) {
    $dateSummary = 'Sélectionner les dates';
}

$tripLabel = ($tripType === 'option2') ? 'Aller-retour' : 'Aller simple';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/litepicker/dist/bundle.js"></script>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@algolia/autocomplete-theme-classic@1.19.8/dist/theme.min.css"
/>

<style>
    body.secondary-filter-open {
        overflow: hidden;
    }

    /* =========================================================
       CONTENEUR
       ========================================================= */
    .compact-search-ui {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
        box-sizing: border-box;
        color: #000000;

        /* Couleurs de l'autocomplétion : noir au lieu du violet par défaut */
        --aa-primary-color-rgb: 0, 0, 0;
        --aa-icon-color-rgb: 0, 0, 0;
        --aa-text-color-rgb: 0, 0, 0;
    }

    .compact-search-ui *,
    .compact-search-ui *::before,
    .compact-search-ui *::after {
        box-sizing: border-box;
    }

    .secondary-mobile-summary {
        display: none;
    }

    .secondary-modal-overlay {
        display: none;
    }

    .secondary-mobile-panel-header {
        display: none;
    }

    /* =========================================================
       CARTE DU FORMULAIRE (comme la page d'accueil)
       ========================================================= */
    .compact-search-ui .secondary-filter-card {
        background: #ffffff;
        border: none;
        border-radius: 0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        padding: 26px 32px 32px;
        margin-bottom: 22px;
    }

    .compact-search-ui .secondary-filter-form {
        width: 100%;
    }

    /* Aller simple / Aller-Retour */
    .compact-search-ui .secondary-trip-options {
        display: flex;
        align-items: center;
        gap: 32px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .compact-search-ui .secondary-trip-option {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 0;
        border: none;
        background: transparent;
        font-size: 17px;
        font-weight: 700;
        color: #000000;
        cursor: pointer;
    }

    .compact-search-ui .secondary-trip-option input {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: #018b01;
        cursor: pointer;
    }

    /* Grille des champs */
    .compact-search-ui .secondary-search-fields {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 18px;
        align-items: end;
    }

    .compact-search-ui .secondary-field-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 0;
    }

    .compact-search-ui .secondary-field-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #000000;
    }

    .compact-search-ui .secondary-field-group label i {
        color: #000000;
        font-size: 16px;
    }

    /* Champs dates */
    .compact-search-ui .secondary-field-group input[type="text"] {
        width: 100%;
        height: 56px;
        border: 1px solid #d3d7dc;
        border-radius: 2px;
        padding: 0 16px;
        font-size: 16px;
        font-weight: 700;
        color: #000000;
        background: #ffffff;
        outline: none;
        box-shadow: none;
        transition: border-color 0.2s ease;
    }

    .compact-search-ui .secondary-field-group input[type="text"]::placeholder {
        color: #9ca3af;
        font-weight: 700;
    }

    .compact-search-ui .secondary-field-group input[type="text"]:focus {
        border-color: #6b7280;
    }

    .compact-search-ui .secondary-field-group input:disabled {
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    /* =========================================================
       CHAMPS VILLE (autocomplétion) : un seul cadre, pas de bordure intérieure
       ========================================================= */
    #secondaryFilterWrapper .secondary-city-autocomplete {
        width: 100%;
        min-width: 0;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-Autocomplete {
        width: 100%;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-Form {
        height: 56px;
        margin: 0;
        border: 1px solid #d3d7dc !important;
        border-radius: 2px !important;
        background: #ffffff !important;
        box-shadow: none !important;
        outline: none !important;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-Form:focus-within {
        border-color: #6b7280 !important;
        box-shadow: none !important;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-InputWrapperPrefix {
        display: none !important;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-InputWrapper,
    #secondaryFilterWrapper .secondary-city-autocomplete .aa-InputWrapperSuffix {
        height: 100% !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-InputWrapper {
        padding-left: 16px !important;
    }

    /* Supprime la bordure arrondie à l'intérieur du champ */
    #secondaryFilterWrapper .secondary-city-autocomplete .aa-Input {
        -webkit-appearance: none !important;
        appearance: none !important;
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        color: #000000 !important;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-Input::placeholder {
        font-weight: 700;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-ClearButton {
        color: #000000;
    }

    /* Mobile : bouton qui ouvre la recherche plein écran */
    #secondaryFilterWrapper .secondary-city-autocomplete .aa-DetachedSearchButton {
        width: 100%;
        height: 56px;
        margin: 0;
        padding: 0 16px;
        border: 1px solid #d3d7dc !important;
        border-radius: 2px !important;
        background: #ffffff !important;
        box-shadow: none !important;
        font-size: 16px;
        font-weight: 700;
        color: #000000;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-DetachedSearchButtonIcon {
        color: #000000;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-DetachedSearchButtonQuery {
        color: #000000;
        font-weight: 700;
    }

    #secondaryFilterWrapper .secondary-city-autocomplete .aa-DetachedSearchButtonPlaceholder {
        font-weight: 700;
    }

    /* =========================================================
       LISTE DES SUGGESTIONS (desktop + mobile plein écran)
       ========================================================= */
    .secondary-aa-panel,
    .secondary-aa-detached {
        --aa-primary-color-rgb: 0, 0, 0;
        --aa-icon-color-rgb: 0, 0, 0;
        --aa-text-color-rgb: 0, 0, 0;
        --aa-selected-color-rgb: 0, 0, 0;
        --aa-selected-color-alpha: 0.06;
    }

    .secondary-aa-panel {
        border: 1px solid #d3d7dc;
        border-radius: 2px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .aa-DetachedContainer.secondary-aa-detached .aa-Form {
        border: 1px solid #d3d7dc !important;
        border-radius: 2px !important;
        box-shadow: none !important;
    }

    .aa-DetachedContainer.secondary-aa-detached .aa-Form:focus-within {
        border-color: #6b7280 !important;
    }

    /* Mobile plein écran : pas de bordure arrondie à l'intérieur du champ */
    .aa-DetachedContainer.secondary-aa-detached .aa-InputWrapper,
    .aa-DetachedContainer.secondary-aa-detached .aa-InputWrapperSuffix {
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .aa-DetachedContainer.secondary-aa-detached .aa-Input {
        -webkit-appearance: none !important;
        appearance: none !important;
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        color: #000000 !important;
    }

    .secondary-aa-detached .aa-DetachedCancelButton {
        color: #000000;
        font-weight: 700;
    }

    .secondary-aa-panel .et-aa-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px 6px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #000000;
    }

    .secondary-aa-panel .et-aa-section-icon {
        color: #000000;
    }

    .secondary-aa-panel .et-aa-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 4px 2px;
        font-weight: 700;
        color: #000000;
    }

    .secondary-aa-panel .et-aa-arrow {
        color: #000000;
        font-size: 18px;
        line-height: 1;
    }

    .secondary-aa-panel .et-aa-no-result {
        padding: 12px;
        font-weight: 700;
        color: #000000;
    }

    /* =========================================================
       BOUTON VALIDER (seul élément en vert)
       ========================================================= */
    .compact-search-ui .secondary-submit-group {
        min-width: 0;
    }

    .compact-search-ui .secondary-fake-label {
        visibility: hidden;
    }

    .compact-search-ui .secondary-submit-btn {
        width: 100%;
        height: 56px;
        border: none;
        border-radius: 2px;
        background: #018b01;
        color: #ffffff;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
        padding: 0 24px;
        transition: background 0.2s ease;
    }

    .compact-search-ui .secondary-submit-btn:hover {
        background: #156f3e;
    }

    /* =========================================================
       CALENDRIER (Litepicker)
       ========================================================= */
    .litepicker {
        font-family: 'Inter', Arial, sans-serif;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        min-width: auto !important;
        z-index: 9999 !important;
    }

    .litepicker .container__main {
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08) !important;
        border-radius: 14px !important;
        padding: 16px !important;
        box-sizing: border-box !important;
    }

    .litepicker .month-item-header {
        color: green !important;
        font-weight: 800 !important;
    }

    .litepicker .month-item-name,
    .litepicker .month-item-year {
        color: green !important;
        font-weight: 800 !important;
    }

    .litepicker .day-item {
        border-radius: 999px !important;
        font-weight: 700 !important;
    }

    .litepicker .day-item.is-start-date,
    .litepicker .day-item.is-end-date {
        background: green !important;
        color: #fff !important;
    }

    .litepicker .day-item.is-in-range {
        background: #f0fdf4 !important;
        color: green !important;
    }

    /* =========================================================
       TABLETTE
       ========================================================= */
    @media (max-width: 1024px) {
        .compact-search-ui .secondary-search-fields {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .compact-search-ui .secondary-submit-group {
            grid-column: span 2;
        }
    }

    /* =========================================================
       MOBILE
       ========================================================= */
    @media (max-width: 768px) {
        .compact-search-ui {
            padding: 0 10px;
            margin-bottom: 12px;
        }

        .secondary-mobile-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 2px;
            padding: 13px 13px;
            margin-bottom: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 70;
        }

        .secondary-mobile-summary-left {
            min-width: 0;
            flex: 1;
        }

        .secondary-mobile-route {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            color: #000000;
            font-size: 15px;
            font-weight: 900;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .secondary-mobile-dots {
            width: 18px;
            height: 8px;
            display: inline-flex;
            gap: 2px;
            flex-shrink: 0;
        }

        .secondary-mobile-dots span {
            width: 4px;
            height: 4px;
            border-radius: 999px;
            background: #000000;
            display: block;
            margin-top: 2px;
        }

        .secondary-mobile-meta {
            margin-top: 5px;
            font-size: 12px;
            font-weight: 700;
            color: #000000;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .secondary-modify-btn {
            border: 1px solid #000000;
            background: #ffffff;
            color: #000000;
            border-radius: 2px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .secondary-modal-overlay {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.48);
            opacity: 0;
            visibility: hidden;
            z-index: 900;
            transition: 0.25s ease;
        }

        .compact-search-ui.is-open .secondary-modal-overlay {
            opacity: 1;
            visibility: visible;
        }

        .secondary-mobile-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            background: #ffffff;
            padding: 16px 0 14px;
            z-index: 5;
            border-bottom: 1px solid #eef2f7;
            margin-bottom: 15px;
        }

        .secondary-mobile-panel-title {
            font-size: 18px;
            font-weight: 900;
            color: #000000;
        }

        .secondary-close-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #000000;
            font-size: 22px;
            line-height: 1;
        }

        .compact-search-ui .secondary-filter-card {
            position: fixed !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            z-index: 1000 !important;
            max-height: 88vh !important;
            overflow-y: auto !important;
            border-radius: 18px 18px 0 0 !important;
            padding: 0 18px 22px !important;
            margin: 0 !important;
            transform: translateY(105%);
            visibility: hidden;
            transition: 0.28s ease;
        }

        .compact-search-ui.is-open .secondary-filter-card {
            transform: translateY(0);
            visibility: visible;
        }

        .compact-search-ui .secondary-trip-options {
            gap: 24px;
            margin-bottom: 18px;
        }

        .compact-search-ui .secondary-trip-option {
            font-size: 15px;
        }

        .compact-search-ui .secondary-trip-option input {
            width: 18px;
            height: 18px;
        }

        .compact-search-ui .secondary-search-fields {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .compact-search-ui .secondary-field-group label {
            font-size: 15px;
        }

        .compact-search-ui .secondary-field-group input[type="text"],
        #secondaryFilterWrapper .secondary-city-autocomplete .aa-Form,
        #secondaryFilterWrapper .secondary-city-autocomplete .aa-DetachedSearchButton {
            height: 50px;
        }

        .compact-search-ui .secondary-submit-group {
            grid-column: auto;
            margin-top: 4px;
        }

        .compact-search-ui .secondary-fake-label {
            display: none;
        }

        .compact-search-ui .secondary-submit-btn {
            height: 50px;
            font-size: 15px;
        }

        .litepicker {
            width: calc(100vw - 24px) !important;
            max-width: calc(100vw - 24px) !important;
            min-width: 0 !important;
            left: 12px !important;
            right: 12px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
        }

        .litepicker .container__main {
            width: 100% !important;
            max-width: 100% !important;
            padding: 12px !important;
            border-radius: 18px !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
        }

        .litepicker .container__months {
            display: flex !important;
            width: 100% !important;
            max-width: 100% !important;
            overflow: hidden !important;
            gap: 0 !important;
        }

        .litepicker .month-item {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 100% !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .litepicker .month-item + .month-item {
            display: none !important;
        }

        .litepicker .month-item-weekdays-row,
        .litepicker .month-item-calendar {
            display: grid !important;
            grid-template-columns: repeat(7, minmax(0, 1fr)) !important;
            width: 100% !important;
        }

        .litepicker .day-item {
            width: 34px !important;
            height: 34px !important;
            max-width: 34px !important;
            line-height: 34px !important;
            font-size: 13px !important;
            justify-self: center !important;
        }
    }

    @media (max-width: 390px) {
        .secondary-mobile-route {
            font-size: 14px;
        }

        .secondary-mobile-meta {
            font-size: 11px;
        }

        .secondary-modify-btn {
            padding: 8px 10px;
            font-size: 12px;
        }

        .compact-search-ui .secondary-filter-card {
            padding-left: 14px !important;
            padding-right: 14px !important;
        }

        .litepicker .day-item {
            width: 30px !important;
            height: 30px !important;
            max-width: 30px !important;
            line-height: 30px !important;
            font-size: 12px !important;
        }
    }
</style>

<div class="secondary-filter-wrapper compact-search-ui" id="secondaryFilterWrapper">
    <div class="secondary-mobile-summary">
        <div class="secondary-mobile-summary-left">
            <div class="secondary-mobile-route">
                <span class="secondary-mobile-dots">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>

                <span><?= e($routeSummary); ?></span>
            </div>

            <div class="secondary-mobile-meta">
                <?= e($dateSummary); ?> • <?= e($tripLabel); ?>
            </div>
        </div>

        <button type="button" class="secondary-modify-btn" id="openSecondaryFilter" aria-expanded="false">
            <i class="bi bi-search"></i>
            Modifier
        </button>
    </div>

    <div class="secondary-modal-overlay" id="secondaryFilterOverlay"></div>

    <div class="secondary-filter-card" id="secondaryFilterPanel" aria-hidden="true">
        <div class="secondary-mobile-panel-header">
            <div class="secondary-mobile-panel-title">Modifier la recherche</div>

            <button type="button" class="secondary-close-btn" id="closeSecondaryFilter" aria-label="Fermer">
                ×
            </button>
        </div>

        <form action="listevoyageretour.php" method="post" class="secondary-filter-form" id="secondaryBookingForm">
            <div class="secondary-trip-options">
                <label class="secondary-trip-option">
                    <input
                        type="radio"
                        id="secondaryInlineRadio1"
                        name="inlineRadioOptions"
                        value="option1"
                        <?= ($tripType === 'option1') ? 'checked' : ''; ?>>
                    <span>Aller simple</span>
                </label>

                <label class="secondary-trip-option">
                    <input
                        type="radio"
                        id="secondaryInlineRadio2"
                        name="inlineRadioOptions"
                        value="option2"
                        <?= ($tripType === 'option2') ? 'checked' : ''; ?>>
                    <span>Aller-Retour</span>
                </label>
            </div>

            <div class="secondary-search-fields">
                <!-- VILLE DE DÉPART : autocomplétion + champ caché envoyé au serveur -->
                <div class="secondary-field-group">
                    <label for="secondaryInput1">
                        <i class="bi bi-geo-alt"></i> Départ
                    </label>

                    <div
                        id="secondary_depart_autocomplete"
                        class="secondary-city-autocomplete"
                        data-placeholder="Ville, lieu de départ">
                    </div>

                    <input
                        type="hidden"
                        id="secondaryInput1"
                        name="input1"
                        value="<?= e($departValue); ?>">
                </div>

                <!-- VILLE D'ARRIVÉE : autocomplétion + champ caché envoyé au serveur -->
                <div class="secondary-field-group">
                    <label for="secondaryInput2">
                        <i class="bi bi-geo-alt"></i> Destination
                    </label>

                    <div
                        id="secondary_destination_autocomplete"
                        class="secondary-city-autocomplete"
                        data-placeholder="Ville, lieu d’arrivée">
                    </div>

                    <input
                        type="hidden"
                        id="secondaryInput2"
                        name="input2"
                        value="<?= e($arriveeValue); ?>">
                </div>

                <div class="secondary-field-group">
                    <label for="secondary_depart_display">Date départ :</label>

                    <input
                        type="text"
                        id="secondary_depart_display"
                        placeholder="jj/mm/aaaa"
                        value="<?= e(formatDateDisplay($dateValue)); ?>"
                        readonly
                        class="w-full cursor-pointer">

                    <input
                        type="hidden"
                        id="secondary_depart_date"
                        name="input3"
                        value="<?= e($dateValue); ?>">
                </div>

                <div class="secondary-field-group">
                    <label for="secondary_return_display">Date retour :</label>

                    <input
                        type="text"
                        id="secondary_return_display"
                        placeholder="jj/mm/aaaa"
                        value="<?= e(formatDateDisplay($dateRetourValue)); ?>"
                        readonly
                        <?= ($tripType === 'option1') ? 'disabled' : ''; ?>
                        class="w-full cursor-pointer disabled:cursor-not-allowed disabled:bg-gray-100">

                    <input
                        type="hidden"
                        id="secondary_return_date"
                        name="input4"
                        value="<?= e($dateRetourValue); ?>">
                </div>

                <div class="secondary-field-group secondary-submit-group">
                    <label class="secondary-fake-label">Valider</label>
                    <input type="submit" value="Valider" class="secondary-submit-btn">
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    window.secondaryFilterDestinations = <?= json_encode(
        $autocompleteDestinations,
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?: '[]' ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/@algolia/autocomplete-js@1.19.8/dist/umd/index.production.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.getElementById('secondaryFilterWrapper');
        const openBtn = document.getElementById('openSecondaryFilter');
        const closeBtn = document.getElementById('closeSecondaryFilter');
        const overlay = document.getElementById('secondaryFilterOverlay');
        const panel = document.getElementById('secondaryFilterPanel');

        const autocompleteInstances = [];

        function isMobile() {
            return window.matchMedia('(max-width: 768px)').matches;
        }

        function normalizeText(value) {
            return String(value || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[̀-ͯ]/g, '')
                .trim();
        }

        function closeAllAutocompletes() {
            autocompleteInstances.forEach(function(entry) {
                if (entry.instance && typeof entry.instance.setIsOpen === 'function') {
                    entry.instance.setIsOpen(false);
                }
            });
        }

        function openPanel() {
            if (!wrapper) return;

            wrapper.classList.add('is-open');
            document.body.classList.add('secondary-filter-open');

            if (openBtn) {
                openBtn.setAttribute('aria-expanded', 'true');
            }

            if (panel) {
                panel.setAttribute('aria-hidden', 'false');
            }
        }

        function closePanel() {
            if (!wrapper) return;

            closeAllAutocompletes();

            wrapper.classList.remove('is-open');
            document.body.classList.remove('secondary-filter-open');

            if (openBtn) {
                openBtn.setAttribute('aria-expanded', 'false');
            }

            if (panel) {
                panel.setAttribute('aria-hidden', 'true');
            }
        }

        if (openBtn) {
            openBtn.addEventListener('click', openPanel);
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', closePanel);
        }

        if (overlay) {
            overlay.addEventListener('click', closePanel);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Escape') return;

            // Échap dans un champ ville : on ferme seulement la liste des suggestions,
            // pas tout le panneau de recherche.
            const target = e.target;
            if (target && typeof target.closest === 'function' &&
                target.closest('.aa-Form, .aa-DetachedContainer, .secondary-city-autocomplete')) {
                return;
            }

            closePanel();
        });

        /* =========================================================
           AUTOCOMPLÉTION DES VILLES (même fonctionnement que homeSlide.php)
           ========================================================= */
        function setupSecondaryCityAutocomplete() {
            if (!window['@algolia/autocomplete-js']) {
                console.error('Algolia Autocomplete.js n’est pas chargé.');
                return;
            }

            const { autocomplete } = window['@algolia/autocomplete-js'];

            const destinations = Array.isArray(window.secondaryFilterDestinations)
                ? window.secondaryFilterDestinations
                : [];

            const popularCityNames = [
                'Yaounde',
                'Douala',
                'Bafoussam',
                'Buea',
                'Bamenda',
                'Kribi'
            ];

            function getPopularDestinations() {
                const results = [];

                popularCityNames.forEach(function(cityName) {
                    const found = destinations.find(function(item) {
                        return normalizeText(item.ville) === normalizeText(cityName);
                    });

                    results.push(found || { ville: cityName });
                });

                return results;
            }

            function searchDestinations(query) {
                const normalizedQuery = normalizeText(query);

                if (!normalizedQuery) {
                    return getPopularDestinations();
                }

                const startsWithResults = [];
                const containsResults = [];

                destinations.forEach(function(item) {
                    const normalizedVille = normalizeText(item.ville);

                    if (normalizedVille.startsWith(normalizedQuery)) {
                        startsWithResults.push(item);
                    } else if (normalizedVille.includes(normalizedQuery)) {
                        containsResults.push(item);
                    }
                });

                return startsWithResults.concat(containsResults).slice(0, 10);
            }

            function closeOtherAutocompletes(currentContainer) {
                autocompleteInstances.forEach(function(entry) {
                    if (entry.container !== currentContainer && entry.instance && typeof entry.instance.setIsOpen === 'function') {
                        entry.instance.setIsOpen(false);
                    }
                });
            }

            function initCityAutocomplete(config) {
                const containerElement = document.querySelector(config.container);
                const hiddenInput = document.querySelector(config.hiddenInput);

                if (!containerElement || !hiddenInput) {
                    return;
                }

                const instance = autocomplete({
                    container: config.container,
                    placeholder: config.placeholder || containerElement.dataset.placeholder || 'Ville, lieu',
                    openOnFocus: true,
                    detachedMediaQuery: '(max-width: 767px)',

                    classNames: {
                        panel: 'secondary-aa-panel',
                        detachedContainer: 'secondary-aa-detached'
                    },

                    // Textes des boutons en français (sinon "Cancel", "Clear"...)
                    translations: {
                        detachedCancelButtonText: 'Annuler',
                        clearButtonTitle: 'Effacer',
                        detachedSearchButtonTitle: 'Rechercher',
                        submitButtonTitle: 'Rechercher'
                    },

                    // Pré-remplit le champ avec la ville déjà recherchée
                    initialState: {
                        query: hiddenInput.value || ''
                    },

                    onStateChange({ state }) {
                        hiddenInput.value = state.query || '';
                    },

                    getSources({ query }) {
                        const isPopularMode = normalizeText(query) === '';

                        return [
                            {
                                sourceId: config.sourceId,

                                getItems() {
                                    return searchDestinations(query);
                                },

                                getItemInputValue({ item }) {
                                    return item.ville;
                                },

                                onSelect({ item, setQuery, setIsOpen }) {
                                    hiddenInput.value = item.ville;
                                    setQuery(item.ville);
                                    setIsOpen(false);
                                },

                                templates: {
                                    header({ html }) {
                                        return html`
                                            <div class="et-aa-section-title">
                                                <span class="et-aa-section-icon">▥</span>
                                                <span>${isPopularMode ? 'Lieux populaires' : 'Résultats'}</span>
                                            </div>
                                        `;
                                    },

                                    item({ item, html }) {
                                        return html`
                                            <div class="et-aa-item">
                                                <span class="et-aa-arrow">›</span>
                                                <span class="et-aa-city">${item.ville}</span>
                                            </div>
                                        `;
                                    },

                                    noResults({ html }) {
                                        return html`
                                            <div class="et-aa-no-result">
                                                Aucune destination trouvée
                                            </div>
                                        `;
                                    }
                                }
                            }
                        ];
                    }
                });

                autocompleteInstances.push({
                    container: containerElement,
                    instance: instance
                });

                containerElement.addEventListener('focusin', function() {
                    closeOtherAutocompletes(containerElement);
                });

                containerElement.addEventListener('mousedown', function() {
                    closeOtherAutocompletes(containerElement);
                });
            }

            initCityAutocomplete({
                container: '#secondary_depart_autocomplete',
                hiddenInput: '#secondaryInput1',
                sourceId: 'secondary_depart',
                placeholder: 'Ville, lieu de départ'
            });

            initCityAutocomplete({
                container: '#secondary_destination_autocomplete',
                hiddenInput: '#secondaryInput2',
                sourceId: 'secondary_destination',
                placeholder: 'Ville, lieu d’arrivée'
            });

            // Clic en dehors des champs ville : on ferme les listes de suggestions
            document.addEventListener('mousedown', function(event) {
                const clickedInsideAutocomplete = event.target.closest('.secondary-city-autocomplete');
                const clickedInsidePanel = event.target.closest('.aa-Panel');
                const clickedInsideDetached = event.target.closest('.aa-DetachedContainer');

                if (!clickedInsideAutocomplete && !clickedInsidePanel && !clickedInsideDetached) {
                    closeAllAutocompletes();
                }
            });
        }

        /* =========================================================
           FORMULAIRE : dates (Litepicker) + vérifications avant envoi
           ========================================================= */
        function setupSecondaryBookingForm() {
            const form = document.getElementById('secondaryBookingForm');

            if (!form) return;

            const startDisplay = document.getElementById('secondary_depart_display');
            const endDisplay = document.getElementById('secondary_return_display');
            const startHidden = document.getElementById('secondary_depart_date');
            const endHidden = document.getElementById('secondary_return_date');
            const departInput = document.getElementById('secondaryInput1');
            const arriveeInput = document.getElementById('secondaryInput2');
            const radios = form.querySelectorAll('input[name="inlineRadioOptions"]');

            let picker = null;

            function getTripMode() {
                const checked = form.querySelector('input[name="inlineRadioOptions"]:checked');
                return checked ? checked.value : 'option1';
            }

            function clearDates() {
                startDisplay.value = '';
                endDisplay.value = '';
                startHidden.value = '';
                endHidden.value = '';
            }

            function createPicker(singleMode = true) {
                if (picker) {
                    picker.destroy();
                }

                const mobile = isMobile();

                picker = new Litepicker({
                    element: startDisplay,
                    elementEnd: singleMode ? null : endDisplay,
                    singleMode: singleMode,

                    numberOfMonths: mobile ? 1 : 2,
                    numberOfColumns: mobile ? 1 : 2,

                    autoApply: true,
                    minDate: new Date(),
                    lang: 'fr-FR',
                    format: 'DD/MM/YYYY',

                    dropdowns: {
                        minYear: new Date().getFullYear(),
                        maxYear: new Date().getFullYear() + 2,
                        months: true,
                        years: true
                    },

                    setup: function(pickerInstance) {
                        pickerInstance.on('selected', function(date1, date2) {
                            if (date1) {
                                startDisplay.value = date1.format('DD/MM/YYYY');
                                startHidden.value = date1.format('YYYY-MM-DD');
                            }

                            if (!singleMode && date2) {
                                endDisplay.value = date2.format('DD/MM/YYYY');
                                endHidden.value = date2.format('YYYY-MM-DD');
                            }

                            if (singleMode) {
                                endDisplay.value = '';
                                endHidden.value = '';
                            }
                        });
                    }
                });
            }

            function updateMode(initialLoad = false) {
                const isRoundTrip = getTripMode() === 'option2';

                if (!initialLoad) {
                    clearDates();
                }

                if (isRoundTrip) {
                    endDisplay.disabled = false;
                    createPicker(false);
                } else {
                    endDisplay.disabled = true;
                    endDisplay.value = '';
                    endHidden.value = '';
                    createPicker(true);
                }
            }

            radios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    updateMode(false);
                });
            });

            window.addEventListener('resize', function() {
                updateMode(true);
            });

            form.addEventListener('submit', function(e) {
                const isRoundTrip = getTripMode() === 'option2';

                const depart = departInput ? departInput.value.trim() : '';
                const arrivee = arriveeInput ? arriveeInput.value.trim() : '';

                if (!depart) {
                    e.preventDefault();
                    alert('Veuillez renseigner une ville de départ.');
                    return;
                }

                if (!arrivee) {
                    e.preventDefault();
                    alert('Veuillez renseigner une ville d’arrivée.');
                    return;
                }

                if (normalizeText(depart) === normalizeText(arrivee)) {
                    e.preventDefault();
                    alert('La ville de départ et la ville d’arrivée doivent être différentes.');
                    return;
                }

                if (!startHidden.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner une date de départ.');
                    return;
                }

                if (isRoundTrip && !endHidden.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner une date de retour.');
                    return;
                }
            });

            updateMode(true);

            if (isMobile() && (!departInput.value || !arriveeInput.value || !startHidden.value)) {
                openPanel();
            }
        }

        setupSecondaryCityAutocomplete();
        setupSecondaryBookingForm();
    });
</script>