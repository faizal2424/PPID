<?php

return [
    'webpages' =>   'https://webppid.semarangkab.go.id',
    'supabaseUrl' => 'https://kwukpwsrauiuqxtzeyox.supabase.co',
    'supabaseAnonKey' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imt3dWtwd3NyYXVpdXF4dHpleW94Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NTMwNjIwNTksImV4cCI6MjA2ODYzODA1OX0.fb5-fQGzBpkruU83mbtnkrLjum9RCXZeAZiUnwTz8-A',
    'supabaseServiceKey' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imt3dWtwd3NyYXVpdXF4dHpleW94Iiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc1MzA2MjA1OSwiZXhwIjoyMDY4NjM4MDU5fQ.EpWqkeWoSQhvK78x5Gsn5OC3aSuvXwtwZz4SqKW1G68',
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
