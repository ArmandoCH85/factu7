<?php

return [
    'name' => 'Leads',
    'version' => '1.0.0',
    'description' => 'Módulo para gestión de leads y prospectos de clientes',
    
    // Configuraciones específicas del módulo
    'lead_statuses' => [
        'new' => 'Nuevo',
        'contacted' => 'Contactado',
        'qualified' => 'Calificado',
        'won' => 'Ganado',
        'lost' => 'Perdido',
    ],
    
    'lead_sources' => [
        'website' => 'Página Web',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'linkedin' => 'LinkedIn',
        'referral' => 'Recomendación',
        'google_ads' => 'Google Ads',
        'email' => 'Email Marketing',
        'phone' => 'Llamada Telefónica',
        'event' => 'Evento/Feria',
        'other' => 'Otro',
    ],
    
    // Permisos del módulo
    'permissions' => [
        'leads.index' => 'Ver lista de leads',
        'leads.create' => 'Crear leads',
        'leads.show' => 'Ver detalle de leads',
        'leads.edit' => 'Editar leads',
        'leads.delete' => 'Eliminar leads',
        'leads.export' => 'Exportar leads',
    ],
];