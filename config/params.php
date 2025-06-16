<?php

return [
    'adminEmail' => 'adminppid@semarangkab.go.id',
    'senderEmail' => 'noreply@semarangkab.go.id',
    'senderName' => 'Admin PPID Kab. Semarang',
    'sliderApiSecret' => 'whenthesungoesdown',
    'frontendToken' => 'tokenFrontendisMyWay',
    'bsVersion' => '4.x',
    // 'bsDependencyEnabled' => false,
    'hail812/yii2-adminlte3' => [
        'pluginMap' => [
            'sweetalert2' => [
                'css' => 'sweetalert2-theme-bootstrap-4/bootstrap-4.min.css',
                'js' => 'sweetalert2/sweetalert2.min.js'
            ],
            'toastr' => [
                'css' => ['toastr/toastr.min.css'],
                'js' => ['toastr/toastr.min.js']
            ],
        ]
    ]
];
