<x-guest-layout>
    <!-- استدعاء أيقونات FontAwesome لإضافة لمسة جمالية -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ===== المتغيرات والأنماط العامة (نفس صفحة تسجيل الدخول) ===== */
        :root {
            --primary-color: #4f46e5;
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

        .login-card {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 48px 50px;
            width: 100%;
            max-width: 600px;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--border-color);
            position: relative;
        }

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

        .login-icon-wrapper i {
            font-size: 32px;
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

        .form-input, .form-textarea {
            width: 100%;
            padding: 14px 45px 14px 18px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: #fff;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .form-input:hover, .form-textarea:hover {
            border-color: #bdc3c7;
        }

        .form-input:focus, .form-textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            outline: none;
        }

        .input-icon {
            position: absolute;
            top: 20px; /* modified for textarea support */
            right: 18px;
            color: #9ca3af;
            width: 22px;
            height: 22px;
            pointer-events: none;
            transition: all 0.2s ease;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-input:focus + .input-icon, .form-textarea:focus + .input-icon {
            color: var(--primary-color);
        }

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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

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

        /* تنسيق حقل رفع الملفات */
        .file-upload-wrapper {
            position: relative;
            border: 2px dashed var(--border-color);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            background: #fafafa;
            transition: all 0.3s ease;
        }

        .file-upload-wrapper:hover {
            border-color: var(--primary-color);
            background: rgba(79, 70, 229, 0.02);
        }

        .file-upload-input {
            width: 100%;
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-upload-text {
            color: var(--text-secondary);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .file-upload-icon {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        /* تنسيق المعاينة */
        .preview-container {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background-color: rgba(79, 70, 229, 0.05);
            border: 1px solid rgba(79, 70, 229, 0.1);
            border-radius: 10px;
            margin-bottom: 15px;
        }
        
        .preview-container.d-none {
            display: none !important;
        }
        
        .preview-image {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: var(--shadow-soft);
        }

        @media (max-width: 640px) {
            .login-card {
                padding: 32px 24px;
            }
        }
    </style>

    <div class="login-container">
        <div class="login-card">
            
            <div class="login-header">
                <div class="login-icon-wrapper">
                    <i class="fas fa-user-edit"></i>
                </div>
                <h2 class="login-title">إكمال الملف الشخصي</h2>
                <p class="login-subtitle">أخبرنا المزيد عن خبراتك لنساعدك في الوصول للطلاب</p>
            </div>

            <form method="POST" action="{{ route('instructor.complete-profile.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- الصورة الشخصية (Profile Picture) -->
                <div class="input-group">
                    <label class="input-label">الصورة الشخصية</label>
                    
                    {{-- Container for image preview --}}
                    <div id="image-preview-container" class="preview-container {{ auth()->user()->profile_picture ? '' : 'd-none' }}">
                        <img id="profile-img-preview" 
                             src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : '' }}" 
                             class="preview-image">
                        
                        <div style="flex: 1; text-align: right;">
                            <h5 style="font-size: 0.95rem; font-weight: bold; color: var(--text-primary); margin-bottom: 2px;" id="preview-text">
                                {{ auth()->user()->profile_picture ? 'الصورة الحالية' : 'معاينة الصورة الجديدة' }}
                            </h5>
                            <p style="font-size: 0.8rem; color: var(--text-secondary); margin: 0;">سيتم اعتماد هذه الصورة عند الحفظ</p>
                        </div>
                    </div>

                    <div class="file-upload-wrapper">
                        <input type="file" 
                               id="file-input-profile"
                               name="profile_picture" 
                               accept="image/*" 
                               class="file-upload-input">
                        <div class="file-upload-text">
                            <i class="fas fa-camera file-upload-icon block"></i>
                            <br>
                            <span>اضغط هنا لرفع صورتك الشخصية أو قم بسحبها وإفلاتها</span>
                        </div>
                    </div>
                    @error('profile_picture') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <!-- النبذة التعريفية (Bio) -->
                <div class="input-group">
                    <label class="input-label">نبذة تعريفية</label>
                    <div class="input-container">
                        <textarea name="bio" 
                                  rows="4" 
                                  class="form-textarea" 
                                  placeholder="اكتب نبذة مختصرة عنك وعن شغفك في التدريس..."
                                  required>{{ old('bio', auth()->user()->instructor?->bio) }}</textarea>
                        <div class="input-icon"><i class="fas fa-pen-nib"></i></div>
                    </div>
                    @error('bio') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <!-- السيرة الذاتية (CV) -->
                <div class="input-group">
                    <label class="input-label">السيرة الذاتية</label>
                    
                    @if(auth()->user()->instructor?->cv)
                        <div class="preview-container" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                            <div style="width: 48px; height: 48px; min-width: 48px; background: #dcfce7; color: #15803d; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div style="flex: 1; text-align: right;">
                                <span style="font-size: 0.95rem; font-weight: bold; color: #166534; display: block;">يوجد ملف مرفق حالياً</span>
                                <a href="{{ asset('storage/' . auth()->user()->instructor->cv) }}" target="_blank" style="font-size: 0.8rem; color: #15803d; text-decoration: underline;">
                                    عرض الملف المرفق
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="file-upload-wrapper">
                        <input type="file" 
                               name="cv" 
                               accept=".pdf,image/*" 
                               class="file-upload-input" 
                               {{ auth()->user()->instructor?->cv ? '' : 'required' }}>
                        <div class="file-upload-text">
                            <i class="fas fa-cloud-upload-alt file-upload-icon block"></i>
                            <br>
                            <span>
                                @if(auth()->user()->instructor?->cv)
                                    اضغط لتغيير الملف الحالي
                                @else
                                    اضغط هنا لرفع الملف أو قم بسحبه وإفلاته
                                @endif
                            </span>
                            <br>
                            <small style="opacity: 0.7">(PDF أو صور فقط)</small>
                        </div>
                    </div>
                    @error('cv') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <!-- الشهادات (Certificates) -->
                <div class="input-group">
                    <label class="input-label">الشهادات والمهارات</label>
                    <div class="input-container">
                        <input type="text" 
                               name="certificates" 
                               value="{{ old('certificates', auth()->user()->instructor?->certificates) }}" 
                               class="form-input" 
                               placeholder="مثال: PMP, Laravel Certified, IELTS Band 8">
                        <div class="input-icon"><i class="fas fa-certificate"></i></div>
                    </div>
                    @error('certificates') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <!-- زر الحفظ -->
                <button type="submit" class="login-btn">
                    <span>حفظ البيانات والمتابعة</span>
                    <i class="fas fa-arrow-left"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('file-input-profile');
            const previewContainer = document.getElementById('image-preview-container');
            const previewImg = document.getElementById('profile-img-preview');
            const previewText = document.getElementById('preview-text');

            if(fileInput) {
                fileInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            previewImg.src = event.target.result;
                            previewContainer.classList.remove('d-none');
                            previewText.textContent = 'معاينة الصورة الجديدة';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>

</x-guest-layout>
