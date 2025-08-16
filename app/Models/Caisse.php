<?php

namespace App\Models;

use App\Traits\BelongsToStation;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Caisse extends Model
{
    use HasFactory, HasUuids, BelongsToStation;

    protected $fillable = [
        'nom',
        'description',
        'solde_initial',
        'solde_actuel',
        'limite_maximale',
        'seuil_alerte',
        'type_caisse',
        'localisation',
        'responsable_id',
        'active',
        'horaires_acces',
        'derniere_verification',
        'user_creator_id',
        'station_id',
    ];

    protected $casts = [
        'solde_initial' => 'decimal:2',
        'solde_actuel' => 'decimal:2',
        'limite_maximale' => 'decimal:2',
        'seuil_alerte' => 'decimal:2',
        'active' => 'boolean',
        'horaires_acces' => 'array',
        'derniere_verification' => 'datetime',
    ];

    // Relations
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_creator_id');
    }

    public function mouvements(): HasMany
    {
        return $this->hasMany(MouvementCaisse::class);
    }

    public function transfertsSource(): HasMany
    {
        return $this->hasMany(TransfertFond::class, 'caisse_source_id');
    }

    public function transfertsDestination(): HasMany
    {
        return $this->hasMany(TransfertFond::class, 'caisse_destination_id');
    }

    public function rapportsJournaliers(): HasMany
    {
        return $this->hasMany(RapportJournalier::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopePrincipales($query)
    {
        return $query->where('type_caisse', 'principale');
    }

    public function scopeSecondaires($query)
    {
        return $query->where('type_caisse', 'secondaire');
    }

    // Méthodes métier
    public function calculerSoldeTheorique(): float
    {
        $soldeInitial = $this->solde_initial;

        $totalEntrees = $this->mouvements()
            ->where('type_mouvement', 'entree')
            ->where('valide', true)
            ->sum('montant');

        $totalSorties = $this->mouvements()
            ->where('type_mouvement', 'sortie')
            ->where('valide', true)
            ->sum('montant');

        return $soldeInitial + $totalEntrees - $totalSorties;
    }

    public function mettreAJourSolde(): void
    {
        $this->solde_actuel = $this->calculerSoldeTheorique();
        $this->save();
    }

    public function estAuDessusLimite(): bool
    {
        return $this->limite_maximale && $this->solde_actuel > $this->limite_maximale;
    }

    public function estEnDessousSeuilAlerte(): bool
    {
        return $this->seuil_alerte && $this->solde_actuel < $this->seuil_alerte;
    }

    public function getStatutCouleurAttribute(): string
    {
        if ($this->estAuDessusLimite()) {
            return 'danger';
        }

        if ($this->estEnDessousSeuilAlerte()) {
            return 'warning';
        }

        return 'success';
    }

    public function getStatutLibelleAttribute(): string
    {
        if ($this->estAuDessusLimite()) {
            return 'Limite dépassée';
        }

        if ($this->estEnDessousSeuilAlerte()) {
            return 'Seuil d\'alerte';
        }

        return 'Normal';
    }

    public function getMouvementsDuJour($date = null): HasMany
    {
        $date = $date ?: Carbon::today();

        return $this->mouvements()->whereDate('date_mouvement', $date);
    }

    public function getRecettesDuJour($date = null): float
    {
        $date = $date ?: Carbon::today();

        return $this->mouvements()
            ->where('type_mouvement', 'entree')
            ->whereDate('date_mouvement', $date)
            ->where('valide', true)
            ->sum('montant');
    }

    public function getSortiesDuJour($date = null): float
    {
        $date = $date ?: Carbon::today();

        return $this->mouvements()
            ->where('type_mouvement', 'sortie')
            ->whereDate('date_mouvement', $date)
            ->where('valide', true)
            ->sum('montant');
    }

    public function genererRapportJournalier($date = null): RapportJournalier
    {
        $date = $date ?: Carbon::today();

        // Vérifier si un rapport existe déjà
        $rapportExistant = $this->rapportsJournaliers()
            ->where('date_rapport', $date)
            ->first();

        if ($rapportExistant) {
            return $rapportExistant;
        }

        // Calculer les données du rapport
        $soldeOuverture = $this->calculerSoldeOuverture($date);
        $totalRecettes = $this->getRecettesDuJour($date);
        $totalSorties = $this->getSortiesDuJour($date);
        $soldeFermeture = $soldeOuverture + $totalRecettes - $totalSorties;

        $rapport = new RapportJournalier();
        $rapport->numero_rapport = $this->genererNumeroRapport($date);
        $rapport->date_rapport = $date;
        $rapport->caisse_id = $this->id;
        $rapport->solde_ouverture = $soldeOuverture;
        $rapport->solde_fermeture = $soldeFermeture;
        $rapport->solde_theorique = $soldeFermeture;
        $rapport->total_recettes = $totalRecettes;
        $rapport->total_sorties = $totalSorties;
        $rapport->etabli_par = \Filament\Facades\Filament::auth()->user()?->id;
        $rapport->date_etablissement = now();
        $rapport->statut = 'etabli';
        $rapport->save();

        return $rapport;
    }

    private function calculerSoldeOuverture($date): float
    {
        $dateDebut = Carbon::parse($date)->startOfDay();

        $soldeInitial = $this->solde_initial;

        $mouvementsAnterieurs = $this->mouvements()
            ->where('date_mouvement', '<', $dateDebut)
            ->where('valide', true);

        $entreesAnterieures = $mouvementsAnterieurs
            ->where('type_mouvement', 'entree')
            ->sum('montant');

        $sortiesAnterieures = $mouvementsAnterieurs
            ->where('type_mouvement', 'sortie')
            ->sum('montant');

        return $soldeInitial + $entreesAnterieures - $sortiesAnterieures;
    }

    private function genererNumeroRapport($date): string
    {
        $annee = Carbon::parse($date)->format('Y');
        $mois = Carbon::parse($date)->format('m');
        $jour = Carbon::parse($date)->format('d');

        $compteur = RapportJournalier::whereYear('date_rapport', $annee)
            ->whereMonth('date_rapport', $mois)
            ->count() + 1;

        return "RJ-{$annee}{$mois}-" . str_pad($compteur, 4, '0', STR_PAD_LEFT);
    }

    public function getTypeLibelleAttribute(): string
    {
        return match($this->type_caisse) {
            'principale' => 'Caisse Principale',
            'secondaire' => 'Caisse Secondaire',
            'coffre_fort' => 'Coffre-fort',
            'tiroir' => 'Tiroir-caisse',
            default => 'Autre',
        };
    }
}
