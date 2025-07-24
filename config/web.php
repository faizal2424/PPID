<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'PPID Kabupaten Semarang',
    'name' => 'PPID Kabupaten Semarang',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', function () {
        \app\components\EventRegistry::register();
    }],
    'language' => 'id',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@organisasiPerangkatDaerah' => '/opd', // Alias for the OpdController
    ],
    'modules' => [
        'redactor' => [
            'class' => 'yii\redactor\RedactorModule',
            'uploadDir' => '@webroot/uploads/redactor',
            'uploadUrl' => '@web/uploads/redactor',
            'imageAllowExtensions' => ['jpg', 'png', 'gif', 'jpeg'],
        ],
        'gridview' =>  [
                'class' => '\kartik\grid\Module'
                // enter optional module parameters below - only if you need to  
                // use your own export download action or custom translation 
                // message source
                // 'downloadAction' => 'gridview/export/download',
                // 'i18n' => []
        ],
        'user' => [
            'class' => Da\User\Module::class,
            'viewPath' => '@app/views/user',
            'controllerMap' => [
                'security' => 'app\controllers\LoginController',
            ],
            'classMap' => [
                'Profile' => 'app\models\Profile',
                'User' => app\models\User::class,
                'LoginForm' => app\models\form\LoginFormCustom::class,
            ],
            // ...other configs from here: [Configuration Options](installation/configuration-options.md), e.g.
            'administrators' => ['admin'], // this is required for accessing administrative actions
            // 'generatePasswords' => true,
            'switchIdentitySessionKey' => 'admin123',
        ],
        'api' => [
            'class' => 'app\modules\api\Module',
        ],
    ],
        
    'components' => [
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'locale' => 'id-ID',
            'dateFormat' => 'php:d M Y',
        ],
        'assetManager' => [
            'bundles' => [
                'kartik\form\ActiveFormAsset' => [
                    'bsDependencyEnabled' => false // do not load bootstrap assets for a specific asset bundle
                ],
            ],
        ],
        'visitorTracker' => [
            'class' => 'app\components\VisitorTracker',
            'intervalSeconds' => 600, // bisa diubah jadi 3600 (1 jam) atau 86400 (1 hari)
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@Da/User/resources/views' => '@app/views/user'
                ]
            ]
        ],
        // 'view' => [
        //     'theme' => [
        //         'pathMap' => [
        //             // '@app/views' => '@vendor/hail812/yii2-adminlte3/src/views'
        //             '@app/views' => '@app/views'
        //         ],
        //     ],
        // ],
        'request' => [
		'secureProtocolHeaders' => [
		    'X-Forwarded-Proto' => ['https'],
       		 ],
		'hostInfo' => 'https://backppid.semarangkab.cloud',
	//	'baseUrl' => '/ppidbackend',
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'UGCGepDaffz-Fa2mpkbfNIvkoeW3hBwt',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
  
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'authManager' => [
            'class' => yii\rbac\DbManager::class,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        // 'mailer' => [
        //     'class' => \yii\symfonymailer\Mailer::class,
        //     'viewPath' => '@app/mail',
        //     // send all mails to a file by default.
        //     'useFileTransport' => true,
        // ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@app/mail',
            'useFileTransport' => false, // false agar email benar-benar dikirim
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.gmail.com',
                'username' => 'diskominfo.kabsmg@gmail.com',         // Ganti dengan email Gmail Anda
                'password' => 'oopqcwhzkgppqcrh',            // Gunakan App Password (bukan password biasa)
                'port' => 587,
                'encryption' => 'tls',
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning', 'info'],
                    // 'logFile' => '@runtime/logs/error.log',
                    'categories' => ['yii\swiftmailer\Mailer'], // untuk mail
                    'logFile' => '@runtime/logs/mailer.log',
                ],
            ],
        ],
        'db' => $db,
        
        'urlManager' => [
	     'baseUrl' => '',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                    'organisasi-perangkat-daerah' => 'opd/index', // Custom rule for the URL
                    // Dynamic rule for all dip-dop actions
                    'daftar-informasi-publik-opd' => 'dip-opd/index', // Maps to index action
                    'daftar-informasi-publik-opd/<action:\w+>' => 'dip-opd/<action>', // Maps to any action
                    'daftar-informasi-publik-opd/<action:\w+>/<uuid:\w+>' => 'dip-opd/<action>', // Maps actions with UUID
                    // Dynamic rule for all dip-instansi actions
                    'daftar-informasi-publik-instansi' => 'dip-instansi/index', // Maps to index action
                    'daftar-informasi-publik-instansi/<action:\w+>' => 'dip-instansi/<action>', // Maps to any action
                    'daftar-informasi-publik-instansi/<action:\w+>/<uuid:\w+>' => 'dip-instansi/<action>', // Maps actions with UUID
                    // Dynamic rule for all dip-instansi actions
                    'dokumen-informasi-publik' => 'dokumen-ip/index', // Maps to index action
                    'dokumen-informasi-publik/<action:\w+>' => 'dokumen-ip/<action>', // Maps to any action
                    'dokumen-informasi-publik/<action:\w+>/<uuid:\w+>' => 'dokumen-ip/<action>', // Maps actions with UUID
                    // Routing universal untuk download
                    // Dynamic rule for all permohonan-informasi actions
                    'permohonan-informasi' => 'permohonan-informasi/index', // Maps to index action
                    'permohonan-informasi/<action:\w+>' => 'permohonan-informasi/<action>', // Maps to any action
                    'permohonan-informasi/<action:\w+>/<uuid:\w+>' => 'permohonan-informasi/<action>', // Maps actions with UUID
                    'download/<controller>/<uuid>' => '<controller>/download',

                    // Dynamic rule for all berita actions
                    'berita' => 'berita/index', // Maps to index action
                    'berita/<action:\w+>' => 'berita/<action>', // Maps to any action
                    'berita/<action:\w+>/<uuid:\w+>' => 'berita/<action>', // Maps actions with UUID

                    // Routing universal untuk view, pakai slug atau UUID
                    'view/<controller>/<uuid>' => '<controller>/view',
                    // Routing universal untuk delete, pakai slug atau UUID
                    'update/<controller>/<uuid>' => '<controller>/update',
                    // Routing universal untuk delete, pakai slug atau UUID
                    'delete/<controller>/<uuid>' => '<controller>/update',
                    // handle api
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/opd'], // Sesuaikan dengan struktur tanpa "v1" di URL
                        'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:\\w+>',
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/daftar-informasi-publik-instansi'],
                        'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:\\w+>',
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/daftar-informasi-publik-opd'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/dokumen-informasi-publik'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    // Aliaskan controller v1 ke /api/berita
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/berita'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],

                    // Aliaskan controller v1 ke /api/slider
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/slider'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    // Aliaskan controller v1 ke /api/laporan-ppid
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/laporan-ppid'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    // Aliaskan controller v1 ke /api/laporan-ppid
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/informasi-publik'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],

                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/aplikasi-opd'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],

                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/search-webpages'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],

                     [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/visitor-stats'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/webpages-statsistik'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/webpages-permohonan-informasi'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/agenda-kegiatan'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                    [
                        'class' => 'yii\rest\UrlRule',
                        'controller' => ['api/notification'],
                        'pluralize' => false,
                        // 'prefix' => 'api',
                        'tokens' => [
                            '{id}' => '<id:[a-f0-9\-]+>', // UUID pattern
                        ],
                    ],
                ],
        ],  

        'i18n' => [
            'translations' => [
                'usuario*' => [
                    'class' => yii\i18n\PhpMessageSource::class,
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'usuario' => 'usuario.php',
                    ],
                ],
                '*' => [
                    'class' => yii\i18n\PhpMessageSource::class,
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en-US',
                    'fileMap' => [
                        'app' => 'app.php',
                        'yii' => 'yii.php',
                    ],
                ],
                
            ],
        ],
        
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        // 'allowedIPs' => ['*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'generators' => [ // here
            'crud' => [ // generator name
                'class' => 'yii\gii\generators\crud\Generator', // generator class
                'templates' => [ // setting for our templates
                    'yii2-adminlte3' => '@vendor/hail812/yii2-adminlte3/src/gii/generators/crud/default' // template name => path to template
                ]
            ]
        ],
        // uncomment the following to add your IP if you are not connecting from localhost.
        'allowedIPs' => ['*
        '],
    ];
}

return $config;
