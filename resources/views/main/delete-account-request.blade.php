@extends('layout.main.header')
@section('meta_title', site_text('درخواست حذف حساب'))
@section('content')
    <div class="breatcome_area d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breatcome_title">
                        <div class="breatcome_title_inner pb-2">
                            <h2>{{ site_text('درخواست حذف حساب') }}</h2>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Techno Breatcome Area -->
    <!-- ============================================================== -->

    <!--==================================================-->
    <!----- Start {{ site_text('درخواست حذف حساب') }} Area ----->
    <!--==================================================-->
    <div class="main_contact_area style_three pt-80 pb-90">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact_from">
                        <div class="contact_from_box">
                            <div class="contact_title pb-4">
                                <h3>{{ site_text('ثبت درخواست حذف حساب') }}</h3>
                            </div>

                            <div class="alert alert-warning mb-4">
                                <i class="fa fa-exclamation-triangle"></i>
                                <strong>{{ site_text('هشدار:') }}</strong> {{ site_text('حذف حساب برگشت‌پذیر نیست. بعد از حذف حساب، همهٔ داده‌های شما برای همیشه پاک می‌شوند.') }}
                            </div>

                            <div class="section_title_text pt-2 pb-4">
                                <p style="font-family: sans-serif;">{{ site_text('برای درخواست حذف حساب، فرم زیر را تکمیل کنید. پس از بررسی، ظرف ۳ تا ۵ روز کاری با شما تماس می‌گیریم.') }}</p>
                            </div>

                            <form id="delete_account_request_form" action="{{ route('submit.delete-account-request') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form_box mb-30">
                                            <label for="phone" class="form-label text-primary ">{{ site_text('شماره موبایل') }} <span class="text-danger">*</span></label>
                                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ site_text('شماره موبایل خود را وارد کنید') }}" required style="text-align: left; direction: ltr;">
                                            @error('phone')
                                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form_box mb-30">
                                            <label for="title" class="form-label text-primary ">{{ site_text('دلیل حذف حساب') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="{{ site_text('دلیل حذف حساب را کوتاه بنویسید') }}" required>
                                            @error('title')
                                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form_box mb-30">
                                            <label for="description" class="form-label text-primary ">{{ site_text('توضیحات تکمیلی') }} <span class="text-danger">*</span></label>
                                            <textarea id="description" name="description" cols="30" rows="10" placeholder="{{ site_text('درباره دلیل حذف حساب بیشتر توضیح دهید') }}" required>{{ old('description') }}</textarea>
                                            @error('description')
                                                <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="quote_btn">
                                            <button class="btn btn-danger" type="submit">{{ site_text('ارسال درخواست حذف') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            {{-- Display success and error messages --}}
                            @if(session('success'))
                                <div class="alert alert-success mt-3">
                                    <i class="fa fa-check-circle"></i> {{ site_text(session('success')) }}
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger mt-3">
                                    <i class="fa fa-exclamation-circle"></i> {{ site_text(session('error')) }}
                                </div>
                            @endif

                            <p class="form-message"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--==================================================-->
    <!----- End {{ site_text('درخواست حذف حساب') }} Area ----->
    <!--==================================================-->
@endsection
