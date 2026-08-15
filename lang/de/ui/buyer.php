<?php
declare(strict_types=1);

return [
    'title' => 'Käuferprofil',
    'subtitle' => 'Beschreiben Sie Ihre Akquisitionsinteressen, damit Verkäufer und Matching besser funktionieren.',
    'sections' => [
        'interests' => 'Investitionsinteressen',
        'categories' => 'Bevorzugte Asset-Kategorien',
        'budgets' => 'Budgetspannen nach Währung',
        'purchases' => 'Gekaufte Assets',
    ],
    'fields' => [
        'bio' => 'Über Ihren Investmentfokus',
        'bio_placeholder' => 'Beschreiben Sie Branchen, Regionen, Deal-Typen und was Sie erwerben möchten…',
        'categories_hint' => 'Wählen Sie Kategorien, die zu den Assets passen, die Sie erwerben möchten.',
        'budgets_empty' => 'Noch keine Budgetspannen. Fügen Sie eine hinzu, um das Matching in jeder Investitionswährung zu unterstützen.',
        'min_budget' => 'Mindestbudget',
        'max_budget' => 'Maximalbudget',
        'available_balance' => 'Verfügbares Guthaben',
        'amount_placeholder' => '1 000 000',
        'currency' => 'Währung',
    ],
    'purchases' => [
        'empty' => 'Sie haben noch keine Assets gekauft.',
        'purchased_on' => 'Gekauft am :date',
        'price_paid' => 'Gezahlter Preis',
    ],
    'actions' => [
        'save' => 'Profil speichern',
        'add_budget' => 'Budget hinzufügen',
        'remove_budget' => 'Entfernen',
        'retry' => 'Erneut versuchen',
    ],
    'messages' => [
        'loading' => 'Profil wird geladen…',
        'saved' => 'Ihr Profil wurde aktualisiert.',
        'load_error' => 'Profil konnte nicht geladen werden. Bitte erneut versuchen.',
    ],
    'nav' => [
        'home' => 'Marktplatz',
        'profile' => 'Mein Profil',
    ],
];
