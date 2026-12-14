<?php

/**
 * Catálogos usados en los formularios (antes estaban repetidos en cada vista).
 */
return [
    'edades' => range(15, 21),
    'semestres' => [5, 6],
    'grupos' => ['A', 'B', 'C'],
    'turnos' => ['Matutino', 'Vespertino'],
    'sexos' => ['Masculino', 'Femenino'],
    'especialidades' => [
        'Construcción',
        'Administración de Recursos Humanos',
        'Ofimática',
        'Programación',
        'Contabilidad',
        'Laboratorista Clínico',
    ],
    'grados' => ['M.C.', 'M.A.', 'LIC.', 'ING.', 'DR.', 'ARQ.'],
    'cargos' => ['Director', 'Directora', 'Jefe de Departamento'],
    'tipos_org' => [
        'Empresa',
        'Cámara o Asociacion de Empresarios',
        'Universidad o institución de Educación Superior',
        'Institución de Educación Media Superior',
        'Institución de Investigación o Postgrado',
        'Consejo de Ciencia y Tecnológia',
        'Gobierno Municipal',
        'Gobierno Estatal',
        'Gobierno Federal',
        'Asociación Civil',
        'Otras...',
    ],
    'giros_org' => [
        'Industria Extractiva',
        'Turismo',
        'Servicios de Salud',
        'Asociativas Civiles',
        'Comercio',
        'Servicios Financieros',
        'Educación',
        'Construcción',
        'Industria Energética',
        'Industria Manufacturera',
        'Transportes, Comunicaciones y Almacenamiento',
        'Servicios Profesionales y Almacenamiento',
        'Gobierno (Municipal, Estatal y Federal)',
    ],
    'tamanios_org' => ['Micro Empresa', 'Pequeña Empresa', 'Mediana Empresa', 'Grande Empresa'],
    'sectores' => ['Pública', 'Privada'],
    'dominios_correo' => [
        '@gmail.com', '@outlook.com', '@outlook.es', '@hotmail.com', '@hotmail.es',
        '@live.com.mx', '@icloud.com', '@yahoo.com',
    ],
    'estatus_informe' => ['Correcto', 'En Revision', 'Incorrecto'],
];
