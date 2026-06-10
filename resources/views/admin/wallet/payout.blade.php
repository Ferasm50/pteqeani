@extends('admin.layouts.dashboard')

@section('title', 'تحويل أرباح - لوحة الأدمن')
@section('page-title', 'تحويل أرباح إلى: ' . $instructor->user->full_name)

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.earnings.instructors') }}">أرباح المدربين</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.wallet.show', $instructor->id) }}">{{ $instructor->user->full_name }}</a></li>
    <li class="breadcrumb-item active">تحويل أرباح</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-lg-7">

    {{-- Balance Info --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
      <div class="card-body p-4 text-center">
        <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
          <img src="{{ $instructor->user->profile_picture
                ? asset('storage/'.$instructor->user->profile_picture)
                : 'https://ui-avatars.com/api/?name='.urlencode($instructor->user->full_name).'&size=56&background=2563eb&color=fff' }}"
               class="rounded-circle" width="56" height="56" style="object-fit:cover;">
          <div class="text-start">
            <h5 class="fw-bold mb-0">{{ $instructor->user->full_name }}</h5>
            <div class="text-muted small">الرصيد المتاح:
              <span class="fw-bold text-primary">{{ number_format($balance->available_balance, 2) }} $</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Payout Form --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-header bg-white border-bottom py-3 px-4">
        <h6 class="fw-bold mb-0"><i class="fas fa-paper-plane me-2 text-success"></i>بيانات التحويل</h6>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.wallet.payout.store', $instructor->id) }}" enctype="multipart/form-data">
          @csrf

          {{-- المبلغ --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">المبلغ <span class="text-danger">*</span></label>
            <div class="input-group">
              <input type="number" step="0.01" min="0.01" max="{{ $balance->available_balance }}"
                     name="amount" value="{{ old('amount') }}"
                     class="form-control form-control-lg @error('amount') is-invalid @enderror"
                     placeholder="أدخل المبلغ" required>
              <span class="input-group-text">$</span>
            </div>
            <div class="form-text text-muted">الحد الأقصى: {{ number_format($balance->available_balance, 2) }} $</div>
            @error('amount')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          {{-- رقم التحويل --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">رقم التحويل <span class="text-danger">*</span></label>
            <input type="text" name="transfer_number" value="{{ old('transfer_number') }}"
                   class="form-control @error('transfer_number') is-invalid @enderror"
                   placeholder="أدخل رقم التحويل البنكي" required>
            @error('transfer_number')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          {{-- صورة الإيصال --}}
          <div class="mb-3">
            <label class="form-label fw-semibold">صورة الإيصال</label>
            <input type="file" name="transfer_image" accept="image/*,.pdf"
                   class="form-control @error('transfer_image') is-invalid @enderror">
            <div class="form-text text-muted">PNG, JPG, PDF — حد أقصى 5MB</div>
            @error('transfer_image')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          {{-- ملاحظات --}}
          <div class="mb-4">
            <label class="form-label fw-semibold">ملاحظات</label>
            <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                      placeholder="أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
            @error('notes')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          {{-- Warning --}}
          <div class="alert alert-warning rounded-3 d-flex align-items-start">
            <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
            <div class="small">
              سيتم خصم المبلغ من الرصيد المتاح للمدرب فوراً. تأكد من صحة البيانات قبل الإرسال.
            </div>
          </div>

          {{-- Buttons --}}
          <div class="d-flex gap-3">
            <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold">
              <i class="fas fa-paper-plane me-2"></i> تأكيد التحويل
            </button>
            <a href="{{ route('admin.wallet.show', $instructor->id) }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
              إلغاء
            </a>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

@endsection
