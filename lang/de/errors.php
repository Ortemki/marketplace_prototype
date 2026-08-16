<?php
declare(strict_types=1);

return [

    'unauthenticated' => 'Eine Authentifizierung ist erforderlich.',
    'forbidden' => 'Sie sind nicht berechtigt, diese Aktion auszuführen.',
    'not_found' => 'Die angeforderte Ressource wurde nicht gefunden.',
    'bad_request' => 'Die Anfrage konnte nicht verarbeitet werden.',
    'validation' => 'Die angegebenen Daten sind ungültig.',
    'too_many_requests' => 'Zu viele Anfragen. Bitte versuchen Sie es später erneut.',
    'service_unavailable' => 'Der Dienst ist vorübergehend nicht verfügbar. Bitte versuchen Sie es später erneut.',
    'entities' => [
        'role_not_found' => 'Die Rolle „:role“ ist im Projekt nicht konfiguriert.',
        'buyer_profile_not_found' => 'Ihr Käuferprofil konnte nicht gefunden werden.',
        'seller_profile_not_found' => 'Ihr Verkäuferprofil konnte nicht gefunden werden.',
        'asset_not_found' => 'Dieses Asset konnte nicht gefunden werden oder ist nicht mehr verfügbar.',
        'user_not_found' => 'Dieser Benutzer konnte nicht gefunden werden.',
        'conversation_not_found' => 'Diese Unterhaltung konnte nicht gefunden werden.',
    ],
    'buyer' => [
        'insufficient_balance' => 'Sie haben nicht genug Guthaben in dieser Währung, um den Kauf abzuschließen.',
        'asset_already_purchased' => 'Sie haben dieses Asset bereits gekauft.',
    ],
    'messages' => [
        'recipient_unavailable' => 'Der Verkäufer kann derzeit keine Nachrichten empfangen.',
    ],
    'permissions' => [
        'denied' => 'Sie haben keine Berechtigung, diese Aktion auszuführen.',
    ],
    'users' => [
        'account_suspended' => 'Ihr Konto wurde gesperrt. Bitte wenden Sie sich an den Plattform-Support.',
    ],
];
