<?php

require_once __DIR__ . '/../../config/database.php';

final class TripCatalog
{
    public const DESTINATIONS = [
        'Tozeur' => ['tozeur.jpg', 'Oasis & désert', 'Palmeraies, architecture de briques et paysages du Sud tunisien.'],
        'Djerba' => ['Djerba.jpg', 'Île & littoral', 'Villages blancs et plages ouvertes sur la Méditerranée.'],
        'El Jem' => ['jem.jpg', 'Patrimoine', 'Un amphithéâtre romain au cœur de la ville.'],
        'Carthage' => ['carthage.jpg', 'Patrimoine', 'Des vestiges antiques face au golfe de Tunis.'],
        'Sidi Bou Said' => ['sidi_bou_said.jpg', 'Île & littoral', 'Ruelles bleues et blanches au-dessus de la baie.'],
        'Tunis' => ['tunis.jpg', 'Patrimoine', 'Les souks, les portes et les ruelles de la médina.'],
        'Dougga' => ['dougga.jpg', 'Patrimoine', 'Un site antique au milieu des collines du Nord.'],
        'Kairouan' => ['kairouan.png', 'Patrimoine', 'La Grande Mosquée et les ruelles de la médina.'],
        'Ain drahem et Tbarka' => ['tbarka.jpeg', 'Île & littoral', 'De la forêt de chênes aux aiguilles de Tabarka.'],
    ];

    public static function availability(): array
    {
        $rows = Config::getConnexion()->query(
            'SELECT b.destination, b.depart, GREATEST(b.nbr_place - COUNT(r.id_reservation), 0) AS seats
             FROM bus b LEFT JOIN reservation r ON r.matricule = b.matricule
             GROUP BY b.matricule, b.destination, b.depart, b.nbr_place'
        )->fetchAll();

        $availability = [];
        foreach ($rows as $row) {
            $destination = $row['destination'];
            $availability[$destination]['seats'] = ($availability[$destination]['seats'] ?? 0) + (int) $row['seats'];
            if ($row['seats'] > 0 && preg_match('/^\d{2}:\d{2}(?::\d{2})?$/', $row['depart'])) {
                $availability[$destination]['departures'][] = substr($row['depart'], 0, 5);
            }
        }

        foreach ($availability as &$trip) {
            $trip['departures'] = array_values(array_unique($trip['departures'] ?? []));
            sort($trip['departures']);
        }
        unset($trip);

        return $availability;
    }
}
