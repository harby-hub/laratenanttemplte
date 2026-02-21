<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Email Language Lines
    |--------------------------------------------------------------------------
    */

    'greeting' => 'Hello :name',
    'greeting_generic' => 'Hello',
    'regards' => 'Regards',
    'footer' => '© :year :company. All rights reserved.',

    'welcome' => [
        'subject' => 'Welcome to :app',
        'title' => 'Welcome to Our Platform!',
        'message' => 'Thank you for registering with us. We are excited to have you on board.',
        'action' => 'Get Started',
    ],

    'otp' => [
        'subject' => 'Your OTP Code',
        'title' => 'One-Time Password',
        'message' => 'Your OTP code is: :code',
        'validity' => 'This code is valid for :minutes minutes.',
        'warning' => 'Please do not share this code with anyone.',
        'ignore' => 'If you did not request this code, please ignore this email.',
    ],

    'password_reset' => [
        'subject' => 'Reset Password Notification',
        'title' => 'Password Reset Request',
        'message' => 'You are receiving this email because we received a password reset request for your account.',
        'action' => 'Reset Password',
        'expire' => 'This password reset link will expire in :count minutes.',
        'ignore' => 'If you did not request a password reset, no further action is required.',
    ],

    'password_changed' => [
        'subject' => 'Password Changed Successfully',
        'title' => 'Password Updated',
        'message' => 'Your password has been changed successfully.',
        'warning' => 'If you did not make this change, please contact our support team immediately.',
    ],

    'account_verified' => [
        'subject' => 'Account Verified',
        'title' => 'Account Verification Complete',
        'message' => 'Your account has been successfully verified. You can now access all features.',
        'action' => 'Go to Dashboard',
    ],

    'order' => [
        'confirmation' => [
            'subject' => 'Order Confirmation #:order_id',
            'title' => 'Order Confirmed',
            'message' => 'Thank you for your order. We have received your order and it is being processed.',
            'order_number' => 'Order Number: :number',
            'total' => 'Total Amount: :amount',
            'action' => 'View Order',
        ],
        'shipped' => [
            'subject' => 'Your Order Has Been Shipped',
            'title' => 'Order Shipped',
            'message' => 'Good news! Your order #:order_id has been shipped.',
            'tracking' => 'Tracking Number: :tracking',
            'action' => 'Track Order',
        ],
        'delivered' => [
            'subject' => 'Your Order Has Been Delivered',
            'title' => 'Order Delivered',
            'message' => 'Your order #:order_id has been delivered successfully.',
            'feedback' => 'We would love to hear your feedback.',
            'action' => 'Rate Your Experience',
        ],
        'cancelled' => [
            'subject' => 'Order Cancelled',
            'title' => 'Order Cancellation',
            'message' => 'Your order #:order_id has been cancelled.',
            'refund' => 'If you have made a payment, it will be refunded within 5-7 business days.',
        ],
    ],

    'notification' => [
        'subject' => 'New Notification',
        'title' => 'You Have a New Notification',
        'action' => 'View Details',
    ],

    'alert' => [
        'subject' => 'Important Alert',
        'title' => 'Action Required',
        'action' => 'Take Action',
    ],

    'buttons' => [
        'view' => 'View',
        'confirm' => 'Confirm',
        'download' => 'Download',
        'login' => 'Login',
        'register' => 'Register',
        'reset_password' => 'Reset Password',
        'verify' => 'Verify',
    ],

    'trouble_clicking' => 'If you\'re having trouble clicking the ":action" button, copy and paste the URL below into your web browser:',
];