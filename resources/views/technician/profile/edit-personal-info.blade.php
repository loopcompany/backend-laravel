@extends('technician.layouts.dashboard')

@section('title', site_text('ویرایش اطلاعات شخصی'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="breadcrumb-main">
                <h4 class="text-capitalize breadcrumb-title">{{ site_text('ویرایش اطلاعات شخصی') }}</h4>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-Vertical card-default card-md mb-4">
                <div class="card-header">
                    <h6>{{ site_text('اطلاعات شخصی') }}</h6>
                </div>
                <div class="card-body py-md-30">
                    <form action="{{ route('web.technician.profile.update-personal-info') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-25">
                                <div class="form-group">
                                    <label for="full_name" class="color-dark fs-14 fw-500 align-center mb-10">{{ site_text('نام و نام خانوادگی') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control ih-medium ip-gray radius-xs b-light px-15 @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $technician->full_name) }}" placeholder="{{ site_text('نام و نام خانوادگی خود را وارد کنید') }}">
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-25">
                                <div class="form-group">
                                    <label for="phone" class="color-dark fs-14 fw-500 align-center mb-10">{{ site_text('شماره تلفن') }}</label>
                                    <input type="text" class="form-control ih-medium ip-gray radius-xs b-light px-15" id="phone" value="{{ $technician->phone }}" disabled>
                                    <small class="form-text text-muted">{{ site_text('شماره تلفن قابل تغییر نیست') }}</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-25">
                                <div class="form-group">
                                    <label for="national_code" class="color-dark fs-14 fw-500 align-center mb-10">{{ site_text('کد ملی') }}</label>
                                    <input type="text" class="form-control ih-medium ip-gray radius-xs b-light px-15" id="national_code" value="{{ $technician->national_code }}" disabled>
                                    <small class="form-text text-muted">{{ site_text('کد ملی قابل تغییر نیست') }}</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-25">
                                <div class="form-group">
                                    <label for="email" class="color-dark fs-14 fw-500 align-center mb-10">{{ site_text('ایمیل') }}</label>
                                    <input type="email" class="form-control ih-medium ip-gray radius-xs b-light px-15 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $technician->email) }}" placeholder="{{ site_text('ایمیل خود را وارد کنید') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-25">
                                <div class="form-group">
                                    <label for="address" class="color-dark fs-14 fw-500 align-center mb-10">{{ site_text('آدرس') }}</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="{{ site_text('آدرس خود را وارد کنید') }}">{{ old('address', $technician->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-default btn-squared">{{ site_text('ذخیره تغییرات') }}</button>
                                <a href="{{ route('web.technician.profile') }}" class="btn btn-light btn-default btn-squared">{{ site_text('انصراف') }}</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
