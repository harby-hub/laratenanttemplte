<?php

return [
    /*
    |--------------------------------------------------------------------------
    | General Messages Language Lines
    |--------------------------------------------------------------------------
    */

    'success' => [
        'default' => 'تمت العملية بنجاح.',
        'created' => 'تم الإنشاء بنجاح.',
        'updated' => 'تم التحديث بنجاح.',
        'deleted' => 'تم الحذف بنجاح.',
        'saved' => 'تم الحفظ بنجاح.',
        'sent' => 'تم الإرسال بنجاح.',
        'verified' => 'تم التحقق بنجاح.',
        'logged_in' => 'تم تسجيل الدخول بنجاح.',
        'logged_out' => 'تم تسجيل الخروج بنجاح.',
        'registered' => 'تم التسجيل بنجاح.',
        'password_reset' => 'تم إعادة تعيين كلمة المرور بنجاح.',
    ],

    'error' => [
        'default' => 'حدث خطأ.',
        'not_found' => 'المورد غير موجود.',
        'unauthorized' => 'غير مصرح.',
        'forbidden' => 'ليس لديك الصلاحية للقيام بهذا الإجراء.',
        'invalid_credentials' => 'بيانات الدخول غير صحيحة.',
        'token_expired' => 'انتهت صلاحية الرمز.',
        'token_invalid' => 'الرمز غير صالح.',
        'too_many_attempts' => 'محاولات كثيرة جداً. الرجاء المحاولة لاحقاً.',
        'server_error' => 'خطأ في الخادم. الرجاء المحاولة لاحقاً.',
        'maintenance' => 'النظام تحت الصيانة. الرجاء المحاولة لاحقاً.',
    ],

    'auth' => [
        'login_required' => 'الرجاء تسجيل الدخول للمتابعة.',
        'unauthenticated' => 'غير مصادق عليه.',
        'already_logged_in' => 'أنت مسجل الدخول بالفعل.',
        'account_disabled' => 'تم تعطيل حسابك.',
        'account_not_verified' => 'حسابك غير مفعّل.',
        'invalid_otp' => 'رمز التحقق غير صحيح.',
        'otp_expired' => 'انتهت صلاحية رمز التحقق.',
        'otp_sent' => 'تم إرسال رمز التحقق إلى بريدك الإلكتروني/هاتفك المسجل.',
    ],

    'crud' => [
        'create' => 'إنشاء :model جديد',
        'read' => 'عرض تفاصيل :model',
        'update' => 'تحديث :model',
        'delete' => 'حذف :model',
        'list' => 'عرض جميع :model',
        'search' => 'البحث عن :model',
        'filter' => 'تصفية :model',
        'export' => 'تصدير :model',
        'import' => 'استيراد :model',
    ],

    'status' => [
        'active' => 'نشط',
        'inactive' => 'غير نشط',
        'pending' => 'قيد الانتظار',
        'approved' => 'موافق عليه',
        'rejected' => 'مرفوض',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغى',
        'processing' => 'قيد المعالجة',
        'failed' => 'فشل',
    ],

    'confirmation' => [
        'delete' => 'هل أنت متأكد من حذف هذا :model؟',
        'logout' => 'هل أنت متأكد من تسجيل الخروج؟',
        'cancel' => 'هل أنت متأكد من الإلغاء؟',
        'submit' => 'هل أنت متأكد من الإرسال؟',
    ],

    'notification' => [
        'new_message' => 'لديك رسالة جديدة.',
        'new_order' => 'لديك طلب جديد.',
        'order_status_changed' => 'تم تغيير حالة طلبك.',
        'welcome' => 'مرحباً بك في منصتنا!',
    ],

    'validation_summary' => [
        'default' => 'البيانات المدخلة غير صالحة.',
        'with_errors' => ':message (و :count :errors إضافية)',
    ],

    'models' => [
        'user' => 'المستخدم',
        'product' => 'المنتج',
        'category' => 'الفئة',
        'order' => 'الطلب',
        'role' => 'الدور',
        'permission' => 'الصلاحية',
        'setting' => 'الإعداد',
        'notification' => 'الإشعار',
    ],

    'actions' => [
        'save' => 'حفظ',
        'cancel' => 'إلغاء',
        'submit' => 'إرسال',
        'confirm' => 'تأكيد',
        'back' => 'رجوع',
        'next' => 'التالي',
        'previous' => 'السابق',
        'finish' => 'إنهاء',
        'close' => 'إغلاق',
        'refresh' => 'تحديث',
        'download' => 'تحميل',
        'upload' => 'رفع',
        'print' => 'طباعة',
        'share' => 'مشاركة',
    ],

    'common' => [
        'yes' => 'نعم',
        'no' => 'لا',
        'all' => 'الكل',
        'none' => 'لا شيء',
        'select' => 'اختر',
        'search' => 'بحث',
        'loading' => 'جاري التحميل...',
        'please_wait' => 'الرجاء الانتظار...',
        'no_data' => 'لا توجد بيانات متاحة.',
        'showing' => 'عرض :from إلى :to من :total مدخل',
    ],
];