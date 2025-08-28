<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('domaines')->insert([
            ['nom' => 'Santé maternelle et infantile'],
            ['nom' => 'Lutte contre les maladies (VIH/Sida, tuberculose, paludisme, cancer)'],
            ['nom' => 'Accès aux soins médicaux et hygiène'],
            ['nom' => 'Planification familiale'],
            ['nom' => 'Nutrition et lutte contre la malnutrition'],
            ['nom' => 'Protection de l’environnement et reboisement'],
            ['nom' => 'Adaptation au changement climatique'],
            ['nom' => 'Gestion durable des ressources naturelles'],
            ['nom' => 'Accès à l’eau potable et assainissement'],
            ['nom' => 'Énergies renouvelables'],
            ['nom' => 'Sécurité alimentaire et nutritionnelle'],
            ['nom' => 'Soutien aux activités génératrices de revenus (AGR)'],
            ['nom' => 'Inclusion financière et microcrédit'],
            ['nom' => 'Promotion de l’entrepreneuriat des jeunes'],
            ['nom' => 'Développement local et communautaire'],
            ['nom' => 'Protection de l’enfance et des jeunes'],
            ['nom' => 'Droits humains et autonomisation des femmes'],
            ['nom' => 'Lutte contre la toxicodépendance'],
            ['nom' => 'Protection sociale et sécurité sociale'],
            ['nom' => 'Promotion des droits des personnes handicapées'],
            ['nom' => 'Renforcement de la gouvernance locale'],
            ['nom' => 'Consolidation de la paix et cohésion sociale'],
            ['nom' => 'Lutte contre la corruption et transparence'],
            ['nom' => 'Dialogue intercommunautaire et interculturel'],
            ['nom' => 'Éducation et formation professionnelle'],
            ['nom' => 'Sensibilisation aux droits numériques et cybersécurité'],
            ['nom' => 'Formation et coaching des acteurs locaux'],
            ['nom' => 'Technologies de l’information et communication (TIC) pour le développement'],
            ['nom' => 'Innovation sociale et social business'],
            ['nom' => 'Recherche et plaidoyer'],
            ['nom' => 'Sport et culture'],
            ['nom' => 'Promotion de la diversité culturelle et linguistique'],
            ['nom' => 'Gestion des risques et résilience face aux catastrophes naturelles'],
        ]);
    }
}