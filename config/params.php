<?php

return [
    'webpages' =>   'https://webppid.semarangkab.go.id',
    'staff-default' => 3,
    'adminEmail' => 'diskominfo.kabsmg@gmail.com',
    'adminEmailAuth'=> 'oopqcwhzkgppqcrh',
    'senderEmail' => 'noreply@semarangkab.go.id',
    'senderName' => 'PPID Kabupaten Semarang',
    'mailEnabled' => true,
    'whyalwaysme' => 'whenthesungoesdown',
    'default-secret' => 'mealwaysgrowthupside',
    'frontendToken' => 'Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c',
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
        ],
        'pusher' => [
            'app_id' => 'ppid-app-id',
            'key' => 'ppid-app-key',
            'secret' => 'ppid-app-secret',
            'cluster' => 'ap1', // sesuaikan dengan cluster kamu di dashboard pusher
            'useTLS' => true,
        ],
];
