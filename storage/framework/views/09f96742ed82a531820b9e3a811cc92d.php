<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Clôture des Services du <?php echo e(now()->format('d/m/Y')); ?></h2>
                    <p class="text-sm text-gray-600">Finalisez les services en cours en saisissant les index de fin et les recettes comptées</p>
                    <p class="text-xs text-blue-600 mt-1">🕒 Les heures de fin sont automatiquement remplies avec l'heure actuelle (<?php echo e(now()->format('H:i')); ?>)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <div class="text-sm font-medium text-blue-900">Services actifs</div>
                    <div class="text-2xl font-bold text-blue-600"><?php echo e(\App\Models\IndexPompe::where('statut', 'en_cours')->whereDate('date_service', today())->count()); ?></div>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <div class="text-sm font-medium text-green-900">Services terminés</div>
                    <div class="text-2xl font-bold text-green-600"><?php echo e(\App\Models\IndexPompe::where('statut', 'termine')->whereDate('date_service', today())->count()); ?></div>
                </div>
                <div class="bg-amber-50 p-4 rounded-lg">
                    <div class="text-sm font-medium text-amber-900">Total du jour</div>
                    <div class="text-2xl font-bold text-amber-600"><?php echo e(\App\Models\IndexPompe::whereDate('date_service', today())->count()); ?></div>
                </div>
            </div>
        </div>

        <form wire:submit="cloturerServices">
            <?php echo e($this->form); ?>


            <div class="mt-6 flex gap-3">
                <button type="button"
                        onclick="mettreAJourHeuresActuelles()"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors">
                    🕒 Mettre à jour toutes les heures
                </button>

                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $this->getFormActions(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo e($action); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </form>
    </div>

    <script>
        function calculerAutomatique(input) {
            const indexFin = parseFloat(input.value);
            const indexDebut = parseFloat(input.dataset.indexDebut);
            const prix = parseFloat(input.dataset.prix);
            const serviceId = input.dataset.serviceId;

            if (indexFin && indexDebut && prix && indexFin > indexDebut) {
                const litres = Math.round((indexFin - indexDebut) * 1000) / 1000;
                const recetteTheorique = Math.round(litres * prix);

                // Mettre à jour les champs
                const litresField = document.getElementById('litres_vendus_' + serviceId);
                const recetteField = document.getElementById('recette_theorique_' + serviceId);

                if (litresField) {
                    litresField.value = litres.toFixed(3);
                }
                if (recetteField) {
                    recetteField.value = recetteTheorique.toLocaleString('fr-FR');
                }

                // Recalculer l'écart si argent déjà saisi
                const argentField = document.querySelector(`input[data-service-id="${serviceId}"][placeholder="Montant en CFA"]`);
                if (argentField && argentField.value) {
                    calculerEcart(argentField);
                }
            }
        }

        function calculerEcart(input) {
            const argentRemis = parseFloat(input.value);
            const serviceId = input.dataset.serviceId;

            if (argentRemis) {
                const recetteField = document.getElementById('recette_theorique_' + serviceId);
                const ecartField = document.getElementById('ecart_recette_' + serviceId);

                if (recetteField && ecartField) {
                    const recetteTheorique = parseFloat(recetteField.value.replace(/\s/g, '').replace(',', '.'));
                    const ecart = recetteTheorique - argentRemis;
                    ecartField.value = ecart.toLocaleString('fr-FR');
                }
            }
        }

        function mettreAJourHeuresActuelles() {
            // Obtenir l'heure actuelle au format HH:MM
            const maintenant = new Date();
            const heureActuelle = maintenant.getHours().toString().padStart(2, '0') + ':' +
                                 maintenant.getMinutes().toString().padStart(2, '0');

            // Mettre à jour tous les champs d'heure de fin
            const champsHeure = document.querySelectorAll('.heure-fin-field input');
            champsHeure.forEach(function(champ) {
                if (champ) {
                    champ.value = heureActuelle;
                    // Déclencher l'événement de changement pour que Livewire détecte la modification
                    champ.dispatchEvent(new Event('input', { bubbles: true }));
                    champ.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            console.log('Heures de fin mises à jour vers: ' + heureActuelle);
        }

        // Fonction pour mettre à jour une heure spécifique
        function mettreAJourHeure(serviceId) {
            const maintenant = new Date();
            const heureActuelle = maintenant.getHours().toString().padStart(2, '0') + ':' +
                                 maintenant.getMinutes().toString().padStart(2, '0');

            const champHeure = document.getElementById('heure_fin_' + serviceId);
            if (champHeure) {
                const input = champHeure.querySelector('input') || champHeure;
                input.value = heureActuelle;
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php /**PATH C:\Users\idris\OneDrive\Desktop\GESTION_SATTION\yorbatop_backup\yerbatop_V5 - Copie\resources\views/filament/resources/index-pompe-resource/pages/cloture-rapide.blade.php ENDPATH**/ ?>