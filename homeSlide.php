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

    <div class="search-card-wrapper hidden md:block shadow-md">
            <!-- <h3 class="hero-search-title">Reserver votre voyage</h3> -->

            <div class="search-card">
                <form action="listevoyageretour.php" method="post" class="search-form">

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
                        <div class="field-group">
                            <label for="desktop_input1">
                                <i class="bi bi-geo-alt"></i> DE :
                            </label>
                            <select id="desktop_input1" name="input1" class="select2">
                                <?php foreach ($destinations as $donnee): ?>
                                    <option value="<?= htmlspecialchars($donnee['Nom_ville']) ?>">
                                        <?= htmlspecialchars($donnee['Nom_ville']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field-group">
                            <label for="desktop_input2">
                                <i class="bi bi-geo-alt"></i> A :
                            </label>
                            <select id="desktop_input2" name="input2" class="select2">
                                <?php foreach ($destinations as $donnee): ?>
                                    <option value="<?= htmlspecialchars($donnee['Nom_ville']) ?>">
                                        <?= htmlspecialchars($donnee['Nom_ville']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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

    <section class="block md:hidden px-4 py-5 bg-white">
        <div class="w-full max-w-md mx-auto relative z-[5]">
            <!-- <h3 class="text-center text-[20px] font-bold text-[#018b01] pb-3 leading-tight">
                Reserver votre voyage
            </h3> -->

            <div class="bg-white/95 shadow-md px-4 py-5">
                <form action="listevoyageretour.php" method="post" class="flex flex-col gap-5">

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

                        <div class="flex flex-col min-w-0">
                            <label for="mobile_input1" class="mb-2 text-[#156f3e] text-[15px] font-extrabold flex items-center gap-2">
                                <i class="bi bi-geo-alt text-[#18884c]"></i> DE :
                            </label>
                            <select
                                id="mobile_input1"
                                name="input1"
                                class="select2 w-full h-[50px] rounded-[12px] border border-[#d3d7dc] px-3 text-[15px] font-bold text-[#156f3e] bg-white outline-none">
                                <?php foreach ($destinations as $donnee): ?>
                                    <option value="<?= htmlspecialchars($donnee['Nom_ville']) ?>">
                                        <?= htmlspecialchars($donnee['Nom_ville']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="flex flex-col min-w-0">
                            <label for="mobile_input2" class="mb-2 text-[#156f3e] text-[15px] font-extrabold flex items-center gap-2">
                                <i class="bi bi-geo-alt text-[#18884c]"></i> A :
                            </label>
                            <select
                                id="mobile_input2"
                                name="input2"
                                class="select2 w-full h-[50px] rounded-[12px] border border-[#d3d7dc] px-3 text-[15px] font-bold text-[#156f3e] bg-white outline-none">
                                <?php foreach ($destinations as $donnee): ?>
                                    <option value="<?= htmlspecialchars($donnee['Nom_ville']) ?>">
                                        <?= htmlspecialchars($donnee['Nom_ville']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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
