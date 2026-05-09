<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
     protected $table = 'agents';

    protected $primaryKey = 'id';

    public $timestamps = false; // Symfony ERP n'a pas created_at

    protected $fillable = [
        'nomcomplet',
        'numeromachine',
        'idrh',
        'cin',
        'soldecongeannuel',
        'gsm',
        'mail',
        'id_famille',
        'prenom',
        'daten',
        'id_gouvn',
        'id_banque',
        'prenompere',
        'prenomgp',
        'nompmere',
        'codepostal',
        'longeur',
        'idpersonnel',
        'cip',
        'dates',
        'photo',
        'accuetiv',
        'id_type_permis',
        'id_niveauxage',
        'datenaissance',
        'lieunaissance',
        'id_niveaueducatif',
        'id_sexe',
        'id_etatcivil',
        'adresse',
        'etatmulitaire',
        'id_type',
        'id_pays',
        'id_emplacement',
        'dateaffiliation',
        'nbrenfants',
        'cheffamille',
        'withretard',
        'domicilier',
        'is_etudiant',
        'is_professeur',
        'is_scolarite',
        'id_gouvernerat',
        'lieun',
        'age',
        'idcnss',
        'regroupement',
        'id_regrouppement',
        'active',
        'id_motifabsence',
        'datesortie',
        'id_codesociale',
        'rib',
        'id_dossier',
        'nomar',
        'prenomar',
        'typesanguain',
        'datecin',
        'placecin',
        'dateemisecin',
        'lieuemisecin',
        'adressecin',
        'is_chercheur',
        'numeropassport',
        'nomjeunefille'
    ];
}
