<footer class="bg-gray-900 text-gray-300 mt-10">
    <div class="container mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

        {{-- About --}}
        <div>
            <h3 class="text-xl font-bold text-white mb-3">تقني</h3>
            <p class="text-sm leading-relaxed">
                منصة تعليمية تقنية تهدف إلى تمكين الطلاب والمدربين من تطوير مهاراتهم
                وبناء مستقبل رقمي قوي.
            </p>
        </div>

        {{-- Links --}}
        <div>
            <h4 class="font-bold text-white mb-3">روابط سريعة</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="#" class="hover:text-white">الكورسات</a></li>
                <li><a href="#" class="hover:text-white">المدربون</a></li>
                <li><a href="#" class="hover:text-white">الأسئلة الشائعة</a></li>
                <li><a href="#" class="hover:text-white">تواصل معنا</a></li>
            </ul>
        </div>

        {{-- Social --}}
        <div>
            <h4 class="font-bold text-white mb-3">تابعنا</h4>
            <div class="flex gap-4 text-xl">
                <a href="#" class="hover:text-white"><i class="fab fa-facebook"></i></a>
                <a href="#" class="hover:text-white"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-white"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-700 text-center py-4 text-sm">
        © {{ date('Y') }} منصة تقني – جميع الحقوق محفوظة
    </div>
</footer>
