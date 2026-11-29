<?php

/*
| Privacy policy (/privacidad). Paragraphs and list items may contain HTML and these placeholders,
| replaced in resources/views/privacy.blade.php: :email, :araguaneycode_email, :cookie_preferences.
*/

return [
    'meta_title' => 'Política de privacidad',
    'meta_description' => 'Qué datos recoge delfinbeta.tech, para qué los uso, con quién los comparto y cómo puedes pedir que los borre.',
    'eyebrow' => 'Privacidad',
    'title' => 'Política de privacidad',
    'updated' => 'Última actualización: 29 de noviembre de 2026',
    'lead' => 'Este es mi sitio personal. Recojo los datos mínimos para responderte, proteger el formulario del spam y, si me das permiso, saber qué secciones se visitan. No vendo tus datos ni los uso para publicidad.',
    'cookie_preferences' => 'cambiar tu elección de cookies',

    'sections' => [
        [
            'title' => 'Quién es responsable',
            'paragraphs' => [
                'Dayan Betancourt, desarrolladora de software con base en Maracay, Venezuela. Para cualquier pregunta sobre tus datos escríbeme a :email.',
            ],
        ],
        [
            'title' => 'Qué datos recojo',
            'items' => [
                '<strong>Formulario de contacto:</strong> tu nombre, correo, teléfono (si lo das), el motivo y tu mensaje, junto con el idioma en que viste el sitio y la página desde la que escribiste.',
                '<strong>Datos técnicos:</strong> tu dirección IP, que uso por poco tiempo para limitar envíos repetidos del formulario y que Google reCAPTCHA usa para detectar bots.',
                '<strong>Estadísticas de visitas:</strong> solo si aceptas las cookies, Google Analytics registra qué páginas ves, desde qué país y tipo de dispositivo, y las descargas de mi CV.',
            ],
        ],
        [
            'title' => 'Para qué los uso',
            'items' => [
                'Responder tu mensaje y enviarte una copia de confirmación a tu correo.',
                'Si me escribes por un proyecto, enviar tu mensaje con copia a AraguaneyCode (:araguaneycode_email), la empresa que cofundé y donde atendemos los proyectos.',
                'Proteger el formulario del spam y del abuso.',
                'Entender qué contenido resulta útil y mejorar el sitio, solo si aceptaste las cookies de estadísticas.',
            ],
        ],
        [
            'title' => 'Con quién los comparto',
            'paragraphs' => [
                'No vendo ni alquilo tus datos. Solo los comparto con:',
            ],
            'items' => [
                '<strong>AraguaneyCode</strong>, únicamente cuando el motivo de tu mensaje es un proyecto.',
                '<strong>Google</strong>, por Google Analytics (si aceptas) y Google reCAPTCHA. Puedes leer la <a href="https://policies.google.com/privacy">política de privacidad de Google</a>.',
                '<strong>Proveedores de infraestructura</strong>: el servidor donde se aloja el sitio (DigitalOcean) y el servicio que envía los correos (Mailtrap).',
                '<strong>WhatsApp (Meta)</strong>, solo si decides escribirme por WhatsApp; esa conversación se rige por la política de privacidad de WhatsApp.',
            ],
        ],
        [
            'title' => 'Cookies',
            'paragraphs' => [
                'Uso cookies necesarias para que el sitio funcione y, solo con tu permiso, cookies de estadísticas. Puedes :cookie_preferences en cualquier momento, también desde el enlace «Cookies» al pie de cada página.',
            ],
            'items' => [
                '<strong>delfinbeta-session</strong> y <strong>XSRF-TOKEN</strong> (necesarias): mantienen tu idioma y protegen el formulario. Duran 2 horas.',
                '<strong>cookie_consent</strong> (necesaria): guarda si aceptaste o rechazaste las estadísticas. Dura 6 meses.',
                '<strong>_ga</strong> y <strong>_ga_*</strong> (estadísticas, opcionales): las crea Google Analytics solo si aceptas. Duran hasta 2 años y se borran si cambias a «Rechazar».',
                '<strong>reCAPTCHA</strong> (necesaria): Google puede crear sus propias cookies cuando usas el formulario de contacto, para distinguir personas de bots.',
            ],
        ],
        [
            'title' => 'Cuánto tiempo los guardo',
            'paragraphs' => [
                'Guardo los mensajes del formulario mientras los necesito para darte seguimiento y los borro cuando me lo pidas. Google Analytics conserva los datos detallados de eventos durante 2 meses y los datos asociados a usuarios durante 14 meses; los informes agregados no te identifican.',
            ],
        ],
        [
            'title' => 'Transferencias internacionales',
            'paragraphs' => [
                'Google y los proveedores de infraestructura pueden procesar tus datos en servidores fuera de tu país, principalmente en Estados Unidos, con sus propias garantías de protección.',
            ],
        ],
        [
            'title' => 'Tus derechos',
            'paragraphs' => [
                'Puedes pedirme acceder a tus datos, corregirlos, borrarlos u oponerte a que los use, y retirar tu consentimiento de cookies cuando quieras. Escríbeme a :email y te respondo en menos de 30 días. Si vives en la Unión Europea, también puedes reclamar ante la autoridad de protección de datos de tu país.',
            ],
        ],
        [
            'title' => 'Cambios en esta política',
            'paragraphs' => [
                'Si cambio cómo uso tus datos, actualizaré esta página y su fecha de actualización.',
            ],
        ],
    ],
];
