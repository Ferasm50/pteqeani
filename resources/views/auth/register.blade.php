<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب جديد | أكاديمية التقنية</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #3730a3;
            --secondary-color: #10b981;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --border-radius: 0.75rem;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f4ff 0%, #f8fafc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            color: var(--gray-900);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 480px;
        }

        /* بطاقة التسجيل */
        .register-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            padding: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .logo-icon {
            color: var(--primary-color);
            font-size: 2rem;
        }

        .logo span {
            background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo-subtitle {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
        }

        .description {
            color: var(--gray-500);
            font-size: 1rem;
        }

        /* نماذج الأخطاء من Laravel */
        .error-messages {
            background-color: rgba(239, 68, 68, 0.05);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .error-messages ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .error-messages li {
            color: var(--error-color);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-messages li:last-child {
            margin-bottom: 0;
        }

        .error-messages li i {
            font-size: 0.8rem;
        }

        /* نموذج التسجيل */
        .register-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.95rem;
        }

        .input-with-icon {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 3rem 0.875rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--gray-50);
            color: var(--gray-900);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background-color: white;
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }

        /* تلميح كلمة المرور */
        .password-hint {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--gray-500);
            margin-top: 0.25rem;
        }

        .password-strength {
            height: 4px;
            border-radius: 2px;
            background-color: var(--gray-200);
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .password-strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 2px;
            transition: var(--transition);
        }

        /* زر الإرسال */
        .submit-button {
            background: linear-gradient(to left, var(--primary-color), var(--primary-light));
            color: white;
            border: none;
            border-radius: 0.75rem;
            padding: 1rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .submit-button:hover {
            background: linear-gradient(to left, var(--primary-dark), var(--primary-color));
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .submit-button:active {
            transform: translateY(1px);
        }

        .submit-button:disabled {
            background: var(--gray-400);
            cursor: not-allowed;
            box-shadow: none;
        }

        /* اختيار الدور */
        .role-selection {
            display: flex;
            gap: 1rem;
            margin-top: 0.25rem;
        }

        .role-option {
            flex: 1;
        }

        .role-radio {
            display: none;
        }

        .role-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 1rem;
            border: 2px solid var(--gray-200);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            height: 100%;
        }

        .role-radio:checked + .role-label {
            border-color: var(--primary-color);
            background-color: rgba(79, 70, 229, 0.05);
        }

        .role-icon {
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
            color: var(--gray-500);
        }

        .role-radio:checked + .role-label .role-icon {
            color: var(--primary-color);
        }

        .role-name {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.25rem;
        }

        .role-description {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        /* رسالة المدرب */
        .instructor-note {
            background-color: rgba(245, 158, 11, 0.05);
            border: 1px solid rgba(245, 158, 11, 0.2);
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 0.5rem;
            display: none;
        }

        .instructor-note.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .instructor-note i {
            color: var(--warning-color);
            margin-left: 0.5rem;
        }

        .instructor-note p {
            font-size: 0.9rem;
            color: var(--gray-700);
        }

        /* روابط الصفحة */
        .form-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--gray-200);
        }

        .login-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .login-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* رسائل التحقق */
        .validation-message {
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            opacity: 0;
            transform: translateY(-5px);
            transition: var(--transition);
        }

        .validation-message.show {
            opacity: 1;
            transform: translateY(0);
        }

        .validation-message.error {
            color: var(--error-color);
        }

        .validation-message.success {
            color: var(--success-color);
        }

        /* تصميم متجاوب */
        @media (max-width: 640px) {
            .register-card {
                padding: 2rem 1.5rem;
            }

            .role-selection {
                flex-direction: column;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* تأثيرات إضافية */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.2); }
            70% { box-shadow: 0 0 0 10px rgba(79, 70, 229, 0); }
            100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="logo-section">
                <div class="logo">
                    <i class="fas fa-graduation-cap logo-icon"></i>
                    <span>أكاديمية التقنية</span>
                </div>
                <p class="logo-subtitle">منصة التعلم الذكي للتقنيات الحديثة</p>
            </div>

            <div class="header">
                <h1 class="title">إنشاء حساب جديد</h1>
                <p class="description">ابدأ رحلتك في التعلم أو التدريس معنا</p>
            </div>

            <!-- عرض أخطاء Laravel -->
            @if ($errors->any())
                <div class="error-messages">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- نموذج التسجيل مع إجراء Laravel -->
            <form 
                class="register-form" 
                method="POST" 
                action="{{ route('register') }}"
                id="registerForm"
            >
                @csrf

                <!-- الاسم الكامل - الإصلاح -->
                <div class="form-group">
                    <label class="form-label" for="full_name">الاسم الكامل</label>
                    <div class="input-with-icon">
                        <input 
                            type="text" 
                            id="full_name" 
                            name="full_name" 
                            class="form-input" 
                            placeholder="أدخل اسمك الكامل"
                            value="{{ old('full_name') }}"
                            required
                            autofocus
                            autocomplete="name"
                        >
                        <i class="fas fa-user input-icon"></i>
                    </div>
                    <div class="validation-message" id="full_nameValidation"></div>
                </div>

                <!-- البريد الإلكتروني -->
                <div class="form-group">
                    <label class="form-label" for="email">البريد الإلكتروني</label>
                    <div class="input-with-icon">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            placeholder="example@email.com"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                    <div class="validation-message" id="emailValidation"></div>
                </div>

                <!-- اختيار الدور -->
                <div class="form-group">
                    <label class="form-label">التسجيل كـ</label>
                    <div class="role-selection">
                        <!-- طالب -->
                        <div class="role-option">
                            <input 
                                type="radio" 
                                id="student" 
                                name="role" 
                                value="student" 
                                class="role-radio" 
                                {{ old('role', 'student') == 'student' ? 'checked' : '' }}
                            >
                            <label for="student" class="role-label">
                                <i class="fas fa-user-graduate role-icon"></i>
                                <span class="role-name">طالب</span>
                                <span class="role-description">الوصول للمقررات</span>
                            </label>
                        </div>

                        <!-- مدرب -->
                        <div class="role-option">
                            <input 
                                type="radio" 
                                id="instructor" 
                                name="role" 
                                value="instructor" 
                                class="role-radio"
                                {{ old('role') == 'instructor' ? 'checked' : '' }}
                            >
                            <label for="instructor" class="role-label">
                                <i class="fas fa-chalkboard-teacher role-icon"></i>
                                <span class="role-name">مدرب</span>
                                <span class="role-description">إنشاء المقررات</span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- رسالة المدرب -->
                    <div class="instructor-note" id="instructorNote">
                        <i class="fas fa-info-circle"></i>
                        <p>سيُطلب منك استكمال بيانات المدرب بعد إنشاء الحساب.</p>
                    </div>
                </div>

                <!-- كلمة المرور -->
                <div class="form-group">
                    <label class="form-label" for="password">كلمة المرور</label>
                    <div class="input-with-icon">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="أدخل كلمة مرور قوية"
                            required
                            autocomplete="new-password"
                        >
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                    <div class="password-hint">
                        <i class="fas fa-lightbulb"></i>
                        <span>استخدم 8 أحرف على الأقل مع مزيج من الحروف والأرقام والرموز</span>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-fill" id="passwordStrength"></div>
                    </div>
                    <div class="validation-message" id="passwordValidation"></div>
                </div>

                <!-- تأكيد كلمة المرور -->
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">تأكيد كلمة المرور</label>
                    <div class="input-with-icon">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            class="form-input" 
                            placeholder="أعد إدخال كلمة المرور"
                            required
                            autocomplete="new-password"
                        >
                        <i class="fas fa-lock input-icon"></i>
                    </div>
                    <div class="validation-message" id="confirmPasswordValidation"></div>
                </div>

                <!-- زر التسجيل -->
                <button type="submit" class="submit-button pulse" id="submitButton">
                    <span>إنشاء الحساب</span>
                    <i class="fas fa-arrow-left"></i>
                </button>
            </form>

            <div class="form-footer">
                <p>لديك حساب بالفعل؟ 
                    <a href="{{ route('login') }}" class="login-link">تسجيل الدخول</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // العناصر الرئيسية
            const form = document.getElementById('registerForm');
            const submitButton = document.getElementById('submitButton');
            const instructorRadio = document.getElementById('instructor');
            const studentRadio = document.getElementById('student');
            const instructorNote = document.getElementById('instructorNote');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const passwordStrength = document.getElementById('passwordStrength');
            const fullNameInput = document.getElementById('full_name');
            
            // التحقق من قيمة role القديمة
            const oldRole = "{{ old('role', 'student') }}";
            if (oldRole === 'instructor') {
                instructorNote.classList.add('show');
            }
            
            // عرض رسالة المدرب عند اختياره
            instructorRadio.addEventListener('change', function() {
                if (this.checked) {
                    instructorNote.classList.add('show');
                }
            });
            
            // إخفاء رسالة المدرب عند اختيار الطالب
            studentRadio.addEventListener('change', function() {
                if (this.checked) {
                    instructorNote.classList.remove('show');
                }
            });
            
            // التحقق من صحة الإدخال في الوقت الحقيقي
            const inputs = form.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    validateField(this);
                    updateSubmitButton();
                });
                
                input.addEventListener('blur', function() {
                    validateField(this);
                    updateSubmitButton();
                });
            });
            
            // تحقق من قوة كلمة المرور أثناء الكتابة
            passwordInput.addEventListener('input', function() {
                updatePasswordStrength(this.value);
                updateSubmitButton();
            });
            
            // التحقق من تطابق كلمتي المرور
            confirmPasswordInput.addEventListener('input', function() {
                validatePasswordMatch();
                updateSubmitButton();
            });
            
            // التحقق من النموذج قبل الإرسال
            form.addEventListener('submit', function(e) {
                // التحقق من جميع الحقول
                let isValid = true;
                inputs.forEach(input => {
                    if (!validateField(input)) {
                        isValid = false;
                    }
                });
                
                // التحقق من تطابق كلمة المرور
                if (!validatePasswordMatch()) {
                    isValid = false;
                }
                
                // منع الإرسال فقط إذا كان هناك أخطاء
                if (!isValid) {
                    e.preventDefault();
                    showValidationError('يرجى تصحيح الأخطاء قبل إرسال النموذج.');
                } else {
                    // تفعيل زر التحميل
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري إنشاء الحساب...';
                    submitButton.disabled = true;
                }
            });
            
            // دالة التحقق من الحقول
            function validateField(field) {
                const value = field.value.trim();
                const fieldId = field.id;
                const validationElement = document.getElementById(fieldId + 'Validation');
                
                // إذا لم يكن هناك عنصر تحقق، تخطي
                if (!validationElement) return true;
                
                // إعادة تعيين حالة التحقق
                validationElement.classList.remove('show', 'success', 'error');
                
                // إذا كان الحقل فارغًا
                if (!value) {
                    validationElement.textContent = 'هذا الحقل مطلوب';
                    validationElement.classList.add('show', 'error');
                    return false;
                }
                
                // التحقق بناءً على نوع الحقل
                let isValid = false;
                let message = '';
                
                switch(fieldId) {
                    case 'full_name':
                        isValid = value.length >= 3;
                        message = isValid ? 'الاسم صالح' : 'الاسم يجب أن يكون على الأقل 3 أحرف';
                        break;
                        
                    case 'email':
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        isValid = emailRegex.test(value);
                        message = isValid ? 'البريد الإلكتروني صالح' : 'البريد الإلكتروني غير صالح';
                        break;
                        
                    case 'password':
                        isValid = value.length >= 8;
                        message = isValid ? 'كلمة المرور صالحة' : 'كلمة المرور يجب أن تكون على الأقل 8 أحرف';
                        break;
                }
                
                if (isValid) {
                    validationElement.textContent = message;
                    validationElement.classList.add('show', 'success');
                } else {
                    validationElement.textContent = message;
                    validationElement.classList.add('show', 'error');
                }
                
                return isValid;
            }
            
            // دالة تحديث قوة كلمة المرور
            function updatePasswordStrength(password) {
                let strength = 0;
                
                // طول كلمة المرور
                if (password.length >= 8) strength += 20;
                if (password.length >= 12) strength += 10;
                
                // أحرف متنوعة
                if (/[a-z]/.test(password)) strength += 15;
                if (/[A-Z]/.test(password)) strength += 15;
                if (/\d/.test(password)) strength += 15;
                if (/[^A-Za-z0-9]/.test(password)) strength += 15;
                
                // تحديث عرض وقوة المؤشر
                passwordStrength.style.width = Math.min(strength, 100) + '%';
                
                // تغيير اللون بناءً على القوة
                if (strength < 40) {
                    passwordStrength.style.backgroundColor = '#ef4444';
                } else if (strength < 70) {
                    passwordStrength.style.backgroundColor = '#f59e0b';
                } else {
                    passwordStrength.style.backgroundColor = '#10b981';
                }
            }
            
            // دالة التحقق من تطابق كلمتي المرور
            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const validationElement = document.getElementById('confirmPasswordValidation');
                
                if (!validationElement) return true;
                
                validationElement.classList.remove('show', 'success', 'error');
                
                if (!confirmPassword) {
                    validationElement.textContent = 'هذا الحقل مطلوب';
                    validationElement.classList.add('show', 'error');
                    return false;
                }
                
                if (password === confirmPassword) {
                    validationElement.textContent = 'كلمتا المرور متطابقتان';
                    validationElement.classList.add('show', 'success');
                    return true;
                } else {
                    validationElement.textContent = 'كلمتا المرور غير متطابقتان';
                    validationElement.classList.add('show', 'error');
                    return false;
                }
            }
            
            // دالة تحديث حالة زر الإرسال
            function updateSubmitButton() {
                let isValid = true;
                
                // التحقق من جميع الحقول المطلوبة
                inputs.forEach(input => {
                    if (input.hasAttribute('required') && !input.value.trim()) {
                        isValid = false;
                    }
                });
                
                // التحقق من صحة البريد الإلكتروني
                const emailValue = document.getElementById('email').value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailValue && !emailRegex.test(emailValue)) {
                    isValid = false;
                }
                
                // التحقق من تطابق كلمة المرور
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                if (password && confirmPassword && password !== confirmPassword) {
                    isValid = false;
                }
                
                // تفعيل/تعطيل زر الإرسال
                submitButton.disabled = !isValid;
                if (isValid) {
                    submitButton.classList.remove('disabled');
                } else {
                    submitButton.classList.add('disabled');
                }
            }
            
            // دالة لعرض رسالة خطأ
            function showValidationError(message) {
                // يمكنك عرض رسالة الخطأ بطريقة أفضل
                alert(message);
            }
            
            // تهيئة حالة زر الإرسال عند التحميل
            updateSubmitButton();
        });
    </script>
</body>
</html>