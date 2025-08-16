<?php

namespace App\Models;

use App\Traits\BelongsToStation;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TransfertFond extends Model
{
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'numero_transfert',
        'type_transfert',
        'caisse_source_id',
        'banque_source_id',
        'caisse_destination_id',
        'banque_destination_id',
        'montant',
        'date_transfert',
        'heure_transfert',
        'statut',
        'motif',
        'description',
        'reference_bancaire',
        'justificatif_path',
        'demande_par',
        'autorise_par',
        'execute_par',
        'date_demande',
        'date_autorisation',
        'date_execution',
        'notes',
        'frais_transfert',
        'user_creator_id',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'frais_transfert' => 'decimal:2',
        'date_transfert' => 'date',
        'heure_transfert' => 'datetime:H:i',
        'date_demande' => 'datetime',
        'date_autorisation' => 'datetime',
        'date_execution' => 'datetime',
    ];

    // Relations
    public function caisseSource(): BelongsTo
    {
        return $this->belongsTo(Caisse::class, 'caisse_source_id');
    }

    public function caisseDestination(): BelongsTo
    {
        return $this->belongsTo(Caisse::class, 'caisse_destination_id');
    }

    public function banqueSource(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'banque_source_id');
    }

    public function banqueDestination(): BelongsTo
    {
        return $this->belongsTo(Banque::class, 'banque_destination_id');
    }

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demande_par');
    }

    public function autorisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorise_par');
    }

    public function executeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'execute_par');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_creator_id');
    }

    // Scopes
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeValides($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopeVersLaBanque($query)
    {
        return $query->where('type_transfert', 'caisse_vers_banque');
    }

    public function scopeDepuisLaBanque($query)
    {
        return $query->where('type_transfert', 'banque_vers_caisse');
    }

    // Méthodes métier
    public function genererNumeroTransfert(): string
    {
        $annee = Carbon::now()->format('Y');
        $compteur = self::whereYear('created_at', $annee)->count() + 1;

        return "TF-{$annee}-" . str_pad($compteur, 4, '0', STR_PAD_LEFT);
    }

    public function peutEtreAutorise(): bool
    {
        return $this->statut === 'en_attente' && empty($this->autorise_par);
    }

    public function peutEtreExecute(): bool
    {
        return $this->statut === 'en_attente' && !empty($this->autorise_par) && empty($this->execute_par);
    }

    public function autoriser(User $autorisateur): bool
    {
        if (!$this->peutEtreAutorise()) {
            return false;
        }

        $this->autorise_par = $autorisateur->id;
        $this->date_autorisation = now();
        $this->save();

        return true;
    }

    public function executer(User $executeur, ?string $referenceBancaire = null): bool
    {
        if (!$this->peutEtreExecute()) {
            return false;
        }

        // Créer les mouvements de caisse correspondants
        $this->creerMouvementsCaisse($executeur);

        $this->execute_par = $executeur->id;
        $this->date_execution = now();
        $this->statut = 'valide';

        if ($referenceBancaire) {
            $this->reference_bancaire = $referenceBancaire;
        }

        $this->save();

        // Mettre à jour les soldes des caisses
        if ($this->caisseSource) {
            $this->caisseSource->mettreAJourSolde();
        }

        if ($this->caisseDestination) {
            $this->caisseDestination->mettreAJourSolde();
        }

        return true;
    }

    public function rejeter(User $rejeteur, string $motifRejet): bool
    {
        $this->statut = 'rejete';
        $this->notes = ($this->notes ?? '') . "\nRejeté par {$rejeteur->name} : {$motifRejet}";
        $this->save();

        return true;
    }

    private function creerMouvementsCaisse(User $executeur): void
    {
        // Mouvement de sortie de la caisse source
        if ($this->caisseSource) {
            $mouvementSortie = new MouvementCaisse();
            $mouvementSortie->numero_mouvement = $this->genererNumeroMouvement('sortie');
            $mouvementSortie->caisse_id = $this->caisse_source_id;
            $mouvementSortie->type_mouvement = 'sortie';
            $mouvementSortie->categorie_mouvement = 'transfert_sortant';
            $mouvementSortie->montant = $this->montant;
            $mouvementSortie->solde_avant = $this->caisseSource->solde_actuel;
            $mouvementSortie->solde_apres = $this->caisseSource->solde_actuel - $this->montant;
            $mouvementSortie->date_mouvement = $this->date_transfert;
            $mouvementSortie->heure_mouvement = $this->heure_transfert ?? now()->format('H:i:s');
            $mouvementSortie->reference_externe = $this->id;
            $mouvementSortie->type_reference = 'transfert';
            $mouvementSortie->description = "Transfert vers " . $this->getDestinationLibelle();
            $mouvementSortie->effectue_par = $executeur->id;
            $mouvementSortie->valide = true;
            $mouvementSortie->save();
        }

        // Mouvement d'entrée dans la caisse destination
        if ($this->caisseDestination) {
            $mouvementEntree = new MouvementCaisse();
            $mouvementEntree->numero_mouvement = $this->genererNumeroMouvement('entree');
            $mouvementEntree->caisse_id = $this->caisse_destination_id;
            $mouvementEntree->type_mouvement = 'entree';
            $mouvementEntree->categorie_mouvement = 'transfert_entrant';
            $mouvementEntree->montant = $this->montant;
            $mouvementEntree->solde_avant = $this->caisseDestination->solde_actuel;
            $mouvementEntree->solde_apres = $this->caisseDestination->solde_actuel + $this->montant;
            $mouvementEntree->date_mouvement = $this->date_transfert;
            $mouvementEntree->heure_mouvement = $this->heure_transfert ?? now()->format('H:i:s');
            $mouvementEntree->reference_externe = $this->id;
            $mouvementEntree->type_reference = 'transfert';
            $mouvementEntree->description = "Transfert depuis " . $this->getSourceLibelle();
            $mouvementEntree->effectue_par = $executeur->id;
            $mouvementEntree->valide = true;
            $mouvementEntree->save();
        }
    }

    private function genererNumeroMouvement(string $type): string
    {
        $prefix = $type === 'entree' ? 'ME' : 'MS';
        $annee = Carbon::now()->format('Y');
        $compteur = MouvementCaisse::whereYear('created_at', $annee)->count() + 1;

        return "{$prefix}-{$annee}-" . str_pad($compteur, 4, '0', STR_PAD_LEFT);
    }

    public function getSourceLibelle(): string
    {
        if ($this->caisseSource) {
            return $this->caisseSource->nom;
        }

        if ($this->banqueSource) {
            return $this->banqueSource->nom;
        }

        return 'Source inconnue';
    }

    public function getDestinationLibelle(): string
    {
        if ($this->caisseDestination) {
            return $this->caisseDestination->nom;
        }

        if ($this->banqueDestination) {
            return $this->banqueDestination->nom;
        }

        return 'Destination inconnue';
    }

    public function getTypeLibelleAttribute(): string
    {
        return match($this->type_transfert) {
            'caisse_vers_banque' => 'Caisse → Banque',
            'banque_vers_caisse' => 'Banque → Caisse',
            'caisse_vers_caisse' => 'Caisse → Caisse',
            'depot_initial' => 'Dépôt Initial',
            'retrait_urgence' => 'Retrait Urgence',
            default => 'Autre',
        };
    }

    public function getStatutLibelleAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'valide' => 'Validé',
            'rejete' => 'Rejeté',
            'annule' => 'Annulé',
            default => 'Inconnu',
        };
    }

    public function getStatutCouleurAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'warning',
            'en_cours' => 'info',
            'valide' => 'success',
            'rejete' => 'danger',
            'annule' => 'secondary',
            default => 'secondary',
        };
    }
}
