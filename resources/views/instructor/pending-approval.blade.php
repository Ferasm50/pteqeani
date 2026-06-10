<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بانتظار موافقة الإدارة</title>
    <!-- تضمين Bootstrap للستايل الأساسي -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="container py-5 text-center">
        <div class="card border-0 shadow-sm rounded-4 p-5 mx-auto" style="max-width: 600px;">
            <div class="mb-4">
                <div class="d-inline-flex bg-warning bg-opacity-10 text-warning rounded-circle p-4 mb-3">
                    <i class="fas fa-hourglass-half fa-4x"></i>
                </div>
            </div>
            
            <h3 class="fw-bold mb-3 text-dark">حسابك قيد المراجعة</h3>
            
            <p class="text-muted mb-4 fs-5">
                لقد استلمنا بياناتك بنجاح! سيتم مراجعة طلبك من قبل فريق الإدارة وتفعيل حسابك في أقرب وقت ممكن.
            </p>

            <div class="alert alert-info rounded-3 text-start small mb-4">
                <i class="fas fa-info-circle me-2"></i> سنقوم بإرسال تنبيه لك بمجرد أن يتم تفعيل حسابك ويمكنك حينها الدخول ومباشرة عملك.
            </div>

            <!-- زر تسجيل الخروج -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger rounded-pill px-5 py-2 fw-bold">
                    <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </div>

</body>
</html>
