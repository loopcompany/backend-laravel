@extends('layout.main.header')
@inject('content', 'App\Services\WebsiteContentLocalization')
@section('content')
{{-- Employer artwork (2026-11-28): the blue lounge panel WITHOUT text; title, lead and the
    four topic rows are HTML. --}}
@include('main.partials.site-hero', [
  'shId' => 'faqs',
  'shClass' => 'faqs-hero',
  'shEyebrow' => 'FAQ',
  'shTitle' => 'سوالات متداول',
  'shLead' => ['پاسخ پرسش‌های پرتکرار شما درباره خدمات، حساب کاربری، سفارش‌ها و سایر موضوعات را اینجا پیدا کنید.'],
  'shItems' => [
    ['fa' => 'fa-search', 'label' => 'جستجوی سریع'],
    ['fa' => 'fa-comments-o', 'label' => 'پاسخ‌های شفاف'],
    ['fa' => 'fa-file-text-o', 'label' => 'دسترسی به موضوع'],
    ['fa' => 'fa-headphones', 'label' => 'پشتیبانی همیشگی'],
  ],
  'shActions' => [['label' => 'مشاهده همه سؤال‌ها', 'href' => '#accordion', 'small' => true]],
])
    <!-- ============================================================== -->
    <!-- End Techno Breatcome Area -->
    <!-- ============================================================== -->


    <div class="accordion_area pt-90 pb-90" id="accordion">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text_center mb-50">
                        <div class="section_main_title">
                            <h1>{{ site_text('برخی از سوالات و پاسخ آنها') }} </h1>
                        </div>
                        <div class="em_bar">
                            <div class="em_bar_bg"></div>
                        </div>

                        {{-- فرم جستجو --}}
                        <div class="search_form mt-4">
                            <form method="GET" action="{{ route('web.faqs') }}">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <input type="text" name="search" class="form-control" 
                                                   value="{{ request('search') }}" 
                                                   placeholder="{{ site_text('جستجو در سوالات متداول...') }}">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="submit">
                                                    <i class="fa fa-search"></i> {{ site_text('جستجو') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @if(request('search'))
                                    <div class="mt-2">
                                        <a href="{{ route('web.faqs') }}" class="btn btn-sm btn-secondary">
                                            <i class="fa fa-times"></i> {{ site_text('پاک کردن جستجو') }}
                                        </a>
                                    </div>
                                @endif
                            </form>
                        </div>
                        
                        @if(request('search'))
                            <div class="search_result_info mt-3">
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i>
                                    {{ site_text('نتایج جستجو برای:') }} <strong>"{{ request('search') }}"</strong>
                                    ({{ $faqs->count() }} {{ site_text('نتیجه یافت شد') }})
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                @if($faqs->count() > 0)
                    @php 
                        $halfCount = ceil($faqs->count() / 2);
                        $firstHalf = $faqs->slice(0, $halfCount);
                        $secondHalf = $faqs->slice($halfCount);
                    @endphp
                    
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="panel-group default symb" id="accordion">
                            @foreach($firstHalf as $index => $faq)
                                <div class="panel panel-default">
                                    <div class="panel-heading mb-3">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#ac1{{ $faq->id }}">
                                                <i class="fa fa-check-circle"></i>
                                                {{ $content->text($faq, 'title') }}
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="ac1{{ $faq->id }}" class="panel-collapse collapse {{ $index == 0 ? 'show' : '' }}">

                                        <div class="panel-body pl-4 pr-4">
                                            <p>{{ $content->text($faq, 'description') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="panel-group default symb" id="accordion2">
                            @foreach($secondHalf as $index => $faq)
                                <div class="panel panel-default">
                                    <div class="panel-heading mb-3">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion2" href="#ac2{{ $faq->id }}">
                                                <i class="fa fa-check-circle"></i>
                                                {{ $content->text($faq, 'title') }}
                                            </a>
                                        </h4>
                                    </div>
                                    <div id="ac2{{ $faq->id }}" class="panel-collapse collapse">
                                        <div class="panel-body pl-4 pr-4">
                                            <p>{{ $content->text($faq, 'description') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="col-lg-12 text-center">
                        <div class="alert alert-info">
                            @if(request('search'))
                                <i class="fa fa-search"></i>
                                {{ site_text('نتیجه‌ای برای جستجوی شما یافت نشد.') }}
                                <br>
                                <a href="{{ route('web.faqs') }}" class="btn btn-sm btn-primary mt-2">
                                    {{ site_text('مشاهده همه سوالات') }}
                                </a>
                            @else
                                <i class="fa fa-info-circle"></i>
                                {{ site_text('هیچ سوال متداولی موجود نیست.') }}
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
