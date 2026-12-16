<x-layout>
    @isset($modulosFormativos)
        <ul class="grid gap-4 sm:grid-cols-2">
        <x-tarjeta-detalle-modulo-formativo :modulosFormativos="$modulosFormativos" :cicloCodigo="$cicloCodigo" />
        </ul>
    @endisset
</x-layout>
