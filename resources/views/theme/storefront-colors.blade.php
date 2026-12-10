<style>
    .spice-storefront {
        @foreach (\App\Support\StorefrontColors::SETTINGS as $setting => [$token, , , $previousColors])
            @php($color = \App\Support\StorefrontColors::custom(data_get($generalsetting ?? null, $setting), $previousColors))
            @if ($color !== null)
                --spice-custom-{{ $token }}: {{ $color }};
            @endif
        @endforeach
    }
</style>
