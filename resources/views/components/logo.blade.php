@props(['class' => 'h-10', 'variant' => 'light'])

@php
    $isDark = $variant === 'dark';
    $markColor = $isDark ? '#FFFFFF' : '#0F172A';
    $accentColor = '#0EA5E9';
    $textColor = $isDark ? '#FFFFFF' : '#0F172A';
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 150" class="{{ $class }}">
  <defs>
    <style>
      .text-align-{{ $variant }} {
        font-family: 'Montserrat', 'Inter', sans-serif;
        font-weight: 800;
        fill: {{ $textColor }};
        font-size: 52px;
      }
      .text-crm-{{ $variant }} {
        font-family: 'Montserrat', 'Inter', sans-serif;
        font-weight: 300;
        fill: {{ $accentColor }};
        font-size: 52px;
        letter-spacing: 4px;
      }
    </style>
  </defs>

  <rect width="600" height="150" fill="none"/>

  <g id="Logomark" transform="translate(40, 35)">
    <path d="M 40 0 L 0 80 L 16 80 L 40 32 L 40 0 Z" fill="{{ $markColor }}" />
    <path d="M 46 12 L 55 12 L 67 36 L 46 36 Z" fill="{{ $accentColor }}" />
    <path d="M 46 44 L 71 44 L 83 60 L 46 60 Z" fill="{{ $accentColor }}" />
    <path d="M 46 68 L 87 68 L 93 80 L 46 80 Z" fill="{{ $accentColor }}" />
  </g>

  <g id="Typography" transform="translate(170, 92)">
    <text class="text-align-{{ $variant }}">Align</text>
    <text class="text-crm-{{ $variant }}" x="152">CRM</text>
  </g>
</svg>
