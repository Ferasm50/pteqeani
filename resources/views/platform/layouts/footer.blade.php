<footer class="footer-premium py-5 mt-5">
    <div class="container py-4">
        <div class="row g-5">
            {{-- Column 1: About Brand --}}
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="logo-wrapper-sm shadow-sm">
                            <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" class="img-fluid">
                        </div>
                        <h3 class="fw-black text-white mb-0">تقني</h3>
                    </div>
                    <p class="text-white opacity-75 lh-lg pe-lg-4">
                        نحن ملتزمون بتوفير أفضل تجربة تعلم تقنية في الوطن العربي. تعلم، طور، وارتقِ بمستقبلك المهني مع نخبة الخبراء.
                    </p>
                </div>
                <div class="social-links d-flex gap-3">
                    <a href="#" class="social-icon" title="فيسبوك"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon" title="تويتر"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon" title="يوتيوب"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="social-icon" title="لينكد إن"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            {{-- Column 2: Popular Categories --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold text-white mb-4 footer-title">التصنيفات</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('courses.index', ['category' => 1]) }}">هندسة البرمجيات</a></li>
                    <li><a href="{{ route('courses.index', ['category' => 2]) }}">أمن المعلومات</a></li>
                    <li><a href="{{ route('courses.index', ['category' => 3]) }}">الذكاء الاصطناعي</a></li>
                    <li><a href="{{ route('courses.index', ['category' => 4]) }}">تصميم الواجهات</a></li>
                    <li><a href="{{ route('categories.index') }}" class="text-primary fw-bold">عرض الكل</a></li>
                </ul>
            </div>

            {{-- Column 3: Quick Links --}}
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold text-white mb-4 footer-title">روابط سريعة</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ url('/') }}">الرئيسية</a></li>
                    <li><a href="{{ route('courses.index') }}">تصفح الكورسات</a></li>
                    @guest
                        <li><a href="{{ route('register') }}">إنشاء حساب</a></li>
                        <li><a href="{{ route('login') }}">تسجيل الدخول</a></li>
                    @else
                        <li><a href="{{ route('student.courses.index') }}">دوراتي التعليمية</a></li>
                    @endguest
                    <li><a href="#">الأسئلة الشائعة</a></li>
                </ul>
            </div>

            {{-- Column 4: Newsletter/Support --}}
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold text-white mb-4 footer-title">تواصل معنا</h5>
                <p class="text-white opacity-75 small mb-4">اشترك في القائمة البريدية لتصلك أحدث الكورسات والخصومات.</p>
                <form action="#" class="newsletter-form mb-4">
                    <div class="input-group">
                        <input type="email" class="form-control rounded-pill-start border-0 px-4" placeholder="بريدك الإلكتروني">
                        <button class="btn btn-premium rounded-pill-end px-4" type="button">اشترك</button>
                    </div>
                </form>
                <div class="d-flex align-items-center gap-3 text-white opacity-75">
                    <div class="icon-circle shadow-sm"><i class="bi bi-envelope"></i></div>
                    <span class="small fw-bold">support@teqeani.com</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom mt-5 pt-4 border-top border-white border-opacity-10">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-end mb-3 mb-md-0">
                    <p class="text-white opacity-50 small mb-0">© {{ date('Y') }} منصة تقني التعليمية. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <ul class="list-inline mb-0 footer-legal-links">
                        <li class="list-inline-item mx-2"><a href="#" class="small text-white opacity-50">سياسة الخصوصية</a></li>
                        <li class="list-inline-item mx-2"><a href="#" class="small text-white opacity-50">شروط الاستخدام</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Footer Premium Styles */
.footer-premium {
    background: #0f172a;
    position: relative;
    overflow: hidden;
}

.logo-wrapper-sm {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: white;
    padding: 2px;
}

.footer-title {
    position: relative;
    padding-bottom: 12px;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 30px;
    height: 2px;
    background: var(--accent);
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.95rem;
}

.footer-links a:hover {
    color: var(--accent);
    padding-right: 8px;
}

.social-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.social-icon:hover {
    background: var(--accent);
    color: white;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
}

.newsletter-form .form-control {
    background: rgba(255, 255, 255, 0.05);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.1);
    height: 50px;
}

.newsletter-form .form-control::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

.icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(37, 99, 235, 0.1);
    color: var(--accent);
    display: flex;
    align-items: center;
    justify-content: center;
}

.rounded-pill-start {
    border-top-right-radius: 50px !important;
    border-bottom-right-radius: 50px !important;
}

.rounded-pill-end {
    border-top-left-radius: 50px !important;
    border-bottom-left-radius: 50px !important;
}

.footer-legal-links a:hover {
    color: white !important;
    opacity: 1 !important;
}
</style>

