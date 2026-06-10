<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'تسجيل الدخول')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap"
          rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .swal2-popup {
            font-family: 'Tajawal', sans-serif !important;
        }
    </style>
</head>

<body>

    {{-- المحتوى فقط بدون شعار ولا إطار --}}
    {{ $slot }}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'عملية ناجحة',
                    text: "{{ session('success') }}",
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#4f46e5'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: "{{ session('error') }}",
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#ef4444'
                });
            @endif

            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'تنبيه',
                    text: "{{ session('warning') }}",
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#f59e0b'
                });
            @endif
            
             @if($errors->any())
                 // تجميع الأخطاء لعرضها بشكل جميل
                 let htmlErrors = '<ul style="text-align: right; list-style: none; padding: 0;">';
                 @foreach ($errors->all() as $error)
                     htmlErrors += '<li style="margin-bottom: 5px;">⚠️ {{ $error }}</li>';
                 @endforeach
                 htmlErrors += '</ul>';

                 Swal.fire({
                    icon: 'error',
                    title: 'يوجد أخطاء في البيانات',
                    html: htmlErrors,
                    confirmButtonText: 'سأقوم بتصحيحها',
                    confirmButtonColor: '#ef4444'
                });
            @endif
        });
    </script>
</body>
</html>
