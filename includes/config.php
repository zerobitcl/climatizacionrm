<?php
/**
 * Climatización RM — configuración global.
 * Único punto de edición para contacto, horario, comunas, servicios y FAQ.
 * IMPORTANTE: los valores marcados [REEMPLAZAR] son placeholders.
 */

$SITE = [
    'brand'       => 'Climatización RM',
    'domain'      => 'climatizacionrm.cl',
    'base_url'    => 'https://climatizacionrm.cl',
    'contacto'    => 'Hennry',                // Persona de contacto (no se muestra en el sitio)
    'tel'         => '+56938670287',          // formato E.164 (schema + tel:)
    'tel_display' => '+56 9 3867 0287',
    'wa'          => '56938670287',           // sin "+" (wa.me)
    'logo'        => '/assets/img/logo-climatizacion-rm.webp', // 512x512, para schema.org
    'email'       => 'contacto@climatizacionrm.cl',
    'horario_txt' => 'Lun–Vie 08:30–19:00 · Sáb 09:00–14:00',
    // Para schema: días y horas (formato 24h)
    'horario'     => [
        ['days' => ['Monday','Tuesday','Wednesday','Thursday','Friday'], 'opens' => '08:30', 'closes' => '19:00'],
        ['days' => ['Saturday'], 'opens' => '09:00', 'closes' => '14:00'],
    ],
    'garantia_meses' => 12,                   // [VERIFICAR] debe coincidir con la garantía real
    'og_image'    => '/assets/img/climatizacion-rm-og-instalacion-split.jpg', // 1200x630, subir antes de producción
    'lastmod'     => '2026-12-10',
];

/** Socio ejecutor. Aparece en footer, galería y schema (parentOrganization). */
$PARTNER = [
    'name' => 'Boreal Integrales SpA',
    'logo' => '/assets/img/boreal-integrales-spa-logo.png',
    'rut'  => '',   // [REEMPLAZAR] RUT de la empresa: se muestra en el footer y va al schema (taxID) si se completa
];

/** Galería de trabajos reales (4:3, 800x600). 'f' = archivo en /assets/img. */
$GALERIA = [
    ['f' => 'instalacion-split-clark-vacio-manometros.webp', 'cap' => 'Vacío con bomba y manómetros · Split Clark',
     'alt' => 'Técnico con manómetros y bomba de vacío conectados a la condensadora de un split Clark en un balcón'],
    ['f' => 'instalacion-split-clark-unidad-interior-condensadora.webp', 'cap' => 'Unidad interior y condensadora Clark',
     'alt' => 'Split Clark instalado: unidad interior en el muro y condensadora en soporte mural tras el ventanal'],
    ['f' => 'instalacion-condensadora-snw-soporte-metalico.webp', 'cap' => 'Condensadora SNW sobre soporte metálico',
     'alt' => 'Condensadora SNW sobre soporte metálico en una cubierta, con cañería aislada hacia el edificio'],
    ['f' => 'instalacion-split-muro-clark-living.webp', 'cap' => 'Split Muro Clark · living',
     'alt' => 'Split muro Clark instalado en la parte alta de un muro de living, junto a una cortina'],
    ['f' => 'instalacion-condensadora-clark-balcon-departamento.webp', 'cap' => 'Condensadora Clark sobre soportes antivibratorios',
     'alt' => 'Condensadora Clark apoyada sobre soportes antivibratorios en el balcón de un departamento'],
    ['f' => 'instalacion-split-piso-cielo-sala-amplia.webp', 'cap' => 'Split piso-cielo en sala amplia',
     'alt' => 'Equipo split piso-cielo colgado con soporte metálico en una sala de cielo alto'],
    ['f' => 'instalacion-condensadora-samsung-balcon-edificio.webp', 'cap' => 'Condensadora Samsung en soporte mural',
     'alt' => 'Condensadora Samsung en soporte mural en el balcón de un edificio, con vista a la cordillera'],
    ['f' => 'instalacion-condensadora-clark-fachada-casa.webp', 'cap' => 'Condensadora Clark en fachada de casa',
     'alt' => 'Condensadora Clark en soportes sobre la fachada revestida de una casa, con cañería en canaleta'],
    ['f' => 'instalacion-split-muro-samsung-departamento.webp', 'cap' => 'Split Muro Samsung · departamento',
     'alt' => 'Split muro Samsung instalado en un departamento de piso alto con vista a la ciudad'],
];

/**
 * Comunas. 'live' => true solo si existe /comunas/{slug}.php (evita enlaces 404).
 * 'tiempo' son tiempos de llegada referenciales [VERIFICAR].
 */
