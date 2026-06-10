{{-- Results Info --}}
@if(request('search'))
    <div class="mb-4 d-flex justify-content-between align-items-center" data-aos="fade-up">
        <h5 class="fw-bold text-dark mb-0">نتائج البحث عن: <span class="text-primary">{{ request('search') }}</span></h5>
    </div>
@endif

<div class="row g-5 categories-premium-grid">
    @forelse($categories as $category)
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
            <a href="{{ route('courses.index', ['category' => $category->id]) }}" class="card premium-category-card text-decoration-none border-0 bg-white rounded-5 h-100 p-4 position-relative d-block">
                
                {{-- Floating Icon --}}
                <div class="category-icon-wrapper mb-4 text-center">
                    <div class="icon-circle shadow-sm mx-auto d-flex align-items-center justify-content-center">
                        @if($imageUrl = $category->image_url)
                            <img src="{{ $imageUrl }}" class="rounded-circle object-fit-cover w-100 h-100 p-1" alt="{{ $category->name }}">
                        @else
                            <i class="bi bi-grid-fill text-primary display-6"></i>
                        @endif
                    </div>
                </div>

                {{-- Content --}}
                <div class="text-center flex-grow-1">
                    <h4 class="fw-bold text-dark mb-2 category-title">{{ $category->name }}</h4>
                    <p class="text-muted small mb-4 lines-clamp-2 px-1">
                        {{ $category->description ?? 'استكشف أفضل الكورسات في هذا التخصص وابدأ التعلم الآن لتطوير مهاراتك.' }}
                    </p>
                </div>

                {{-- Footer Stats & CTA --}}
                <div class="d-flex justify-content-center gap-4 align-items-center mt-auto border-top pt-3 pb-3 border-light">
                    <div class="text-dark small fw-bold d-flex flex-column align-items-center">
                        <i class="bi bi-play-circle-fill text-primary mb-1 fs-5"></i>
                        <span>{{ $category->courses_count }} كورس</span>
                    </div>
                    <div class="border-end border-light h-100" style="min-height: 30px;"></div>
                    <div class="text-dark small fw-bold d-flex flex-column align-items-center">
                        <i class="bi bi-people-fill text-success mb-1 fs-5"></i>
                        <span>{{ number_format($category->enrollments_count) }} طالب</span>
                    </div>
                </div>

                {{-- Floating Action Button --}}
                <div class="w-100 mt-2 text-center">
                    <span class="btn w-100 fw-bold action-btn rounded-pill d-flex justify-content-center align-items-center gap-2">
                        استكشف التصنيف
                        <i class="bi bi-arrow-left arrow-move"></i>
                    </span>
                </div>
            </a>
        </div>
    @empty
        {{-- Premium Empty State --}}
        <div class="col-12 py-5" data-aos="zoom-in">
            <div class="bg-white rounded-5 shadow-sm border border-light p-5 text-center mx-auto" style="max-width: 600px;">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/folder-is-empty-illustration-download-in-svg-png-gif-file-formats--no-data-not-found-result-miscellaneous-pack-objects-illustrations-5240212.png" 
                     alt="لا يوجد نتائج" class="img-fluid mb-4 opacity-75" style="max-height: 200px;">
                <h3 class="fw-bold text-dark mb-3">لم نعثر على تصنيفات!</h3>
                <p class="text-muted mb-4 fs-5">جرب البحث بكلمات مختلفة أو اختر فلتر آخر لرؤية النتائج.</p>
                <a href="{{ route('categories.index') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center gap-2">
                     مسح الفلاتر <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- Custom Pagination --}}
@if($categories->hasPages())
<div class="mt-5 pt-3 d-flex justify-content-center custom-premium-pagination" data-aos="fade-up">
    {{ $categories->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endif
