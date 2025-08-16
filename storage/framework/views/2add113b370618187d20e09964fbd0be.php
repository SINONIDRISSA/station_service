<div style="display: none;">
    <!-- Widget invisible pour désactiver le polling automatique -->
    <?php echo e($message); ?>

</div>

<script>
// Désactiver le polling Livewire automatique
document.addEventListener('DOMContentLoaded', function() {
    // Supprimer tous les attributs wire:poll existants
    const pollElements = document.querySelectorAll('[wire\\:poll]');
    pollElements.forEach(function(element) {
        // Retirer l'attribut de polling
        const attributes = element.attributes;
        for (let i = attributes.length - 1; i >= 0; i--) {
            const attr = attributes[i];
            if (attr.name.startsWith('wire:poll')) {
                element.removeAttribute(attr.name);
                console.log('🔧 Polling désactivé sur:', element);
            }
        }
    });

    // Désactiver le polling sur les composants Livewire
    if (window.Livewire) {
        console.log('🔧 Configuration Livewire: Polling automatique désactivé');

        // Empêcher les mises à jour automatiques
        window.Livewire.hook('component.init', ({ component }) => {
            // Supprimer les timers de polling
            if (component.polling) {
                clearInterval(component.polling);
                component.polling = null;
            }
        });
    }

    console.log('✅ Système de polling automatique complètement désactivé');
});

// Empêcher les rechargements automatiques via setInterval
const originalSetInterval = window.setInterval;
window.setInterval = function(callback, delay) {
    // Bloquer les intervals courts qui pourraient être du polling
    if (delay <= 10000) { // 10 secondes ou moins
        console.log('🚫 Interval automatique bloqué:', delay + 'ms');
        return null;
    }
    return originalSetInterval.apply(this, arguments);
};
</script>
<?php /**PATH C:\Users\idris\OneDrive\Desktop\GESTION_SATTION\yorbatop_backup\yerbatop_V5 - Copie\resources\views/filament/widgets/no-poll.blade.php ENDPATH**/ ?>