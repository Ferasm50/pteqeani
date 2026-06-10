<x-guest-layout>

    <style>
        /* ===== المتغيرات والأنماط العامة ===== */
        :root {
            --primary-color: #4f46e5; /* Indigo */
            --primary-hover: #4338ca;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --bg-body: #f3f4f6;
            --bg-card: #ffffff;
            --border-color: #e5e7eb;
            --shadow-soft: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        /* ===== الحاوية الرئيسية ===== */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: var(--bg-body);
            background-image: radial-gradient(rgba(79, 70, 229, 0.05) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        
        /* ===== بطاقة تسجيل الدخول (تم التعديل هنا) ===== */
        .login-card {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 48px 50px; /* زيادة بسيطة في الحواف الداخلية الجانبية */
            width: 100%;
            
            /* --- هنا تم التغيير --- */
            max-width: 600px; /* تم زيادة العرض من 450px إلى 600px */
            /* ------------------- */
            
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--border-color);
            position: relative;
        }
        
        /* شريط علوي ملون بسيط */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-color);
            border-radius: 20px 20px 0 0;
        }
        
        /* ===== الرأس والعنوان ===== */
        .login-header {
            text-align: center;
            margin-bottom: 45px;
        }
        
        .login-icon-wrapper {
            width: 64px;
            height: 64px;
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary-color);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .login-icon-wrapper svg {
            width: 32px;
            height: 32px;
        }
        
        .login-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }
        
        .login-subtitle {
            text-align: center;
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.5;
        }
        
        /* ===== نماذج الإدخال ===== */
        .input-group {
            margin-bottom: 24px;
        }
        
        .input-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .input-container {
            position: relative;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 45px 14px 18px; /* زيادة بسيطة في الـ padding */
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: #fff;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.2s ease;
        }
        
        .form-input:hover {
            border-color: #bdc3c7;
        }
        
        .form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            outline: none;
        }
        
        .input-icon {
            position: absolute;
            top: 50%;
            right: 18px;
            transform: translateY(-50%);
            color: #9ca3af;
            width: 22px;
            height: 22px;
            pointer-events: none;
            transition: all 0.2s ease;
        }
        
        .form-input:focus + .input-icon {
            color: var(--primary-color);
        }
        
        /* ===== زر تسجيل الدخول ===== */
        .login-btn {
            width: 100%;
            padding: 16px;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            background: var(--primary-color);
            color: white;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-top: 15px;
        }
        
        .login-btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        /* ===== خيارات إضافية ===== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 24px 0;
            font-size: 0.95rem;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .custom-checkbox {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 2px solid var(--border-color);
            margin-left: 10px;
            position: relative;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .checkbox-container input:checked + .custom-checkbox {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .checkbox-container input:checked + .custom-checkbox::after {
            content: '✓';
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        
        .checkbox-container input { display: none; }
        
        .checkbox-label {
            color: var(--text-secondary);
            font-weight: 500;
        }
        
        /* ===== الروابط ===== */
        .helper-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .helper-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
        
        /* ===== رسائل الخطأ ===== */
        .error-msg {
            color: #dc2626;
            font-size: 0.9rem;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }
        .error-msg::before { content: '•'; }

        /* ===== حالة الجلسة ===== */
        .session-status {
            background-color: #ecfdf5;
            border: 1px solid #d1fae5;
            color: #065f46;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.95rem;
            text-align: center;
        }
        
        /* ===== قسم التسجيل ===== */
        .register-section {
            text-align: center;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 1rem;
        }
        
        .register-link-highlight {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        
        .register-link-highlight:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        
        /* ===== التجاوب ===== */
        @media (max-width: 640px) {
            .login-card {
                padding: 32px 24px;
            }
            .form-options {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
        }
    </style>

    <div class="login-container">
        <div class="login-card">

            <div class="login-header">
                <div class="login-icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                
                <h2 class="login-title">تسجيل الدخول</h2>
                <p class="login-subtitle">مرحباً بعودتك! يرجى إدخال بياناتك للمتابعة</p>
            </div>

            <x-auth-session-status class="session-status" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <label class="input-label">البريد الإلكتروني</label>
                    <div class="input-container">
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus
                               autocomplete="email"
                               class="form-input" 
                               placeholder="مثال: name@company.com">
                        
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="error-msg" />
                </div>

                <div class="input-group">
                    <label class="input-label">كلمة المرور</label>
                    <div class="input-container">
                        <input type="password" 
                               name="password" 
                               required
                               autocomplete="current-password"
                               class="form-input" 
                               placeholder="••••••••">
                        
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="error-msg" />
                </div>

                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember">
                        <span class="custom-checkbox"></span>
                        <span class="checkbox-label">تذكرني</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="helper-link">
                            نسيت كلمة المرور؟
                        </a>
                    @endif
                </div>

                <button type="submit" class="login-btn">
                    تسجيل الدخول 
                </button>

                <div class="register-section">
                    ليس لديك حساب؟ 
                    <a href="{{ route('register') }}" class="register-link-highlight">
                        إنشاء حساب جديد
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-guest-layout>