$COMUNAS = [
    'las-condes'     => ['name' => 'Las Condes',     'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => true,
        'sectores' => ['El Golf', 'Apoquindo', 'Escuela Militar', 'Los Dominicos', 'San Carlos de Apoquindo'],
        'nota' => 'Gran parte de los equipos van en departamentos: la condensadora requiere autorización de la administración y, en pisos altos con fachada poniente, conviene subir un escalón de capacidad.'],
    'providencia'    => ['name' => 'Providencia',    'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'nunoa'          => ['name' => 'Ñuñoa',          'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'vitacura'       => ['name' => 'Vitacura',       'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'lo-barnechea'   => ['name' => 'Lo Barnechea',   'zona' => 'Oriente', 'tiempo' => '90–120 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'la-reina'       => ['name' => 'La Reina',       'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'penalolen'      => ['name' => 'Peñalolén',      'zona' => 'Oriente', 'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'la-florida'     => ['name' => 'La Florida',     'zona' => 'Sur',     'tiempo' => '90–120 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'maipu'          => ['name' => 'Maipú',          'zona' => 'Poniente','tiempo' => '90–120 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'macul'          => ['name' => 'Macul',          'zona' => 'Sur',     'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'santiago-centro'=> ['name' => 'Santiago Centro','zona' => 'Centro',  'tiempo' => '60–90 min', 'live' => false, 'sectores' => [], 'nota' => ''],
    'chicureo'       => ['name' => 'Chicureo',       'zona' => 'Norte',   'tiempo' => '120–150 min','live' => false, 'sectores' => [], 'nota' => ''],
];

$SERVICIOS = [
    ['id' => 'instalacion', 'icon' => 'split', 'tag' => 'Split Muro Inverter',
     'name' => 'Instalación Split Inverter',
     'desc' => 'Cañería de cobre aislada, vacío con bomba y manómetro, prueba de estanqueidad y puesta en marcha con el equipo funcionando frente a ti.',
     'points' => ['Frío/calor (bomba de calor)', 'Soporte y desagüe incluidos en cotización', 'Boleta o factura']],
    ['id' => 'mantencion', 'icon' => 'turbine', 'tag' => 'Preventiva',
     'name' => 'Mantención Preventiva Profunda',
     'desc' => 'Desarme de la unidad interior, hidrolavado de turbina, limpieza de filtros y bandeja, revisión de presiones y de drenaje.',
     'points' => ['Hidrolavado de turbina', 'Medición de presiones', 'Informe del estado del equipo']],
    ['id' => 'reparacion', 'icon' => 'gauge', 'tag' => 'Urgencia',  'urgent' => true,
     'name' => 'Reparación y Carga de Gas',
     'desc' => 'Detección de fuga, soldadura, vacío y recarga de gas refrigerante R32 o R410A según la etiqueta del equipo. Fallas de placa, sensores y ventiladores.',
     'points' => ['Gas R32 / R410A', 'Diagnóstico con manómetros', 'Visita de urgencia']],
    ['id' => 'comercial', 'icon' => 'building', 'tag' => 'Comercial',
     'name' => 'Climatización Comercial y Oficinas',
     'desc' => 'Equipos split muro, cassette y piso-cielo para oficinas, locales y salas técnicas. Planes de mantención por contrato con factura.',
     'points' => ['Cassette y piso-cielo', 'Contratos de mantención', 'Factura con IVA']],
];

$METRICAS = [  // [VERIFICAR] solo publicar cifras que se cumplan en terreno
    ['v' => $SITE['garantia_meses'] . ' meses', 'l' => 'garantía escrita de instalación'],
    ['v' => 'Vacío y prueba', 'l' => 'de estanqueidad en cada instalación'],
    ['v' => 'Boleta o factura', 'l' => 'en cada trabajo'],
];

$FAQS = [
    ['q' => '¿Cuánto cuesta instalar un split inverter en Santiago?',
     'a' => 'El valor depende de los metros de cañería, la altura de la condensadora y el tipo de soporte, y se te entrega cerrado por escrito antes de ir a trabajar. Con fotos del lugar por WhatsApp se cotiza el mismo día; si hay que ver el sitio, la visita técnica se coordina sin costo oculto.'],
    ['q' => '¿Cada cuánto se debe hacer la mantención del aire acondicionado?',
     'a' => 'Una vez al año como mínimo, idealmente antes de que parta el calor en octubre. Si usas el equipo también como calefacción en invierno, tienes mascotas o está en un local con mucho polvo, conviene hacerla cada seis meses.'],
    ['q' => '¿Qué BTU necesito para una pieza de 20 m² en Santiago?',
     'a' => 'Para 20 m² con orientación normal, 12.000 BTU alcanzan; si recibe sol de tarde poniente, sube a 18.000 BTU. Usamos una base de 600 BTU por m² corregida por orientación, que es lo que calcula la herramienta de esta página.'],
    ['q' => '¿Mi equipo usa gas R32 o R410A?',
     'a' => 'Lo dice la etiqueta técnica de la unidad exterior: los equipos más nuevos suelen traer R32 y los anteriores R410A. No se pueden mezclar; antes de cargar se confirma el gas, se revisa si hay fuga y se hace vacío para no contaminar el circuito.'],
    ['q' => '¿Entregan boleta o factura y garantía por escrito?',
     'a' => 'Sí, emitimos boleta o factura en todos los trabajos y la instalación incluye garantía escrita de ' . $SITE['garantia_meses'] . ' meses sobre la mano de obra y las uniones. La garantía del equipo la da el fabricante o el distribuidor donde lo compraste.'],
    ['q' => '¿Un split inverter sirve para calefaccionar en invierno?',
     'a' => 'Sí, siempre que sea un modelo frío/calor (bomba de calor), que entrega más calor del que consume en electricidad. En Santiago funciona bien durante todo el invierno y suele ser más económico de operar que una estufa eléctrica.'],
];

require_once __DIR__ . '/helpers.php';
