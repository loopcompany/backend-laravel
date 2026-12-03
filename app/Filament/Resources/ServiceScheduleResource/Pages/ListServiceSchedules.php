<?php

namespace App\Filament\Resources\ServiceScheduleResource\Pages;

use App\Filament\Resources\ServiceScheduleResource;
use App\Models\AppSetting;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\ListRecords;

class ListServiceSchedules extends ListRecords
{
    protected static string $resource = ServiceScheduleResource::class;

    protected static ?string $title = 'مدیریت گزینه‌های زمان‌بندی سرویس';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('serviceHours')
                ->label('ساعات پاسخگویی و مراجعه')
                ->authorize(fn (): bool => auth('admin')->user()?->can('edit-financial-settings') ?? false)
                ->fillForm(fn (): array => AppSetting::serviceHours())
                ->form([
                    TimePicker::make('order_support_start')->label('شروع پاسخگویی')->seconds(false)->required(),
                    TimePicker::make('order_support_end')->label('پایان پاسخگویی')->seconds(false)
                        ->required()->after('order_support_start'),
                    TimePicker::make('field_visit_start')->label('شروع مراجعه')->seconds(false)->required(),
                    TimePicker::make('field_visit_end')->label('پایان مراجعه')->seconds(false)
                        ->required()->after('field_visit_start'),
                    Textarea::make('after_hours_order_sms')->label('متن پیامک ثبت سفارش خارج از ساعت پاسخگویی')
                        ->helperText('برای شماره سفارش از {{order_id}} استفاده کنید. در حالت خالی پیامک جداگانه ارسال نمی‌شود.')
                        ->maxLength(500),
                ])
                ->action(function (array $data): void {
                    DB::transaction(function () use ($data): void {
                        foreach (array_keys(AppSetting::SERVICE_HOURS_DEFAULTS) as $key) {
                            $value = $key === 'after_hours_order_sms'
                                ? trim((string) ($data[$key] ?? ''))
                                : substr($data[$key], 0, 5);
                            AppSetting::put($key, $value);
                        }
                    });

                    Notification::make()->title('ساعات پاسخگویی و مراجعه ذخیره شد')->success()->send();
                }),
        ];
    }
}
