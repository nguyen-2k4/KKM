<?php

return [

    // #region Cấu hình Dịch vụ Thư điện tử & Thông báo Bên thứ ba
    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    // #endregion

    // #region Cấu hình Bảo mật KKM Blog Microservice API (Next.js & MongoDB)
    'blog_api' => [
        'url' => env('BLOG_API_URL', 'http://127.0.0.1:3000/api'),
        'key' => env('BLOG_API_KEY'),
        'timeout' => 4,
    ],
    // #endregion

    // #region Cấu hình Cổng Thanh toán & Xác thực Webhook SePay
    'sepay' => [
        'token' => env('SEPAY_API_TOKEN'),
    ],
    // #endregion

];
