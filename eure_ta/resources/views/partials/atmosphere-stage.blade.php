@php
    $stageId = $stageId ?? 'eure-atmosphere-stage';
    $tone = $tone ?? 'light';
    $isDark = $tone === 'dark';
    $iceParticles = [
        ['x' => '5%',  'size' => '14px', 'dur' => '9.4s',  'delay' => '-1.4s', 'drift' => '22px',  'rot' => '150deg',  'alpha' => '0.84', 'kind' => 'crystal'],
        ['x' => '14%', 'size' => '10px', 'dur' => '12.2s', 'delay' => '-5.8s', 'drift' => '-16px', 'rot' => '-120deg', 'alpha' => '0.72', 'kind' => 'shard'],
        ['x' => '24%', 'size' => '15px', 'dur' => '8.9s',  'delay' => '-2.9s', 'drift' => '24px',  'rot' => '180deg',  'alpha' => '0.86', 'kind' => 'crystal'],
        ['x' => '36%', 'size' => '10px', 'dur' => '11.4s', 'delay' => '-7.6s', 'drift' => '-18px', 'rot' => '140deg',  'alpha' => '0.70', 'kind' => 'drop'],
        ['x' => '49%', 'size' => '14px', 'dur' => '10.2s', 'delay' => '-3.2s', 'drift' => '20px',  'rot' => '-160deg', 'alpha' => '0.80', 'kind' => 'shard'],
        ['x' => '62%', 'size' => '16px', 'dur' => '12.4s', 'delay' => '-8.5s', 'drift' => '-22px', 'rot' => '175deg',  'alpha' => '0.84', 'kind' => 'crystal'],
        ['x' => '75%', 'size' => '11px', 'dur' => '9.6s',  'delay' => '-4.1s', 'drift' => '18px',  'rot' => '-135deg', 'alpha' => '0.74', 'kind' => 'drop'],
        ['x' => '87%', 'size' => '15px', 'dur' => '10.8s', 'delay' => '-6.3s', 'drift' => '-20px', 'rot' => '165deg',  'alpha' => '0.84', 'kind' => 'crystal'],
        ['x' => '94%', 'size' => '10px', 'dur' => '11.8s', 'delay' => '-2.2s', 'drift' => '-14px', 'rot' => '-145deg', 'alpha' => '0.74', 'kind' => 'shard'],
    ];
@endphp

<div class="eure-atmosphere {{ $isDark ? 'eure-atmosphere--dark' : '' }}" id="{{ $stageId }}" aria-hidden="true">
    <div class="eure-frost-layer">
        @foreach ($iceParticles as $p)
            <span
                class="eure-frost-flake"
                style="--x: {{ $p['x'] }}; --size: {{ $p['size'] }}; --dur: {{ $p['dur'] }}; --delay: {{ $p['delay'] }}; --drift: {{ $p['drift'] }}; --rot: {{ $p['rot'] }}; --alpha: {{ $p['alpha'] }};"
            >
                @if ($p['kind'] === 'crystal')
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L14.2 8.2L20.5 6.5L16.2 12L20.5 17.5L14.2 15.8L12 22L9.8 15.8L3.5 17.5L7.8 12L3.5 6.5L9.8 8.2L12 2Z" fill="#FFFFFF" fill-opacity="0.92" stroke="{{ $isDark ? '#FFFFFF' : '#01603A' }}" stroke-opacity="0.45" stroke-width="1.15" stroke-linejoin="round"/>
                    </svg>
                @elseif ($p['kind'] === 'shard')
                    <svg viewBox="0 0 20 20" fill="none">
                        <polygon points="10,1 16,10 10,19 4,10" fill="#FFFFFF" fill-opacity="0.88" stroke="{{ $isDark ? '#E8F3EE' : '#01603A' }}" stroke-opacity="0.42" stroke-width="1.15" stroke-linejoin="round"/>
                    </svg>
                @else
                    <svg viewBox="0 0 16 16" fill="none">
                        <circle cx="8" cy="8" r="5" fill="#FFFFFF" fill-opacity="0.92" stroke="{{ $isDark ? '#FFFFFF' : '#212121' }}" stroke-opacity="0.35" stroke-width="1.1"/>
                    </svg>
                @endif
            </span>
        @endforeach
    </div>
</div>
