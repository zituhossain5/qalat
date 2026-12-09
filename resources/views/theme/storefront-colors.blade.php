@php
    $colorSettings = [
        'primary' => ['primary_color', ['#0d6efd', '#e8861a', '#f28c00']],
        'secondary' => ['secodery_color', ['#198754']],
        'footer' => ['footer_color', ['#222222', '#321608']],
        'copyright' => ['copyright_color', ['#111111', '#000000']],
    ];
@endphp
<style>
    .spice-storefront {
        @foreach ($colorSettings as $token => [$setting, $legacyDefaults])
            @php($color = strtolower(trim((string) data_get($generalsetting ?? null, $setting))))
            @if (preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/D', $color) && !in_array($color, $legacyDefaults, true))
                --spice-custom-{{ $token }}: {{ $color }};
            @endif
        @endforeach
    }
</style>
