<?php

return [
    /*
    |--------------------------------------------------------------------------
    | General Messages Language Lines
    |--------------------------------------------------------------------------
    */

    'success' => [
        'default' => 'Successful.',
        'created' => 'Created successfully.',
        'updated' => 'Updated successfully.',
        'deleted' => 'Deleted successfully.',
        'saved' => 'Saved successfully.',
        'sent' => 'Sent successfully.',
        'verified' => 'Verified successfully.',
        'logged_in' => 'Logged in successfully.',
        'logged_out' => 'Logged out successfully.',
        'registered' => 'Registered successfully.',
        'password_reset' => 'Password reset successfully.',
    ],

    'error' => [
        'default' => 'An error occurred.',
        'not_found' => 'Resource not found.',
        'unauthorized' => 'Unauthorized.',
        'forbidden' => 'You do not have permission to perform this action.',
        'invalid_credentials' => 'Invalid credentials.',
        'token_expired' => 'Token has expired.',
        'token_invalid' => 'Token is invalid.',
        'too_many_attempts' => 'Too many attempts. Please try again later.',
        'server_error' => 'Server error. Please try again later.',
        'maintenance' => 'The system is under maintenance. Please try again later.',
    ],

    'auth' => [
        'login_required' => 'Please login to continue.',
        'unauthenticated' => 'Unauthenticated.',
        'already_logged_in' => 'You are already logged in.',
        'account_disabled' => 'Your account has been disabled.',
        'account_not_verified' => 'Your account is not verified.',
        'invalid_otp' => 'Invalid OTP code.',
        'otp_expired' => 'OTP code has expired.',
        'otp_sent' => 'OTP code has been sent to your registered email/phone.',
    ],

    'crud' => [
        'create' => 'Create new :model',
        'read' => 'View :model details',
        'update' => 'Update :model',
        'delete' => 'Delete :model',
        'list' => 'List all :model',
        'search' => 'Search :model',
        'filter' => 'Filter :model',
        'export' => 'Export :model',
        'import' => 'Import :model',
    ],

    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'processing' => 'Processing',
        'failed' => 'Failed',
    ],

    'confirmation' => [
        'delete' => 'Are you sure you want to delete this :model?',
        'logout' => 'Are you sure you want to logout?',
        'cancel' => 'Are you sure you want to cancel?',
        'submit' => 'Are you sure you want to submit?',
    ],

    'notification' => [
        'new_message' => 'You have a new message.',
        'new_order' => 'You have a new order.',
        'order_status_changed' => 'Your order status has been changed.',
        'welcome' => 'Welcome to our platform!',
    ],

    'validation_summary' => [
        'default' => 'The given data was invalid.',
        'with_errors' => ':message (and :count more :errors)',
    ],

    'models' => [
        'user' => 'User',
        'product' => 'Product',
        'category' => 'Category',
        'order' => 'Order',
        'role' => 'Role',
        'permission' => 'Permission',
        'setting' => 'Setting',
        'notification' => 'Notification',
    ],

    'actions' => [
        'save' => 'Save',
        'cancel' => 'Cancel',
        'submit' => 'Submit',
        'confirm' => 'Confirm',
        'back' => 'Back',
        'next' => 'Next',
        'previous' => 'Previous',
        'finish' => 'Finish',
        'close' => 'Close',
        'refresh' => 'Refresh',
        'download' => 'Download',
        'upload' => 'Upload',
        'print' => 'Print',
        'share' => 'Share',
    ],

    'common' => [
        'yes' => 'Yes',
        'no' => 'No',
        'all' => 'All',
        'none' => 'None',
        'select' => 'Select',
        'search' => 'Search',
        'loading' => 'Loading...',
        'please_wait' => 'Please wait...',
        'no_data' => 'No data available.',
        'showing' => 'Showing :from to :to of :total entries',
    ],
];