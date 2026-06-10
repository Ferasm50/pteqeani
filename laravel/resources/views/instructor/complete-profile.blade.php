<x-guest-layout>
    <!-- استدعاء أيقونات FontAwesome لإضافة لمسة جمالية -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .profile-setup-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 700px;
            margin: 40px auto;
            position: relative;
            overflow: hidden;
        }

        /* شريط علوي جمالي */
        .card-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #4f46e5, #ec4899);
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 10px;
            text-align: center;
        }

        .form-subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 35px;
            font-size: 0.95rem;
        }

        /* تنسيق الحقول */
        .input-group-custom {
            margin-bottom: 25px;
        }

        .label-custom {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        .input-custom, .textarea-custom {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            background-color: #f9fafb;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .input-custom:focus, .textarea-custom:focus {
            background-color: #fff;
            border-color: #4f46e5;
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* تنسيق حقل رفع الملفات ليبدو احترافياً */
        .file-upload-wrapper {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .file-upload-wrapper:hover {
            border-color: #4f46e5;
            background: #eef2ff;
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
            color: #6b7280;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .file-upload-icon {
            font-size: 2rem;
            color: #4f46e5;
            margin-bottom: 10px;
        }

        /* زر الحفظ */
        .btn-submit {
            background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
            color: white;
            padding: 14px 25px;
            border-radius: 12px;
            width: 100%;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }
    </style>

    <div class="profile-setup-card">
        <div class="card-accent"></div>

        <!-- العنوان -->
        <h2 class="form-title">إكمال الملف الشخصي</h2>
        <p class="form-subtitle">أخبرنا المزيد عن خبراتك لنساعدك في الوصول للطلاب</p>

        <form method="POST" 
              action="{{ route('instructor.complete-profile.store') }}" 
              enctype="multipart/form-data">
            @csrf

            <!-- النبذة التعريفية (Bio) -->
            <div class="input-group-custom">
                <label class="label-custom"><i class="fas fa-pen-nib ms-2 text-indigo-500"></i> نبذة تعريفية</label>
                <textarea name="bio" 
                          rows="4" 
                          class="textarea-custom" 
                          placeholder="اكتب نبذة مختصرة عنك وعن شغفك في التدريس..."
                          required>{{ old('bio') }}</textarea>
                @error('bio') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- السيرة الذاتية (CV) -->
            <div class="input-group-custom">
                <label class="label-custom"><i class="fas fa-file-pdf ms-2 text-indigo-500"></i> السيرة الذاتية</label>
                <div class="file-upload-wrapper">
                    <input type="file" 
                           name="cv" 
                           accept=".pdf,image/*" 
                           class="file-upload-input" 
                           required>
                    <div class="file-upload-text">
                        <i class="fas fa-cloud-upload-alt file-upload-icon block"></i>
                        <span>اضغط هنا لرفع الملف أو قم بسحبه وإفلاته</span>
                        <br>
                        <small>(PDF أو صور فقط)</small>
                    </div>
                </div>
                @error('cv') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- الشهادات (Certificates) -->
            <div class="input-group-custom">
                <label class="label-custom"><i class="fas fa-certificate ms-2 text-indigo-500"></i> الشهادات والمهارات</label>
                <input type="text" 
                       name="certificates" 
                       value="{{ old('certificates') }}" 
                       class="input-custom" 
                       placeholder="مثال: PMP, Laravel Certified, IELTS Band 8">
                 @error('certificates') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- زر الحفظ -->
            <button type="submit" class="btn-submit">
                <span>حفظ البيانات والمتابعة</span>
                <i class="fas fa-arrow-left"></i>
            </button>
        </form>
    </div>

</x-guest-layout>
