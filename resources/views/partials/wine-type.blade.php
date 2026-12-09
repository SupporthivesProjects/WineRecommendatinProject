{{--
    Wine type with its icon. Product types are stored in mixed spelling
    ("Red", "RED", "white", "Rosé"...), so match them case-insensitively.
    Usage: @include('partials.wine-type', ['type' => $product->type, 'bold' => true])
--}}
@php
    $wineTypeName = trim((string) ($type ?? ''));
    $wineTypeKey = str_replace(['é', 'è'], 'e', mb_strtolower($wineTypeName));

    $wineTypeStyles = [
        'red' => ['icon' => 'fa-wine-glass', 'class' => 'text-danger', 'label' => 'Red Wine'],
        'white' => ['icon' => 'fa-wine-glass', 'class' => 'text-warning', 'label' => 'White Wine'],
        'rose' => ['icon' => 'fa-wine-glass', 'class' => 'text-pink', 'label' => 'Rosé Wine'],
        'sparkling' => ['icon' => 'fa-champagne-glasses', 'class' => 'text-info', 'label' => 'Sparkling Wine'],
        'still' => ['icon' => 'fa-tint', 'class' => 'text-primary', 'label' => 'Still Wine'],
    ];

    $wineTypeStyle = $wineTypeStyles[$wineTypeKey] ?? [
        'icon' => 'fa-wine-bottle',
        'class' => 'text-muted',
        'label' => $wineTypeName !== '' ? ucfirst($wineTypeName) . ' Wine' : 'Wine',
    ];
@endphp
<i class="fas {{ $wineTypeStyle['icon'] }} {{ $wineTypeStyle['class'] }}" title="{{ $wineTypeStyle['label'] }}"></i>
<span class="{{ $wineTypeStyle['class'] }}">@if ($bold ?? false)<b>{{ $wineTypeStyle['label'] }}</b>@else{{ $wineTypeStyle['label'] }}@endif</span>
