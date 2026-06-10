{{-- Results Info --}}
@if(request('search') || request('category_id') && request('category_id') !== 'all')
    <div class="mb-4 d-flex justify-content-between align-items-center" data-aos="fade-up">
        <h5 class="fw-bold text-dark mb-0">تم العثور على <span class="text-primary">{{ $instructors->total() }}</span> مدرب</h5>
    </div>
@endif

{{-- INSTRUCTORS GRID --}}
<div class="row g-4 instructors-premium-grid">
    @forelse($instructors as $instructorUser)
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
            <a href="{{ route('instructors.show', $instructorUser->id) }}" class="card premium-instructor-card text-decoration-none border-0 bg-white rounded-5 h-100 overflow-hidden d-block position-relative">
                
                {{-- Gradient Pattern Header --}}
                <div class="card-pattern-header">
                    <div class="pattern-overlay"></div>
                </div>

                {{-- Glow Avatar --}}
                <div class="avatar-wrapper text-center">
                    <div class="avatar-glow-ring">
                        <img src="{{ $instructorUser->profile_picture ? asset('storage/'.$instructorUser->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructorUser->full_name).'&background=3b82f6&color=fff' }}" 
                             class="rounded-circle object-fit-cover bg-white" 
                             alt="{{ $instructorUser->full_name }}">
                    </div>
                </div>

                <div class="card-body pt-0 px-4 pb-4 d-flex flex-column align-items-center text-center">
                    
                    {{-- Title & Role --}}
                    <h4 class="fw-bold text-dark mb-1 d-flex align-items-center justify-content-center gap-1">
                        {{ $instructorUser->full_name }}
                        <i class="bi bi-patch-check-fill text-primary" style="font-size: 1rem;"></i>
                    </h4>
                    
                    <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mt-2 mb-3 fw-bold small">
                        {{ $instructorUser->instructor?->title ?? 'مدرب محترف تقني' }}
                    </div>

                    {{-- Bio (2 Lines max) --}}
                    <p class="text-muted small mb-4 lines-clamp-2 px-2">
                        {{ $instructorUser->instructor?->bio ?? 'متخصص في دمج المعرفة النظرية بالتطبيقات العملية لصناعة مستقبل أفضل للطلاب.' }}
                    </p>

                    {{-- Horizontal Stats --}}
                    <div class="w-100 d-flex justify-content-around align-items-center stats-horizontal mt-auto pt-4 border-top border-light mb-4">
                        <div class="stat-item text-center">
                            <div class="text-dark fw-bold h5 mb-0">{{ number_format($instructorUser->enrollments_count) }}</div>
                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-people text-primary me-1"></i> طالب</small>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item text-center">
                            <div class="text-dark fw-bold h5 mb-0">{{ $instructorUser->courses_count }}</div>
                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-play-circle text-success me-1"></i> كورس</small>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="stat-item text-center">
                            <div class="text-dark fw-bold h5 mb-0">{{ number_format($instructorUser->reviews_avg_rating ?? 0, 1) }}</div>
                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-star-fill text-warning me-1"></i> تقييم</small>
                        </div>
                    </div>

                    {{-- Card CTA --}}
                    <div class="card-cta w-100">
                        <span class="btn btn-primary btn-gradient rounded-pill w-100 fw-bold py-2 shadow-sm d-flex justify-content-center align-items-center gap-2 CTA-hover">
                            عرض الملف الشخصي
                            <i class="bi bi-arrow-left-short fs-5 transition-transform arrow-move"></i>
                        </span>
                    </div>

                </div>
            </a>
        </div>
    @empty
        {{-- Premium Empty State --}}
        <div class="col-12 py-5" data-aos="zoom-in">
            <div class="bg-white rounded-5 shadow-sm border border-light p-5 text-center mx-auto" style="max-width: 600px;">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/folder-is-empty-illustration-download-in-svg-png-gif-file-formats--no-data-not-found-result-miscellaneous-pack-objects-illustrations-5240212.png" 
                     alt="لا يوجد نتائج" class="img-fluid mb-4 opacity-75" style="max-height: 200px;">
                <h3 class="fw-bold text-dark mb-3">لم نعثر على مدربين!</h3>
                <p class="text-muted mb-4 fs-5">جرب البحث بكلمات مختلفة أو قم بإزالة بعض الفلاتر لرؤية المزيد من النتائج.</p>
                <a href="{{ route('instructors.index') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center gap-2">
                     مسح كافة الفلاتر <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- Custom Pagination --}}
@if($instructors->hasPages())
<div class="mt-5 pt-3 d-flex justify-content-center custom-premium-pagination" data-aos="fade-up">
    {{ $instructors->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endif
