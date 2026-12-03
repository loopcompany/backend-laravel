<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\DTOs\RegistrationDTO;
use App\Filament\Resources\OrderResource;
use App\Forms\Components\NeshanMapPicker;
use App\Helpers\Helper;
use App\Http\Requests\CreateUserAddressRequest;
use App\Http\Requests\RegistrationRequest;
use App\Models\City;
use App\Models\Province;
use App\Models\Region;
use App\Services\PhoneVerificationService;
use App\Services\RegistrationService;
use App\Services\SmsService;
use App\Services\UserAddressService;
use Filament\Actions\Action;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\CategoryField;
use App\Models\Field;
use App\Models\OrderDetail;
use Filament\Forms\Contracts\HasForms;
use Filament\Resources\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms;
use Filament\Forms\Form;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Order;
use Filament\Notifications\Notification;

class CreateOrderCustom extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = OrderResource::class;

    protected static string $view = 'filament.resources.order-resource.pages.create-order-custom';


    protected static ?string $title = 'ثبت سفارش';
    public ?array $data = [];

    public function mount(): void
    {
        $this->authorizeOrderCreation();
        $this->form->fill();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('registerCustomer')
                ->label('ثبت مشتری حقیقی جدید')
                ->icon('heroicon-o-user-plus')
                ->form([
                    Forms\Components\TextInput::make('name')->label('نام')->maxLength(191)->required(),
                    Forms\Components\TextInput::make('last_name')->label('نام خانوادگی')->maxLength(191)->required(),
                    Forms\Components\TextInput::make('phone')->label('شماره موبایل')->tel()->required(),
                    Forms\Components\TextInput::make('melicode')->label('کد ملی')->required(),
                    Forms\Components\TextInput::make('email')->label('ایمیل')->email()->maxLength(255)->required(),
                    Forms\Components\Select::make('registration_method')->label('روش ثبت‌نام')
                        ->options([5 => 'تلفنی', 4 => 'حضوری'])->default(5)->required(),
                    ...$this->locationFields(),
                ])
                ->action(function (array $data, Action $action) {
                    $this->authorizeOrderCreation();
                    $data['phone'] = Helper::convert(trim($data['phone']));
                    $data['melicode'] = Helper::convert(trim($data['melicode']));
                    $request = RegistrationRequest::create('/', 'POST', $data);
                    $validator = Validator::make($data, Arr::except($request->rules(), ['g-recaptcha-response']) + [
                        'registration_method' => 'required|integer|in:4,5',
                    ], $request->messages());
                    if ($validator->fails()) {
                        Notification::make()->title($validator->errors()->first())->danger()->send();
                        $action->halt();
                    }
                    $this->selectedRegion($data);
                    $result = RateLimiter::attempt('admin-order-registration:'.$data['phone'], 3, fn () =>
                        app(RegistrationService::class)->register(
                            RegistrationDTO::fromArray($data),
                            (int) $data['registration_method'],
                            Arr::only($data, ['name', 'last_name']),
                        ), 900);
                    if (!$result || !$result['success']) {
                        Notification::make()->title($result['message'] ?? 'برای ارسال مجدد پیامک چند دقیقه صبر کنید.')->danger()->send();
                        $action->halt();
                    }
                    $this->data['user_id'] = $result['user_id'];
                    $this->data['user_name'] = $data['name'];
                    $this->data['user_phone'] = $data['phone'];
                    $this->data['user_address_id'] = null;
                    Notification::make()->title('کد تأیید برای مشتری ارسال شد.')->success()->send();
                }),
            Action::make('verifyCustomerPhone')
                ->label('تأیید موبایل مشتری انتخاب‌شده')
                ->visible(fn () => $this->pendingCustomer() !== null)
                ->form([
                    Forms\Components\TextInput::make('verification_code')->label('کد پیامک مشتری')
                        ->dehydrateStateUsing(fn ($state) => Helper::convert(trim($state)))->required()->length(6),
                ])
                ->action(function (array $data, Action $action) {
                    $this->authorizeOrderCreation();
                    $user = $this->pendingCustomer();
                    abort_unless($user, 422);
                    $result = RateLimiter::attempt('admin-order-verify:'.$user->id, 5, fn () =>
                        app(PhoneVerificationService::class)->verifyPhone($user->phone, $data['verification_code']), 600);
                    if (!$result || !$result['success']) {
                        Notification::make()->title($result['message'] ?? 'تعداد تلاش‌ها بیش از حد مجاز است.')->danger()->send();
                        $action->halt();
                    }
                    Notification::make()->title($result['message'])->success()->send();
                }),
            Action::make('resendCustomerCode')
                ->label('ارسال مجدد پیامک ثبت‌نام')
                ->visible(fn () => $this->pendingCustomer() !== null)
                ->requiresConfirmation()
                ->action(function () {
                    $this->authorizeOrderCreation();
                    $user = $this->pendingCustomer();
                    abort_unless($user, 422);
                    $result = RateLimiter::attempt('admin-order-registration:'.$user->phone, 3, fn () =>
                        app(PhoneVerificationService::class)->resendVerificationCode($user->phone, app(SmsService::class)), 900);
                    if (!$result || !$result['success']) {
                        Notification::make()->title($result['message'] ?? 'برای ارسال مجدد پیامک چند دقیقه صبر کنید.')->danger()->send();

                        return;
                    }
                    Notification::make()->title($result['message'])->success()->send();
                }),
        ];
    }

    private function authorizeOrderCreation(): void
    {
        abort_unless(OrderResource::canCreate() && auth('admin')->user()?->is_active, 403);
    }

    private function pendingCustomer(): ?User
    {
        return User::query()->whereKey($this->data['user_id'] ?? null)
            ->whereIn('registration_method', [4, 5])
            ->whereNull('phone_verified_at')
            ->whereNotNull('phone_verify_code')
            ->first();
    }

    private function locationFields(): array
    {
        return [
            Forms\Components\Select::make('province_id')->label('استان')
                ->options(fn () => Province::query()->orderBy('title')->pluck('title', 'id'))
                ->searchable()->live()->required()
                ->afterStateUpdated(function (Forms\Set $set) {
                    $set('city_id', null);
                    $set('region_id', null);
                }),
            Forms\Components\Select::make('city_id')->label('شهر')
                ->options(fn (Forms\Get $get) => City::where('province_id', $get('province_id'))->orderBy('title')->pluck('title', 'id'))
                ->searchable()->live()->required()
                ->afterStateUpdated(fn (Forms\Set $set) => $set('region_id', null)),
            Forms\Components\Select::make('region_id')->label('منطقه')
                ->options(fn (Forms\Get $get) => Region::where('city_id', $get('city_id'))->orderBy('code')->pluck('title', 'id'))
                ->searchable()->required(),
        ];
    }

    private function selectedRegion(array $data): Region
    {
        $region = Region::query()->with('city')->whereKey($data['region_id'])
            ->where('city_id', $data['city_id'])
            ->whereHas('city', fn ($query) => $query->where('province_id', $data['province_id']))
            ->first();
        if (!$region) {
            throw ValidationException::withMessages(['region_id' => 'استان، شهر و منطقهٔ انتخاب‌شده با هم مطابقت ندارند.']);
        }

        return $region;
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema($this->getFormSchema())
            ->statePath('data')
            ->model(Order::class);
    }

    protected function getFormSchema(): array
    {
        return [

            Forms\Components\Select::make('user_id')
                ->label('انتخاب کاربر')
                ->required()
                ->searchable()
                ->live()
                ->preload()
                ->options(
                    fn() => User::query()
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn($u) => [
                            $u->id => "{$u->name} - {$u->phone}"
                        ])
                        ->toArray()
                )
                ->getSearchResultsUsing(function (string $search) {
                    return User::query()
                        ->where(function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        })
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn($u) => [
                            $u->id => "{$u->name} - {$u->phone}"
                        ])
                        ->toArray();
                })
                ->getOptionLabelUsing(fn($value) => User::where('id', $value)->value('name'))
                ->afterStateUpdated(function ($state, callable $set) {
                    $set('user_address_id', null);
                    $user = User::find($state);

                    if (!$user) {
                        $set('user_name', null);
                        $set('user_phone', null);
                        return;
                    }

                    $set('user_name', $user->name);
                    $set('user_phone', $user->phone);
                }),

            Forms\Components\TextInput::make('user_name')
                ->label('نام کاربر')
                ->disabled()
                ->dehydrated(false),

            Forms\Components\TextInput::make('user_phone')
                ->label('شماره تماس')
                ->disabled()
                ->dehydrated(false),

            Forms\Components\Select::make('user_address_id')
                ->label('انتخاب آدرس')
                ->required()
                ->visible(fn($get) => filled($get('user_id')))
                ->options(function (callable $get) {
                    $userId = $get('user_id');
                    if (!$userId)
                        return [];

                    return UserAddress::where('user_id', $userId)
                        ->get()
                        ->mapWithKeys(fn($a) => [
                            $a->id => "{$a->title} ({$a->city}) - {$a->full_name}"
                        ]);
                })
                ->searchable()
                ->createOptionForm([
                    Forms\Components\TextInput::make('title')->label('عنوان')->required(),
                    Forms\Components\TextInput::make('fname')->label('نام')->required(),
                    Forms\Components\TextInput::make('lname')->label('نام خانوادگی')->required(),
                    Forms\Components\TextInput::make('mobile')->label('موبایل')->required(),
                    Forms\Components\TextInput::make('telephone')->label('تلفن'),
                    ...$this->locationFields(),
                    Forms\Components\TextInput::make('number')->label('پلاک')->required(),
                    Forms\Components\TextInput::make('unit')->label('واحد')->required(),
                    Forms\Components\TextInput::make('floor')->label('طبقه')->required(),
                    Forms\Components\TextInput::make('room')->label('اتاق'),
                    Forms\Components\Hidden::make('latitude'),
                    Forms\Components\Hidden::make('longitude'),
                    NeshanMapPicker::make('map_location')->label('موقعیت روی نقشه'),
                    Forms\Components\Textarea::make('address')->label('آدرس دقیق')->minLength(30)->maxLength(1000)->required(),
                ])
                ->createOptionUsing(function (array $data, callable $get) {
                    $this->authorizeOrderCreation();
                    $user = User::findOrFail($get('user_id'));
                    $region = $this->selectedRegion($data);
                    $data['city'] = $region->city->title;
                    $data['region'] = (string) ($region->code ?? $region->title);
                    $request = new CreateUserAddressRequest;
                    $address = Validator::make(
                        CreateUserAddressRequest::normalizeAddress($data),
                        $request->rules(),
                        $request->messages(),
                    )->validate();

                    return app(UserAddressService::class)->createAddress($address, $user->id)['id'];
                }),

            Forms\Components\Textarea::make('description')
                ->label('توضیحات سفارش')
                ->maxLength(191)
                ->required(),

            Forms\Components\Section::make('اطلاعات پایه سفارش')
                ->schema([

                    Forms\Components\Select::make('category_id')
                        ->label('دسته‌بندی')
                        ->options(\App\Models\Category::pluck('title', 'id')->toArray())
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('dynamic_fields', []);
                        }),

                    Forms\Components\Fieldset::make('dynamic_fields_fieldset')
                        ->label('جزئیات سفارش')
                        ->visible(fn($get) => filled($get('category_id')))
                        ->schema(function (callable $get) {
                            $categoryId = $get('category_id');
                            if (!$categoryId)
                                return [];

                            $categoryFields = CategoryField::where('category_id', $categoryId)
                                ->with(['field', 'field.field_details'])
                                ->orderBy('sort')
                                ->get();

                            $schema = [];

                            foreach ($categoryFields as $cf) {
                                $field = $cf->field;
                                if (!$field)
                                    continue;

                                $fieldId = $field->id;
                                $details = $field->field_details;
                                $key = "field_{$fieldId}";

                                // ۱. ایجاد فیلد اصلی
                                $mainField = $this->generateFieldComponent($field, $details, $key);

                                // اگر رادیو باتن بود، حتما باید live باشد برای شروط
                                if ($field->type === 'radioButton') {
                                    $mainField->live();
                                }

                                $schema[] = Forms\Components\Group::make()
                                    ->key("group_{$fieldId}")
                                    ->schema([$mainField])
                                    ->columnSpanFull();

                                // ۲. بررسی و اضافه کردن فیلدهای شرطی (Conditional)
                                $conditionals = \App\Models\CategoryFieldConditional::where('category_field_id', $cf->id)
                                    ->with(['field', 'field.field_details'])
                                    ->get();

                                foreach ($conditionals as $cond) {
                                    $condField = $cond->field;
                                    if (!$condField)
                                        continue;

                                    $condKey = "cond_field_{$condField->id}"; // کلید مجزا برای فیلد شرطی
                                    $condComponent = $this->generateFieldComponent($condField, $condField->field_details, $condKey);

                                    $schema[] = Forms\Components\Group::make()
                                        ->schema([$condComponent])
                                        ->visible(fn($get) => $get("data.dynamic_fields.{$key}.field_detail_id") == $cond->field_detail_id)
                                        ->columnSpanFull()
                                        // برای اینکه وقتی پنهان شد مقدارش پاک شود (اختیاری)
                                        ->dehydrated(fn($get) => $get("data.dynamic_fields.{$key}.field_detail_id") == $cond->field_detail_id);
                                }
                            }

                            return $schema;
                        }),

                    // سفارش تلفنی هم مثل سایر کانال‌ها وارد مرحله‌ی «بررسی اطلاعات» می‌شود؛
                    // تکنسین و وضعیت از مراحل صفحه‌ی جزئیات تعیین می‌شوند

                    Forms\Components\Placeholder::make('payment_status_info')
                        ->label('وضعیت پرداخت')
                        ->content('پس از ثبت سفارش، دریافت را از بخش تسویه ثبت کنید.'),

                ])
                ->columns(2),

            Forms\Components\Section::make('مبالغ')
                ->schema([

                    Forms\Components\TextInput::make('pakar_price')
                        ->label('مبلغ پایه لوپ')
                        ->numeric()
                        ->suffix('تومان'),

                    // قیمت اولیه و نهایی از مراحل «قیمت‌گذاری اولیه» و «پایان سفارش» ثبت می‌شوند

                    Forms\Components\TextInput::make('discount_price')
                        ->label('مبلغ تخفیف')
                        ->numeric()
                        ->suffix('تومان')
                        ->default(0),
                ])
                ->columns(2),

            Forms\Components\Section::make('زمان‌بندی')
                ->schema([

                    Forms\Components\DatePicker::make('date')
                        ->label('تاریخ اعزام محصول / تکنسین')
                        ->jalali()
                        ->required(),

                    Forms\Components\Select::make('time')
                        ->label('ساعت اعزام محصول / تکنسین')
                        ->options(\App\Models\Order::DISPATCH_TIME_SLOTS)
                        ->native(false)
                        ->required(),

                    // زمان حرکت / رسیدن تکنسین و اعزام محصول به لوپ را اپ و گزارش تکنسین خودکار ثبت می‌کنند
                ])
                ->columns(2),

            Forms\Components\Section::make('اطلاعات لوپ')
                ->schema([

                    Forms\Components\TextInput::make('duration')
                        ->label('مدت زمان انجام سفارش')
                        ->numeric()
                        ->suffix('روز کاری')
                        ->nullable(),

                    Forms\Components\TextInput::make('loop_cost_estimate')
                        ->label('هزینه تقریبی لوپ')
                        ->numeric()
                        ->suffix('تومان')
                        ->nullable(),

                    Forms\Components\TextInput::make('prepayment')
                        ->label('درصد پیش پرداخت')
                        ->numeric()
                        ->suffix('%')
                        ->nullable(),

                    Forms\Components\Textarea::make('loop_description')
                        ->label('توضیحات لوپ')
                        ->rows(3)
                        ->nullable()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('حمل و نقل')
                ->schema([

                    Forms\Components\Select::make('shipment_status')
                        ->label('وضعیت اعزام محصول')
                        ->options([
                            'پیک / شخص / نماینده کاربر' => 'پیک / شخص / نماینده کاربر',
                            'پیک / تکنسین لوپ' => 'پیک / تکنسین لوپ',
                        ]),

                    Forms\Components\Textarea::make('shipment_status_descriptions')
                        ->label('توضیحات اعزام'),
                ])
                ->columns(2),

            Forms\Components\Section::make('توضیحات')
                ->schema([

                    Forms\Components\Textarea::make('des')
                        ->label('توضیحات کاربر')
                        ->rows(3),

                    Forms\Components\Textarea::make('technician_des')
                        ->label('توضیحات سفارش پس از بررسی')
                        ->rows(3)
                        ->nullable(),

                    Forms\Components\Textarea::make('technician_opinion')
                        ->label('نظر تکنسین')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\FileUpload::make('image_path')
                ->label('تصویر سفارش')
                ->image()
                ->directory('orders')
                ->visibility('public'),

            Forms\Components\TextInput::make('female_count')
                ->label('تعداد تکنسین خانم')
                ->numeric()
                ->default(0),

            Forms\Components\TextInput::make('male_count')
                ->label('تعداد تکنسین آقا')
                ->numeric()
                ->default(0),

        ];
    }

    public function create(): void
    {
        $this->authorizeOrderCreation();
        $data = $this->form->getState();
        $user = User::findOrFail($data['user_id']);
        if (!UserAddress::where('user_id', $user->id)->whereKey($data['user_address_id'])->exists()) {
            throw ValidationException::withMessages(['data.user_address_id' => 'آدرس باید متعلق به مشتری انتخاب‌شده باشد.']);
        }
        if ($this->pendingCustomer()) {
            Notification::make()->title('پیش از ثبت سفارش، کد پیامک مشتری را تأیید کنید.')->warning()->send();

            return;
        }

        // مقدار ثابت
        $data['platform'] = 'phone';
        $data['status'] = 0;
        $data['payment_status'] = 0;
        $data['prepayment_payment_status'] = 0;

        $data['female_count'] ??= 0;
        $data['male_count'] ??= 0;
        $data['des'] = filled($data['des'] ?? null) ? $data['des'] : $data['description'];

        $order = DB::transaction(function () use ($data) {
            $order = Order::create($data);
            $this->saveOrderDetails($order, $data['dynamic_fields'] ?? []);

            return $order;
        });

        Notification::make()->title('سفارش با موفقیت ثبت شد')->success()->send();
        $this->redirect(OrderResource::getUrl('view', ['record' => $order]));
    }

    private function saveOrderDetails(Order $order, array $dynamicFields): void
    {
        foreach ($dynamicFields as $key => $fieldData) {

            // فقط کلیدهایی مجازند که با field_ یا cond_field_ شروع شوند
            if (!str_starts_with($key, 'field_') && !str_starts_with($key, 'cond_field_')) {
                continue;
            }

            // استخراج ID فیلد (برای هر دو حالت)
            $fieldId = (int) str_replace(['field_', 'cond_field_'], '', $key);

            $field = Field::find($fieldId);
            if (!$field) {
                continue;
            }

            switch ($field->type) {

                // -------------------------
                // input & counter
                // -------------------------
                case 'input':
                case 'counter':
                    $value = $fieldData['value'] ?? null;

                    if (blank($value)) {
                        break;
                    }

                    OrderDetail::create([
                        'order_id' => $order->id,
                        'field_id' => $fieldId,
                        'field_detail_id' => null,
                        'value' => $value,
                        'price' => null,
                    ]);
                    break;

                // -------------------------
                // radio button
                // -------------------------
                case 'radioButton':
                    $detailId = $fieldData['field_detail_id'] ?? null;

                    if (empty($detailId)) {
                        break;
                    }

                    OrderDetail::create([
                        'order_id' => $order->id,
                        'field_id' => $fieldId,
                        'field_detail_id' => $detailId,
                        'value' => 1,
                        'price' => null,
                    ]);
                    break;

                // -------------------------
                // checkbox (هر detail یک فیلد جدا)
                // -------------------------
                case 'checkbox':

                    if (!is_array($fieldData)) {
                        break;
                    }

                    foreach ($fieldData as $detailKey => $isChecked) {
                        if (!str_starts_with($detailKey, 'detail_')) {
                            continue;
                        }

                        if (!$isChecked) {
                            continue;
                        }

                        $detailId = (int) str_replace('detail_', '', $detailKey);

                        OrderDetail::create([
                            'order_id' => $order->id,
                            'field_id' => $fieldId,
                            'field_detail_id' => $detailId,
                            'value' => 1,
                            'price' => null,
                        ]);
                    }
                    break;
            }
        }
    }

    protected function generateFieldComponent($field, $details, $key): Forms\Components\Component
    {
        return match ($field->type) {
            'input' => Forms\Components\TextInput::make("dynamic_fields.{$key}.value")
                ->label($field->title)
                ->required((bool) $field->is_required),

            'counter' => Forms\Components\TextInput::make("dynamic_fields.{$key}.value")
                ->label($field->title)
                ->numeric()
                ->required((bool) $field->is_required),

            'checkbox' => Forms\Components\Section::make($field->title)
                ->schema(function () use ($details, $key) {
                        $checkboxes = [];
                        foreach ($details as $detail) {
                            $checkboxes[] = Forms\Components\Checkbox::make("dynamic_fields.{$key}.detail_{$detail->id}")
                            ->label($detail->title)
                            ->inline(false);
                        }
                        return $checkboxes;
                    })
                ->columns(2)
                ->compact(),

            'radioButton' => Forms\Components\Radio::make("dynamic_fields.{$key}.field_detail_id")
                ->label($field->title)
                ->options($details->pluck('title', 'id')->toArray())
                ->required((bool) $field->is_required),

            default => Forms\Components\TextInput::make("dynamic_fields.{$key}.value")
                ->label($field->title),
        };
    }
}
