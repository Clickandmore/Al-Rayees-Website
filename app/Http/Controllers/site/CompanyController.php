<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;

class CompanyController extends Controller
{
    /**
     * صفحة شركة من شركات المجموعة. المحتوى في
     * resources/views/site/pages/companies/{slug}.blade.php والنصوص في
     * lang/{ar,en}/site.php تحت مفتاح الـ slug.
     */
    public function show(string $slug)
    {
        $company = config('companies.'.$slug);

        abort_if($company === null, 404);

        return view('site.pages.company', compact('slug', 'company'));
    }
}
