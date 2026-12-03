<?php

namespace App\Http\Controllers;

use App\Models\{Blog, Faq, OrganizationTerm, Privacy, Term, Warranty, WarrantyCategory};
use App\Services\WebsiteContentLocalization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class InfoController extends Controller
{
    public function __construct(private WebsiteContentLocalization $localization) {}

    public function faqs(): JsonResponse
    {
        return $this->content(Faq::all());
    }

    public function blogs(): JsonResponse
    {
        return $this->content(Blog::orderByDesc('id')->get(), ['title', 'short_des', 'des', 'seo_title', 'meta_description']);
    }

    public function terms(): JsonResponse
    {
        return $this->content(Term::all());
    }

    public function privacy(): JsonResponse
    {
        return $this->content(Privacy::all());
    }

    public function warranties(): JsonResponse
    {
        $categories = WarrantyCategory::with('warranties')->get()->map(function (WarrantyCategory $category) {
            return array_replace($this->localized($category), [
                'warranties' => $category->warranties->map(fn (Warranty $warranty) => $this->localized($warranty)),
            ]);
        });

        return response()->json(['status' => 'success', 'data' => $categories]);
    }

    public function organizationTerms(): JsonResponse
    {
        return $this->content(OrganizationTerm::all());
    }

    private function content(iterable $records, array $fields = ['title', 'description']): JsonResponse
    {
        $data = collect($records)->map(fn (Model $record) => $this->localized($record, $fields));

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    private function localized(Model $record, array $fields = ['title', 'description']): array
    {
        $data = $record->toArray();
        foreach ($fields as $field) {
            if (is_string($data[$field] ?? null) && $data[$field] !== '') {
                $data[$field] = $this->localization->text($record, $field);
            }
        }

        return $data;
    }
}
