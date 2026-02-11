<svg viewBox="0 0 70 70" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <!-- Gradiente per il cerchio -->
        <linearGradient id="circleGradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#ffeb3b;stop-opacity:1" />
            <stop offset="100%" style="stop-color:#fbc02d;stop-opacity:1" />
        </linearGradient>
        
        <!-- Ombra -->
        <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur in="SourceAlpha" stdDeviation="2"/>
            <feOffset dx="0" dy="2" result="offsetblur"/>
            <feComponentTransfer>
                <feFuncA type="linear" slope="0.3"/>
            </feComponentTransfer>
            <feMerge>
                <feMergeNode/>
                <feMergeNode in="SourceGraphic"/>
            </feMerge>
        </filter>
    </defs>
    
    <!-- Cerchio principale con gradiente e ombra -->
    <circle cx="35" cy="35" r="30" fill="url(#circleGradient)" filter="url(#shadow)"/>
    
    <!-- Testo dentro il cerchio -->
    <g transform="translate(35, 35)">
        <!-- THE -->
        <text x="0" y="-12" font-family="Arial, Helvetica, sans-serif" font-size="8" font-weight="700" fill="#000000" text-anchor="middle" letter-spacing="1">THE</text>
        
        <!-- AULAB -->
        <text x="0" y="2" font-family="Arial, Helvetica, sans-serif" font-size="13" font-weight="700" fill="#000000" text-anchor="middle" letter-spacing="0.5">AULAB</text>
        
        <!-- POST -->
        <text x="0" y="14" font-family="Arial, Helvetica, sans-serif" font-size="10" font-weight="700" fill="#000000" text-anchor="middle" letter-spacing="1">POST</text>
    </g>
</svg>
