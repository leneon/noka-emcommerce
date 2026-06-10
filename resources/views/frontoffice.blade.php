<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>korastore — Boutique en ligne</title>
    <meta name="description" content="Découvrez les meilleures offres de korastore. Livraison rapide, paiement à la livraison.">
    @vite(['resources/css/app.css', 'resources/js/frontoffice.jsx'])
</head>
<body>
    {{-- Point de montage React --}}
    <div id="root"></div>
</body>
</html>
