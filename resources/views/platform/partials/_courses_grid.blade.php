<div class="row g-5 courses-premium-grid">
    @forelse($courses as $course)
        @php
            $version = $course->currentVersion;
            if(!$version) continue;
        @endphp
        <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
            <div class="card h-100 border-0 rounded-4 shadow-sm course-modern-card hover-lift overflow-hidden position-relative">
                
                {{-- Thumbnail with Overlay & Hover CTA --}}
                <div class="card-thumb-container position-relative overflow-hidden" style="height: 240px;">
                    <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" 
                         class="card-img-top w-100 h-100 object-fit-cover transition-scale" alt="{{ $version->title }}">
                    
                    <div class="card-glass-overlay position-absolute inset-0 d-flex flex-column p-4 justify-content-between">
                        <div class="overlay-top d-flex justify-content-between align-items-start">
                            <span class="badge bg-white bg-opacity-90 text-dark rounded-pill px-3 py-2 small fw-bold shadow-sm">
                                {{ $course->category->name ?? 'تقني' }}
                            </span>
                            @isset($studentTransactions[$course->id])
                                @if($studentTransactions[$course->id] == 'approved')
                                    <div class="badge bg-success rounded-circle p-2 shadow-lg scale-in">
                                        <i class="bi bi-check text-white fs-5"></i>
                                    </div>
                                @endif
                            @endisset
                        </div>
                        
                        <div class="overlay-center text-center opacity-0 transition-300 transform-y-20">
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white shadow-lg d-inline-flex align-items-center gap-2">
                                عرض التفاصيل <i class="bi bi-play-circle-fill fs-5"></i>
                            </a>
                        </div>
                        
                        <div class="overlay-bottom">
                            <div class="d-inline-flex align-items-center bg-white bg-opacity-90 backdrop-blur rounded-pill px-2 py-1 text-dark border border-light x-small shadow-sm">
                                <i class="bi bi-star-fill text-warning me-1"></i>
                                <span class="fw-bold">{{ number_format($course->avg_rating ?? 0, 1) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="fw-bold text-dark mb-3 lh-base multi-line-truncate-2" style="min-height: 3.2rem;" title="{{ $version->title }}">
                        {{ $version->title }}
                    </h5>

                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ $course->instructor->profile_picture ? asset('storage/' . $course->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->name).'&background=3b82f6&color=fff' }}" 
                             alt="{{ $course->instructor->name }}" class="rounded-circle shadow-sm object-fit-cover me-2 border border-light" width="35" height="35">
                        <span class="text-secondary small fw-bold">{{ $course->instructor->name }}</span>
                    </div>

                    <div class="row g-0 py-3 border-top border-bottom border-light mb-4">
                        <div class="col-4 text-center border-end">
                            <small class="text-muted d-block mb-1">الطلاب</small>
                            <div class="fw-bold text-dark small"><i class="bi bi-people-fill text-primary me-1"></i>{{ $course->students_count ?? 0 }}</div>
                        </div>
                        <div class="col-4 text-center border-end">
                            <small class="text-muted d-block mb-1">الدروس</small>
                            <div class="fw-bold text-dark small"><i class="bi bi-book-half text-primary me-1"></i>{{ $course->lessons_count ?? 0 }}</div>
                        </div>
                        <div class="col-4 text-center">
                            <small class="text-muted d-block mb-1">المدة</small>
                            <div class="fw-bold text-dark small"><i class="bi bi-clock-fill text-primary me-1"></i>{{ $course->duration ?? '--' }}h</div>
                        </div>
                    </div>

                    <div class="mt-auto d-flex align-items-center justify-content-between">
                        <div class="course-price">
                            @if($version->price > 0)
                                <div class="text-primary h4 fw-black mb-0">${{ number_format($version->price, 2) }}</div>
                            @else
                                <div class="text-success h4 fw-bold mb-0">مجاناً</div>
                            @endif
                        </div>

                        @isset($studentTransactions[$course->id])
                            @if($studentTransactions[$course->id] == 'approved')
                                <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2">
                                    دخول <i class="bi bi-arrow-left small"></i>
                                </a>
                            @elseif($studentTransactions[$course->id] == 'pending_review')
                                <button class="btn btn-secondary rounded-pill px-4 py-2 opacity-50 fw-bold" disabled>
                                    قيد المراجعة
                                </button>
                            @endif
                        @else
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold d-flex align-items-center gap-2 header-cta">
                                اشترك الآن <i class="bi bi-lightning-charge-fill text-warning"></i>
                            </a>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    @empty
        {{-- Premium Empty State --}}
        <div class="col-12 py-5" data-aos="zoom-in">
            <div class="bg-white rounded-5 shadow-sm border border-light p-5 text-center mx-auto" style="max-width: 600px;">
                <div class="mb-4">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/not-found-7621869-6167023.png" 
                         alt="لا يوجد نتائج" class="img-fluid" style="max-height: 220px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.05));">
                </div>
                <h3 class="fw-bold text-dark mb-3">لم نعثر على أي كورسات!</h3>
                <p class="text-muted mb-4 fs-5">يبدو أنه لا توجد كورسات تتطابق مع بحثك أو الفلاتر التي اخترتها. جرب تعديل البحث الخاص بك.</p>
                <button onclick="document.getElementById('search-form').reset(); window.location.href='{{ route('courses.index') }}';" class="btn btn-primary rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center gap-2">
                     إعادة البحث <i class="bi bi-arrow-clockwise fs-5"></i>
                </button>
            </div>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($courses->hasPages())
    <div class="mt-5 pt-3 d-flex justify-content-center custom-premium-pagination" data-aos="fade-up">
        {{ $courses->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endif
