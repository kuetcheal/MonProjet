<?php
$autocompleteDestinations = [];

if (isset($destinations) && is_array($destinations)) {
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
}
?>

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@algolia/autocomplete-theme-classic@1.19.8/dist/theme.min.css"
/>

<section class="hero-section hero-slider-section">

    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">

            <div
                class="swiper-slide hero-slide"
                style="background-image: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80');">

                <div class="hero-overlay"></div>

                <div class="absolute inset-x-0 top-[55px] md:top-[115px] lg:top-[130px] z-[5] mx-auto flex w-full max-w-[1100px] flex-col items-center justify-center gap-4 px-4 text-center">
                    <h1 class="m-0 text-center text-[30px] font-extrabold leading-tight text-white drop-shadow-lg sm:text-[38px] md:text-[46px] lg:text-[52px]">
                        Réservez votre voyage en quelques clics !
                    </h1>

                    <p class="m-0 max-w-[850px] text-center text-[13px] font-bold leading-relaxed text-white drop-shadow-md sm:text-[14px] md:text-[16px]">
                        BUS ET COVOITURAGE DISPONIBLES SELON VOTRE TRAJET.
                    </p>

                    <a
                        href="connexion.php"
                        class="inline-flex items-center justify-center rounded-xl bg-[#018b01] px-6 py-3 text-[13px] font-black text-white shadow-lg transition hover:bg-[#156f3e] hover:-translate-y-[1px] sm:text-[14px] md:px-8 md:text-[15px]">
                        Connectez-vous / Inscrivez-vous
                    </a>
                </div>
            </div>

            <div
                class="swiper-slide hero-slide"
                style="background-image: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1600&q=80');">

                <div class="hero-overlay"></div>

                <div class="absolute inset-x-0 top-[55px] md:top-[115px] lg:top-[130px] z-[5] mx-auto flex w-full max-w-[1100px] flex-col items-center justify-center gap-4 px-4 text-center">
                    <h1 class="m-0 text-center text-[30px] font-bold leading-tight text-white drop-shadow-lg sm:text-[38px] md:text-[46px] lg:text-[52px]">
                        Réservez votre voyage en quelques clics !
                    </h1>

                    <p class="m-0 max-w-[850px] text-center text-[13px] font-extrabold leading-relaxed text-white drop-shadow-md sm:text-[14px] md:text-[16px]">
                        BUS ET COVOITURAGE DISPONIBLES SELON VOTRE TRAJET.
                    </p>

                    <a
                        href="connexion.php"
                        class="inline-flex items-center justify-center rounded-full bg-[#018b01] px-6 py-3 text-[13px] font-black text-white shadow-lg transition hover:bg-[#156f3e] hover:-translate-y-[1px] sm:text-[14px] md:px-8 md:text-[15px]">
                        Connectez-vous / Inscrivez-vous
                    </a>
                </div>
            </div>

            <div
                class="swiper-slide hero-slide"
                style="background-image: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80');">

                <div class="hero-overlay"></div>

                <div class="absolute inset-x-0 top-[55px] md:top-[115px] lg:top-[130px] z-[5] mx-auto flex w-full max-w-[1100px] flex-col items-center justify-center gap-4 px-4 text-center">
                    <h1 class="m-0 text-center text-[30px] font-bold leading-tight text-white drop-shadow-lg sm:text-[38px] md:text-[46px] lg:text-[52px]">
                        Proposez des trajets de covoiturage !
                    </h1>

                    <p class="m-0 max-w-[850px] text-center text-[13px] font-bold leading-relaxed text-white drop-shadow-md sm:text-[14px] md:text-[16px]">
                        CREEZ UN COMPTE ET DEVENEZ CHAUFFEUR.
                    </p>

                    <a
                        href="connexion.php"
                        class="inline-flex items-center justify-center rounded-full bg-[#018b01] px-6 py-3 text-[13px] font-black text-white shadow-lg transition hover:bg-[#156f3e] hover:-translate-y-[1px] sm:text-[14px] md:px-8 md:text-[15px]">
                        chauffeur covoiturage
                    </a>
                </div>
            </div>

        </div>

        <div class="swiper-pagination hero-swiper-pagination"></div>
    </div>

    <!-- FORMULAIRE DESKTOP -->
    <div class="search-card-wrapper hidden md:block shadow-md">
        <div class="search-card">
            <form action="listevoyageretour.php" method="post" class="search-form et-search-form">

                <div class="trip-options">
                    <label class="trip-option">
                        <input type="radio" id="desktop_trip_oneway" name="inlineRadioOptions" value="option1" checked>
                        <span>Aller simple</span>
                    </label>

                    <label class="trip-option">
                        <input type="radio" id="desktop_trip_roundtrip" name="inlineRadioOptions" value="option2">
                        <span>Aller-Retour</span>
                    </label>
                </div>

                <div class="search-fields">

                    <div class="field-group city-field-group">
                        <label class="et-city-label" for="desktop_input1">
                            <i class="bi bi-geo-alt"></i> Départ
                        </label>

                        <div
                            id="desktop_depart_autocomplete"
                            class="city-autocomplete"
                            data-placeholder="Ville, gare, lieu">
                        </div>

                        <input type="hidden" id="desktop_input1" name="input1">
                    </div>

                    <div class="field-group city-field-group">
                        <label class="et-city-label" for="desktop_input2">
                            <i class="bi bi-geo-alt"></i> Destination
                        </label>

                        <div
                            id="desktop_destination_autocomplete"
                            class="city-autocomplete"
                            data-placeholder="Ville, gare, lieu">
                        </div>

                        <input type="hidden" id="desktop_input2" name="input2">
                    </div>

                    <div class="field-group">
                        <label for="desktop_depart_display">Date départ :</label>
                        <input
                            type="text"
                            id="desktop_depart_display"
                            placeholder="jj/mm/aaaa"
                            readonly
                            class="w-full cursor-pointer">
                        <input type="hidden" id="desktop_depart_date" name="input3">
                    </div>

                    <div class="field-group">
                        <label for="desktop_return_display">Date retour :</label>
                        <input
                            type="text"
                            id="desktop_return_display"
                            placeholder="jj/mm/aaaa"
                            readonly
                            disabled
                            class="w-full cursor-pointer disabled:cursor-not-allowed disabled:bg-gray-100">
                        <input type="hidden" id="desktop_return_date" name="input4">
                    </div>

                    <div class="field-group submit-group">
                        <label class="fake-label">Valider</label>
                        <input type="submit" value="Valider" class="submit-btn">
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- FORMULAIRE MOBILE -->
<section class="block md:hidden px-4 py-5 bg-white">
    <div class="w-full max-w-md mx-auto relative z-[5]">
        <div class="bg-white/95 shadow-md px-4 py-5">
            <form action="listevoyageretour.php" method="post" class="et-search-form flex flex-col gap-5">

                <div class="flex flex-wrap items-center gap-6">
                    <label class="flex items-center gap-2 text-black text-[15px] font-bold">
                        <input
                            type="radio"
                            id="mobile_trip_oneway"
                            name="inlineRadioOptions"
                            value="option1"
                            checked
                            class="w-[18px] h-[18px] accent-[#018b01]">
                        <span>Aller simple</span>
                    </label>

                    <label class="flex items-center gap-2 text-black text-[15px] font-bold">
                        <input
                            type="radio"
                            id="mobile_trip_roundtrip"
                            name="inlineRadioOptions"
                            value="option2"
                            class="w-[18px] h-[18px] accent-[#018b01]">
                        <span>Aller-Retour</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4">

                    <div class="flex flex-col min-w-0 mobile-city-field">
                        <label for="mobile_input1" class="mb-2 text-[#156f3e] text-[15px] font-extrabold flex items-center gap-2">
                            <i class="bi bi-geo-alt text-[#18884c]"></i> DE :
                        </label>

                        <div
                            id="mobile_depart_autocomplete"
                            class="city-autocomplete"
                            data-placeholder="Ville, gare, lieu">
                        </div>

                        <input type="hidden" id="mobile_input1" name="input1">
                    </div>

                    <div class="flex flex-col min-w-0 mobile-city-field">
                        <label for="mobile_input2" class="mb-2 text-[#156f3e] text-[15px] font-extrabold flex items-center gap-2">
                            <i class="bi bi-geo-alt text-[#18884c]"></i> A :
                        </label>

                        <div
                            id="mobile_destination_autocomplete"
                            class="city-autocomplete"
                            data-placeholder="Ville, gare, lieu">
                        </div>

                        <input type="hidden" id="mobile_input2" name="input2">
                    </div>

                    <div class="flex flex-col min-w-0">
                        <label for="mobile_depart_display" class="mb-2 text-[#156f3e] text-[15px] font-extrabold">
                            Date départ :
                        </label>
                        <input
                            type="text"
                            id="mobile_depart_display"
                            placeholder="jj/mm/aaaa"
                            readonly
                            class="w-full h-[50px] rounded-[12px] border border-[#d3d7dc] px-3 text-[15px] font-bold text-[#156f3e] bg-white outline-none cursor-pointer">
                        <input type="hidden" id="mobile_depart_date" name="input3">
                    </div>

                    <div class="flex flex-col min-w-0">
                        <label for="mobile_return_display" class="mb-2 text-[#156f3e] text-[15px] font-extrabold">
                            Date retour :
                        </label>
                        <input
                            type="text"
                            id="mobile_return_display"
                            placeholder="jj/mm/aaaa"
                            readonly
                            disabled
                            class="w-full h-[50px] rounded-[12px] border border-[#d3d7dc] px-3 text-[15px] font-bold text-[#156f3e] bg-white outline-none cursor-pointer disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed">
                        <input type="hidden" id="mobile_return_date" name="input4">
                    </div>

                    <div class="flex flex-col min-w-0">
                        <input
                            type="submit"
                            value="Valider"
                            class="w-full h-[50px] rounded-[12px] border-0 bg-[#156f3e] text-white text-[15px] font-extrabold cursor-pointer">
                    </div>

                </div>
            </form>
        </div>
    </div>
