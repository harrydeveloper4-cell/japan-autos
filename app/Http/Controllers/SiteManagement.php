<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Testimonial;
use App\Models\BuyingProcess;
use App\Models\ExpertTeam;
use App\Models\Newsletter;
use App\Models\Makers;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class SiteManagement extends Controller
{
    public function getBrands(): View
    {
        $brands = Brand::latest()->get();
        return view('settings.brands', compact('brands'));
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands',
        ]);

        Brand::create($request->all());

        return redirect()->back()->with('success', 'Brand created successfully.');
    }

    public function editBrand(Brand $brand): JsonResponse
    {
        return response()->json($brand);
    }

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
        ]);

        $brand->update($request->all());

        return redirect()->back()->with('success', 'Brand updated successfully.');
    }

    public function deleteBrand(Request $request, Brand $brand)
    {
        $brand->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Brand deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }

    public function getTestimonials(): View
    {
        $testimonials = Testimonial::latest()->get();
        return view('settings.testimonials', compact('testimonials'));
    }

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'link' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Data array mein agar content field bhi required ho toh message daal dein
        $data = $request->all();
        if (!isset($data['content'])) {
            $data['content'] = $request->message;
        }

        Testimonial::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Testimonial created successfully.']);
        }

        return redirect()->back()->with('success', 'Testimonial created successfully.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'message' => 'required|string',
            'link' => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $testimonial->update($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Testimonial updated successfully.']);
        }

        return redirect()->back()->with('success', 'Testimonial updated successfully.');
    }

    public function editTestimonial(Testimonial $testimonial): JsonResponse
    {
        return response()->json($testimonial);
    }

    public function deleteTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial deleted successfully.');
    }

    public function getBuyingProcesses(): View
    {
        $buyingProcesses = BuyingProcess::latest()->get();
        return view('settings.buyingProcesses', compact('buyingProcesses'));
    }

    public function storeBuyingProcess(Request $request)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'tips' => 'nullable|string|max:255',
        ]);

        BuyingProcess::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Buying process step created successfully.']);
        }

        return redirect()->back()->with('success', 'Buying process step created successfully.');
    }

    public function updateBuyingProcess(Request $request, BuyingProcess $buyingProcess)
    {
        $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'tips' => 'nullable|string|max:255',
        ]);

        $buyingProcess->update($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Buying process step updated successfully.']);
        }

        return redirect()->back()->with('success', 'Buying process step updated successfully.');
    }

    public function deleteBuyingProcess(Request $request, BuyingProcess $buyingProcess)
    {
        $buyingProcess->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Buying process step deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Buying process step deleted successfully.');
    }

    public function editBuyingProcess(BuyingProcess $buyingProcess): JsonResponse
    {
        return response()->json($buyingProcess);
    }

    public function getExpertTeams(): View
    {
        $expertTeams = ExpertTeam::latest()->get();
        return view('settings.expertTeams', compact('expertTeams'));
    }

    public function storeExpertTeam(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        ExpertTeam::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Expert team member added successfully.']);
        }

        return redirect()->back()->with('success', 'Expert team member added successfully.');
    }

    public function updateExpertTeam(Request $request, ExpertTeam $expertTeam)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ]);

        $expertTeam->update($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Expert team member updated successfully.']);
        }

        return redirect()->back()->with('success', 'Expert team member updated successfully.');
    }

    public function deleteExpertTeam(Request $request, ExpertTeam $expertTeam)
    {
        $expertTeam->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Expert team member deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Expert team member deleted successfully.');
    }

    public function editExpertTeam(ExpertTeam $expertTeam): JsonResponse
    {
        return response()->json($expertTeam);
    }

    public function getMakes(): View
    {
        $makes = Makers::latest()->get();
        return view('admin.makers.index', compact('makes'));
    }
    public function getMakeCreate(): View
    {
        return view('admin.makers.create');
    }

    public function storeMake(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Makers::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Make added successfully.']);
        }

        return redirect()->back()->with('success', 'Make added successfully.');
    
    }

    public function editMake(Makers $make): JsonResponse
    {
        return response()->json($make);
    }

    public function updateMake(Request $request, Makers $make)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $make->update($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Make updated successfully.']);
        }

        return redirect()->back()->with('success', 'Make updated successfully.');
    }

    public function deleteMake(Request $request, Makers $make)
    {
        $make->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Make deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Make deleted successfully.');
    }


    public function getNewsletters(): View
    {
        $newsletters = Newsletter::latest()->get();
        return view('admin.settings.newsletters', compact('newsletters'));
    }

    public function storeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Newsletter subscribed successfully.']);
        }

        return redirect()->back()->with('success', 'Newsletter subscribed successfully.');
    }
    
}
