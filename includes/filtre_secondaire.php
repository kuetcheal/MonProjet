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

<style>
    body.secondary-filter-open {
        overflow: hidden;
    }

    .compact-search-ui {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 16px;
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

    .compact-search-ui .secondary-filter-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
        border-radius: 22px;
        padding: 18px;
        margin-bottom: 22px;
    }

    .compact-search-ui .secondary-filter-form {
        width: 100%;
    }

    .compact-search-ui .secondary-trip-options {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .compact-search-ui .secondary-trip-option {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid #dbe3ea;
        border-radius: 999px;
        font-weight: 700;
        color: #064e3b;
        cursor: pointer;
        background: #ffffff;
        transition: 0.2s ease;
    }

    .compact-search-ui .secondary-trip-option:hover {
        border-color: #15803d;
        background: #f0fdf4;
    }

    .compact-search-ui .secondary-trip-option input {
        accent-color: #15803d;
    }

    .compact-search-ui .secondary-search-fields {
        display: grid;
        grid-template-columns: 1.1fr 1.1fr 1fr 1fr auto;
        gap: 14px;
        align-items: end;
    }

    .compact-search-ui .secondary-field-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
    }

    .compact-search-ui .secondary-field-group label {
        font-size: 14px;
        font-weight: 800;
        color: #06612f;
    }

    .compact-search-ui .secondary-field-group select,
    .compact-search-ui .secondary-field-group input[type="text"] {
        width: 100%;
        height: 52px;
        border: 1px solid #cfd8e3;
        border-radius: 14px;
        padding: 0 14px;
        font-weight: 700;
        color: #064e3b;
        background: #ffffff;
        outline: none;
        transition: 0.2s ease;
    }

    .compact-search-ui .secondary-field-group select:focus,
    .compact-search-ui .secondary-field-group input[type="text"]:focus {
        border-color: #15803d;
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.12);
    }

    .compact-search-ui .secondary-field-group input:disabled {
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    .compact-search-ui .secondary-submit-group {
        min-width: 145px;
    }

    .compact-search-ui .secondary-fake-label {
        visibility: hidden;
    }

    .compact-search-ui .secondary-submit-btn {
        height: 52px;
        border: none;
        border-radius: 14px;
        background: #15803d;
        color: white;
        font-weight: 900;
        cursor: pointer;
        transition: 0.2s ease;
        padding: 0 24px;
    }

    .compact-search-ui .secondary-submit-btn:hover {
        background: #166534;
        transform: translateY(-1px);
    }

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

    @media (max-width: 1024px) {
        .compact-search-ui .secondary-search-fields {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .compact-search-ui .secondary-submit-group {
            grid-column: span 2;
        }
    }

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
            border-radius: 18px;
            padding: 13px 13px;
            margin-bottom: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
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
            color: #111827;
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
            background: #15803d;
            display: block;
            margin-top: 2px;
        }

        .secondary-mobile-meta {
            margin-top: 5px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .secondary-modify-btn {
            border: 2px solid #15803d;
            background: #ffffff;
            color: #15803d;
            border-radius: 999px;
            padding: 9px 13px;
            font-size: 13px;
            font-weight: 900;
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
            color: #0f172a;
        }

        .secondary-close-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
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
            border-radius: 26px 26px 0 0 !important;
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
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 16px;
        }

        .compact-search-ui .secondary-trip-option {
            justify-content: center;
            padding: 12px 10px;
            font-size: 13px;
        }

        .compact-search-ui .secondary-search-fields {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .compact-search-ui .secondary-submit-group {
            grid-column: auto;
            min-width: 0;
            margin-top: 4px;
        }

        .compact-search-ui .secondary-fake-label {
            display: none;
        }

        .compact-search-ui .secondary-submit-btn {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            margin-top: 6px;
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
                    <span>Aller-retour</span>
                </label>
            </div>

            <div class="secondary-search-fields">
                <div class="secondary-field-group">
                    <label for="secondaryInput1">
                        <i class="bi bi-geo-alt"></i> De :
                    </label>

                    <select id="secondaryInput1" name="input1">
                        <?php if (empty($destinations)): ?>
                            <option value="">Aucune destination</option>
                        <?php endif; ?>

                        <?php foreach ($destinations as $destinationItem): ?>
                            <?php $destination = $destinationItem['Nom_ville']; ?>

                            <option
                                value="<?= e($destination); ?>"
                                <?= ($departValue === $destination) ? 'selected' : ''; ?>>
                                <?= e($destination); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="secondary-field-group">
                    <label for="secondaryInput2">
                        <i class="bi bi-geo-alt"></i> À :
                    </label>

                    <select id="secondaryInput2" name="input2">
                        <?php if (empty($destinations)): ?>
                            <option value="">Aucune destination</option>
                        <?php endif; ?>

                        <?php foreach ($destinations as $destinationItem): ?>
                            <?php $destination = $destinationItem['Nom_ville']; ?>

                            <option
                                value="<?= e($destination); ?>"
                                <?= ($arriveeValue === $destination) ? 'selected' : ''; ?>>
                                <?= e($destination); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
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
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.getElementById('secondaryFilterWrapper');
        const openBtn = document.getElementById('openSecondaryFilter');
        const closeBtn = document.getElementById('closeSecondaryFilter');
        const overlay = document.getElementById('secondaryFilterOverlay');
        const panel = document.getElementById('secondaryFilterPanel');

        function isMobile() {
            return window.matchMedia('(max-width: 768px)').matches;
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
            if (e.key === 'Escape') {
                closePanel();
            }
        });

        function setupSecondaryBookingForm() {
            const form = document.getElementById('secondaryBookingForm');

            if (!form) return;

            const startDisplay = document.getElementById('secondary_depart_display');
            const endDisplay = document.getElementById('secondary_return_display');
            const startHidden = document.getElementById('secondary_depart_date');
            const endHidden = document.getElementById('secondary_return_date');
            const departSelect = document.getElementById('secondaryInput1');
            const arriveeSelect = document.getElementById('secondaryInput2');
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

                if (!departSelect.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner une ville de départ.');
                    return;
                }

                if (!arriveeSelect.value) {
                    e.preventDefault();
                    alert('Veuillez sélectionner une ville d’arrivée.');
                    return;
                }

                if (departSelect.value === arriveeSelect.value) {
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

            if (isMobile() && (!departSelect.value || !arriveeSelect.value || !startHidden.value)) {
                openPanel();
            }
        }

        setupSecondaryBookingForm();
    });
</script>