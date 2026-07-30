@php
    $lat = (float) $record->latitude;
    $lng = (float) $record->longitude;
    $delta = 0.01;
    $bbox = ($lng - $delta).','.($lat - $delta).','.($lng + $delta).','.($lat + $delta);
@endphp
<div class="overflow-hidden rounded-lg border border-gray-200 dark:border-white/10">
    <iframe
        title="Lokasi Pengiriman"
        width="100%"
        height="300"
        style="border:0"
        loading="lazy"
        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $bbox }}&marker={{ $lat }},{{ $lng }}"
    ></iframe>
</div>