</section>

<script>
    window.easyTravelDestinations = <?= json_encode(
        $autocompleteDestinations,
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/@algolia/autocomplete-js@1.19.8/dist/umd/index.production.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window['@algolia/autocomplete-js']) {
        console.error('Algolia Autocomplete.js n’est pas chargé.');
        return;
    }

    const { autocomplete } = window['@algolia/autocomplete-js'];

    const destinations = Array.isArray(window.easyTravelDestinations)
        ? window.easyTravelDestinations
        : [];

    const popularCityNames = [
        'Yaounde',
        'Douala',
        'Bafoussam',
        'Buea',
        'Bamenda',
        'Kribi'
    ];

    const autocompleteInstances = [];

    function normalizeText(value) {
        return String(value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function getPopularDestinations() {
        const results = [];

        popularCityNames.forEach(function (cityName) {
            const found = destinations.find(function (item) {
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

        destinations.forEach(function (item) {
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
        autocompleteInstances.forEach(function (entry) {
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
            placeholder: config.placeholder || 'Ville, gare, lieu',
            openOnFocus: true,
            detachedMediaQuery: '(max-width: 767px)',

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

        containerElement.addEventListener('focusin', function () {
            closeOtherAutocompletes(containerElement);
        });

        containerElement.addEventListener('mousedown', function () {
            closeOtherAutocompletes(containerElement);
        });
    }

    initCityAutocomplete({
        container: '#desktop_depart_autocomplete',
        hiddenInput: '#desktop_input1',
        sourceId: 'desktop_depart',
        placeholder: 'Ville, gare, lieu'
    });

    initCityAutocomplete({
        container: '#desktop_destination_autocomplete',
        hiddenInput: '#desktop_input2',
        sourceId: 'desktop_destination',
        placeholder: 'Ville, gare, lieu'
    });

    initCityAutocomplete({
        container: '#mobile_depart_autocomplete',
        hiddenInput: '#mobile_input1',
        sourceId: 'mobile_depart',
        placeholder: 'Ville, gare, lieu'
    });

    initCityAutocomplete({
        container: '#mobile_destination_autocomplete',
        hiddenInput: '#mobile_input2',
        sourceId: 'mobile_destination',
        placeholder: 'Ville, gare, lieu'
    });

    document.addEventListener('mousedown', function (event) {
        const clickedInsideAutocomplete = event.target.closest('.city-autocomplete');
        const clickedInsidePanel = event.target.closest('.aa-Panel');
        const clickedInsideDetached = event.target.closest('.aa-DetachedContainer');

        if (!clickedInsideAutocomplete && !clickedInsidePanel && !clickedInsideDetached) {
            autocompleteInstances.forEach(function (entry) {
                if (entry.instance && typeof entry.instance.setIsOpen === 'function') {
                    entry.instance.setIsOpen(false);
                }
            });
        }
    });

    document.querySelectorAll('.et-search-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const departInput = form.querySelector('input[name="input1"]');
            const destinationInput = form.querySelector('input[name="input2"]');

            const depart = departInput ? departInput.value.trim() : '';
            const destination = destinationInput ? destinationInput.value.trim() : '';

            if (!depart || !destination) {
                event.preventDefault();
                alert('Veuillez renseigner une ville de départ et une destination.');
                return;
            }

            if (normalizeText(depart) === normalizeText(destination)) {
                event.preventDefault();
                alert('La ville de départ et la destination doivent être différentes.');
            }
        });
    });
});
</script>